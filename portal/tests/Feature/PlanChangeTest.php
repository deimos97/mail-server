<?php

namespace Tests\Feature;

use App\Mail\LifecycleNotice;
use App\Models\Checkout;
use App\Models\Mailbox;
use App\Models\Plan;
use App\Models\User;
use App\Services\MailboxBilling;
use App\Services\StripeCatalog;
use Database\Seeders\DemoPlansSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\UsesMailserverDatabase;
use Tests\Support\FakeStripe;
use Tests\TestCase;

class PlanChangeTest extends TestCase
{
    use RefreshDatabase, UsesMailserverDatabase;

    private FakeStripe $stripe;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpMailserverDatabase();
        $this->seed(DemoPlansSeeder::class);
        $this->stripe = FakeStripe::install();
        app(StripeCatalog::class)->syncAll();
        $this->user = User::factory()->create(['email' => 'ana@gmail.com']);
    }

    protected function tearDown(): void
    {
        FakeStripe::uninstall();
        parent::tearDown();
    }

    private function plan(string $slug): Plan
    {
        return Plan::where('slug', $slug)->first();
    }

    private function mailbox(string $plan, string $local = 'anabel'): Mailbox
    {
        $plan = $this->plan($plan);

        return Mailbox::create(['domain_id' => 1, 'user_id' => $this->user->id, 'plan_id' => $plan->id, 'tier' => $plan->tier,
            'quota_bytes' => $plan->quota_bytes, 'local_part' => $local, 'email' => "$local@unagrandeylibre.es", 'password' => 'x', 'can_send' => true]);
    }

    /** Buzón de pago con su suscripción en Stripe y en Cashier. */
    private function paidMailbox(string $plan = 'basico'): Mailbox
    {
        $mailbox = $this->mailbox($plan);
        $this->user->createOrGetStripeCustomer();
        $price = $this->plan($plan)->stripe_price_id;
        $sub = $this->stripe->subscription('sub_1', $this->user->stripe_id, [$price], ['type' => "mailbox:{$mailbox->id}", 'mailbox_id' => $mailbox->id]);
        $subscription = $this->user->subscriptions()->create(['type' => "mailbox:{$mailbox->id}", 'stripe_id' => 'sub_1',
            'stripe_status' => 'active', 'stripe_price' => $price, 'quantity' => 1]);
        $item = $sub['items']['data'][0];
        $subscription->items()->create(['stripe_id' => $item['id'], 'stripe_product' => $item['price']['product'], 'stripe_price' => $price, 'quantity' => 1]);

        return $mailbox;
    }

    public function test_every_mailbox_has_a_change_plan_button(): void
    {
        $free = $this->mailbox('gratis', 'anagratis');
        $this->actingAs($this->user)->get('/cuenta')->assertSee('Cambiar de plan')->assertDontSee('Gestionar pago y facturas');
        $this->get("/cuenta/plan/{$free->id}")->assertOk()->assertSee('Tu plan actual')->assertSee('Básico')
            ->assertSee('plan: '.$free->plan_id.', current: '.$free->plan_id, false)   // de entrada, el plan actual
            ->assertSee('Elige otro plan');
    }

    public function test_a_customer_keeps_seeing_the_price_they_pay_after_a_price_change(): void
    {
        $mailbox = $this->paidMailbox('mini-anual');
        $this->plan('mini-anual')->update(['price_cents' => 2400]);

        $this->actingAs($this->user)->get("/cuenta/plan/{$mailbox->id}")->assertOk()
            ->assertSee('Pago anual de 4,99 €')->assertSee('Conservas tu precio')->assertDontSee('2,00 €');
    }

    public function test_free_to_paid_goes_through_checkout(): void
    {
        $mailbox = $this->mailbox('gratis');
        $this->actingAs($this->user);
        $basico = $this->plan('basico');

        $this->post("/cuenta/plan/{$mailbox->id}", ['plan' => $basico->id])->assertSessionHasErrors('plan');   // falta la casilla
        $url = $this->post("/cuenta/plan/{$mailbox->id}", ['plan' => $basico->id, 'immediate_start' => '1'])->headers->get('Location');
        $this->assertStringStartsWith('https://checkout.stripe.test/', $url);

        $checkout = Checkout::firstOrFail();
        $this->assertSame('change', $checkout->kind);
        $this->assertSame('gratis', $mailbox->fresh()->plan->slug);              // aún no

        $session = $checkout->stripe_session_id;
        $this->stripe->objects['checkout/sessions'][$session]['status'] = 'complete';
        $this->stripe->objects['checkout/sessions'][$session]['payment_status'] = 'paid';
        $this->get("/cuenta/plan/pago/{$checkout->id}?session_id={$session}")->assertRedirect('/cuenta');

        $mailbox->refresh();
        $this->assertSame('basico', $mailbox->plan->slug);
        $this->assertSame('basic', $mailbox->tier);
        $this->assertSame($basico->quota_bytes, $mailbox->quota_bytes);
        $this->assertSame('active', $mailbox->status);
    }

    public function test_paid_upgrade_swaps_the_price_and_invoices_now(): void
    {
        $mailbox = $this->paidMailbox('basico');
        $pro = $this->plan('pro');

        $this->actingAs($this->user)->get('/cuenta')->assertSee('Gestionar pago y facturas');
        $this->post("/cuenta/plan/{$mailbox->id}", ['plan' => $pro->id])->assertRedirect('/cuenta')->assertSessionHas('status');

        $this->assertSame('pro', $mailbox->fresh()->tier);
        $update = collect($this->stripe->sent('POST', 'subscriptions/sub_1'))->last();
        $this->assertSame('always_invoice', $update['proration_behavior']);
        $this->assertSame('pending_if_incomplete', $update['payment_behavior']);
        // Stripe no admite tax_rates en un cambio pending_if_incomplete: el IVA va en la suscripción
        $this->assertArrayNotHasKey('tax_rates', $update['items'][0]);
        $prices = array_map(fn ($item) => $item['price']['id'], $this->stripe->objects['subscriptions']['sub_1']['items']['data']);
        $this->assertSame([$pro->stripe_price_id], $prices);
    }

    public function test_paid_downgrade_prorates_as_credit(): void
    {
        $mailbox = $this->paidMailbox('pro');

        $this->actingAs($this->user)->post("/cuenta/plan/{$mailbox->id}", ['plan' => $this->plan('basico')->id])->assertRedirect('/cuenta');

        $this->assertSame('basic', $mailbox->fresh()->tier);
        $this->assertSame('create_prorations', collect($this->stripe->sent('POST', 'subscriptions/sub_1'))->last()['proration_behavior']);
    }

    public function test_paid_to_free_cancels_at_period_end_and_can_be_undone(): void
    {
        $mailbox = $this->paidMailbox('basico');
        $this->actingAs($this->user);

        $this->post("/cuenta/plan/{$mailbox->id}", ['plan' => $this->plan('gratis')->id])->assertRedirect('/cuenta');
        $this->assertTrue($this->stripe->objects['subscriptions']['sub_1']['cancel_at_period_end']);
        $this->assertSame('basic', $mailbox->fresh()->tier);                      // hasta el final del periodo
        $this->get("/cuenta/plan/{$mailbox->id}")->assertSee('Deshacer y seguir con mi plan');
        $this->get('/cuenta')->assertSee('Cancelado')->assertSee('Sigues con el plan Básico hasta el')->assertSee('y después pasa a gratis');

        $this->post("/cuenta/plan/{$mailbox->id}/deshacer")->assertRedirect('/cuenta');
        $this->assertFalse($this->stripe->objects['subscriptions']['sub_1']['cancel_at_period_end']);
    }

    public function test_with_free_closed_only_older_mailboxes_can_still_go_free(): void
    {
        // D-032: el gratis deja de verse en las altas; los buzones de antes conservan su paso a gratis
        $this->plan('gratis')->updateQuietly(['is_active' => false]);
        config(['lifecycle.free_closed_at' => now()->addMinute()->utc()->toDateTimeString()]);
        $mailbox = $this->paidMailbox('basico');

        $this->assertTrue(app(MailboxBilling::class)->fitsFree($mailbox));
        $this->actingAs($this->user)->get("/cuenta/plan/{$mailbox->id}")->assertSee('Gratis')->assertDontSee('Cancelar mi plan');

        config(['lifecycle.free_closed_at' => now()->subMinute()->utc()->toDateTimeString()]);
        $this->assertFalse(app(MailboxBilling::class)->fitsFree($mailbox));
        $this->get("/cuenta/plan/{$mailbox->id}")->assertSee('Cancelar mi plan')->assertSee('Mini')
            ->assertDontSee('Este buzón no puede pasar al plan gratis');
        $this->post("/cuenta/plan/{$mailbox->id}", ['plan' => $this->plan('gratis')->id])->assertSessionHasErrors('plan');
    }

    public function test_a_new_paid_mailbox_is_lost_when_its_plan_ends_once_free_is_closed(): void
    {
        Mail::fake();
        $this->plan('gratis')->updateQuietly(['is_active' => false]);
        config(['lifecycle.free_closed_at' => now()->subMinute()->utc()->toDateTimeString()]);
        $mailbox = $this->paidMailbox('mini-anual');

        app(MailboxBilling::class)->ended(['id' => 'sub_1', 'metadata' => ['mailbox_id' => $mailbox->id], 'items' => ['data' => []]]);

        $this->assertSame('mini-anual', $mailbox->fresh()->plan->slug);          // no pasa a gratis
        Mail::assertQueued(LifecycleNotice::class, fn ($mail) => $mail->type === 'ended');
    }

    public function test_free_is_not_offered_when_not_allowed(): void
    {
        $this->mailbox('gratis', 'anagratis');                                     // ya tiene su gratis
        $mailbox = $this->paidMailbox('basico');

        $this->actingAs($this->user)->get("/cuenta/plan/{$mailbox->id}")->assertSee('Ya tienes un buzón gratis');
        $this->post("/cuenta/plan/{$mailbox->id}", ['plan' => $this->plan('gratis')->id])
            ->assertSessionHasErrors(['plan' => 'Ya tienes un buzón gratis: cada cuenta incluye uno.']);
    }

    public function test_a_mailbox_that_cannot_go_free_is_cancelled_with_a_warning_and_an_email(): void
    {
        Mail::fake();
        $this->mailbox('gratis', 'anagratis');                                     // ya tiene su gratis: este se perdería
        $mailbox = $this->paidMailbox('basico');
        $end = now()->addMonth()->timezone('Europe/Madrid')->format('d/m/Y');
        $delete = now()->addMonth()->addDays(30)->timezone('Europe/Madrid')->format('d/m/Y');

        $this->actingAs($this->user)->get("/cuenta/plan/{$mailbox->id}")
            ->assertSee('Cancelar mi plan')->assertSee('Si cancelas, lo perderás', false)
            ->assertSee("el {$delete} borraremos todo su correo", false);

        $this->post("/cuenta/plan/{$mailbox->id}/cancelar")->assertRedirect('/cuenta')->assertSessionHas('status');
        $this->assertTrue($this->stripe->objects['subscriptions']['sub_1']['cancel_at_period_end']);
        $this->assertSame('basic', $mailbox->fresh()->tier);                      // hasta el final del periodo
        Mail::assertQueued(LifecycleNotice::class, fn ($mail) => $mail->type === 'cancelled' && $mail->hasTo('ana@gmail.com')
            && $mail->date === $end && $mail->deleteDate === $delete);

        $this->get("/cuenta/plan/{$mailbox->id}")->assertSee('perderás este buzón', false)->assertSee('Deshacer y seguir con mi plan')
            ->assertDontSee('Cancelar mi plan');
        $this->get('/cuenta')->assertSee('se suspende y, más adelante, se borra');

        $this->post("/cuenta/plan/{$mailbox->id}/deshacer")->assertRedirect('/cuenta');
        $this->assertFalse($this->stripe->objects['subscriptions']['sub_1']['cancel_at_period_end']);
    }

    public function test_a_mailbox_that_fits_free_goes_free_instead_of_cancelling(): void
    {
        $mailbox = $this->paidMailbox('basico');

        $this->actingAs($this->user)->get("/cuenta/plan/{$mailbox->id}")->assertDontSee('Cancelar mi plan');
        $this->post("/cuenta/plan/{$mailbox->id}/cancelar")->assertSessionHasErrors('plan');
        $this->assertFalse($this->stripe->objects['subscriptions']['sub_1']['cancel_at_period_end']);
    }

    public function test_internal_mailboxes_have_no_plan_to_change(): void
    {
        $mailbox = $this->mailbox('basico');
        $mailbox->update(['tier' => 'system', 'plan_id' => null]);

        $this->actingAs($this->user)->get('/cuenta')->assertSee('Cuenta interna')->assertDontSee('Cambiar de plan');
        $this->get("/cuenta/plan/{$mailbox->id}")->assertNotFound();
    }

    public function test_cannot_change_someone_elses_plan(): void
    {
        $mailbox = $this->mailbox('gratis');
        $this->actingAs(User::factory()->create())->get("/cuenta/plan/{$mailbox->id}")->assertNotFound();
    }
}
