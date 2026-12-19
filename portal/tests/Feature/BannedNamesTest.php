<?php

namespace Tests\Feature;

use App\Mail\LifecycleNotice;
use App\Models\BannedWord;
use App\Models\Domain;
use App\Models\Mailbox;
use App\Models\MailboxState;
use App\Models\Plan;
use App\Models\User;
use App\Services\BannedWords;
use App\Services\MailProvision;
use App\Services\NameAvailability;
use App\Services\NameCheck;
use Database\Seeders\BannedWordsSeeder;
use Database\Seeders\DemoPlansSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\UsesMailserverDatabase;
use Tests\TestCase;

class BannedNamesTest extends TestCase
{
    use RefreshDatabase, UsesMailserverDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpMailserverDatabase();
        $this->seed([BannedWordsSeeder::class, DemoPlansSeeder::class]);
        Mail::fake();
        $this->user = User::factory()->create(['email' => 'ana@gmail.com']);
    }

    private function mailbox(string $plan, string $local): Mailbox
    {
        $plan = Plan::where('slug', $plan)->first();

        return Mailbox::create(['domain_id' => 1, 'user_id' => $this->user->id, 'plan_id' => $plan->id, 'tier' => $plan->tier,
            'local_part' => $local, 'email' => "$local@unagrandeylibre.es", 'password' => 'x', 'can_send' => true, 'quota_bytes' => 1]);
    }

    public static function banned(): array
    {
        return array_map(fn ($n) => [$n], ['hitler', 'adolf.hitler', 'h1tl3r', 'hit.ler', 'hittler', 'soy_nazi', 'n4zi', 'n.a.z.i',
            'pepe1488', 'pepe88', 'pepe.88', '88pepe', '14.88', 'ss', 'waffen.ss', 'ss88', 'sieg.heil', 'putos.moros', 'moros.out', 'kkk']);
    }

    #[DataProvider('banned')]
    public function test_banned_names_are_unavailable(string $name): void
    {
        $check = app(NameAvailability::class)->check($name, Domain::firstOrFail());

        $this->assertSame(NameCheck::UNAVAILABLE, $check->status);
        $this->assertSame('Este nombre no está disponible.', $check->message);
    }

    public static function allowed(): array
    {
        return array_map(fn ($n) => [$n], ['vanessa', 'jessica', 'ignazio', 'ana.zidane', 'nazaret', 'juan1988', 'luis1881', 'tel688123456',
            'javier.franco', 'luis.moro', 'mariconchi', 'reputacion', 'computadora', 'isis.lopez', 'rossello',
            'sergio.matamoros', 'assumpta', 'maria.rosa', 'heliodoro', 'pepe89', 'carmen.gestal', 'ramon.casals']);
    }

    #[DataProvider('allowed')]
    public function test_normal_names_are_not_blocked(string $name): void
    {
        $this->assertNull(app(BannedWords::class)->match($name)?->word);
    }

    public function test_words_are_managed_from_the_database(): void
    {
        $this->assertNull(app(BannedWords::class)->match('palabrota'));
        BannedWord::create(['word' => 'Palabrota', 'match' => 'contains']);
        $this->assertNotNull(app(BannedWords::class)->match('mi.palabrota'));
    }

    public function test_banning_a_free_mailbox_closes_it_and_can_be_undone(): void
    {
        $mailbox = $this->mailbox('gratis', 'pepe88');
        $this->mock(MailProvision::class, function ($mock) use ($mailbox) {
            $mock->shouldReceive('enabled')->andReturn(true);
            $mock->shouldReceive('kick')->once()->with($mailbox->email);
        });

        $this->artisan('names:scan')->expectsOutputToContain('pepe88@unagrandeylibre.es')->assertSuccessful();
        $this->artisan('mailbox:ban', ['emails' => [$mailbox->email]])->assertSuccessful();

        $mailbox->refresh();
        $this->assertSame('suspended', $mailbox->status);
        $this->assertFalse($mailbox->active);
        $this->assertNotNull(MailboxState::for($mailbox->id)->banned_at);
        Mail::assertQueued(LifecycleNotice::class, fn ($m) => $m->type === 'banned' && $m->hasTo('ana@gmail.com')
            && str_contains($m->render(), 'política de uso aceptable'));

        $this->actingAs($this->user)->get(route('account'))->assertOk()
            ->assertSee('Hemos cerrado este buzón')->assertDontSee('Cambiar de plan');
        $this->actingAs($this->user)->get(route('account.plan', $mailbox->id))->assertNotFound();

        $this->artisan('mailbox:ban', ['emails' => [$mailbox->email], '--undo' => true])->assertSuccessful();
        $this->assertSame('active', $mailbox->fresh()->status);
        $this->assertTrue($mailbox->fresh()->active);
        $this->assertNull(MailboxState::for($mailbox->id)->banned_at);
    }

    public function test_paid_mailboxes_are_never_banned(): void
    {
        $mailbox = $this->mailbox('mini-anual', 'hitler');

        $this->artisan('mailbox:ban', ['emails' => [$mailbox->email]])->assertFailed();
        $this->assertSame('active', $mailbox->fresh()->status);
        Mail::assertNothingQueued();
    }
}
