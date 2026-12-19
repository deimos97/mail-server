<?php

namespace App\Http\Controllers;

use App\Models\Domain;
use App\Models\Mailbox;
use App\Models\Plan;
use App\Services\Experiments;
use App\Support\Money;
use App\Support\PlanGroups;
use App\Support\StructuredData;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __invoke(Request $request, Experiments $experiments): View
    {
        // Pruebas A/B: textos de la variante de este visitante (y ?variante=clave:b para probarlas)
        $experiments->forceFromQuery($request->query('variante'));
        $experiments->applyLandingOverrides();

        $models = Plan::visible()->ordered()->with('offers')->get();

        $plans = $models->map(fn (Plan $plan) => [
            'slug' => $plan->slug,
            'name' => $plan->name,
            'description' => $plan->description,
            'features' => $plan->features ?? [],
            'is_free' => $plan->is_free,
            'is_highlighted' => $plan->is_highlighted,
            'interval' => $plan->interval,
            'tier' => $plan->tier,
            'price_cents' => $plan->price_cents,
            'effective_price_cents' => $plan->effectivePriceCents(),
            'offer' => $plan->currentOffer(),
        ]);

        $fromPrice = $this->fillPrices($models);

        // "Ya somos N": buzones activos de clientes (sin los internos), solo a partir de un mínimo
        $count = Cache::remember('landing.mailbox_count', 600,
            fn () => Mailbox::where('status', 'active')->where('tier', '!=', 'system')->count());

        // Home C (rediseño oscuro) como variante del experimento `home-c`; en local, también en /home-c
        $view = $request->route('view') ?? ($experiments->variant('home-c') === 'b' ? 'landing-c' : 'landing');

        return view($view, [
            'domains' => Domain::signup()->pluck('name')->all(),
            'mailboxCount' => $count >= config('landing.counter.min') ? $count : null,
            'plans' => $plans,
            'fromPrice' => $fromPrice,
            'structuredData' => StructuredData::landing($models),
        ]);
    }

    /**
     * Rellena en los textos de config/landing.php los datos del plan de pago más barato (a precio de lista,
     * sin ofertas) y devuelve su precio al mes.
     *
     * @param  Collection<int, Plan>  $plans  los visibles
     */
    private function fillPrices(Collection $plans): string
    {
        $cheapest = $plans->where('is_free', false)->sortBy(fn (Plan $plan) => PlanGroups::yearCents($plan))->first();
        $price = Money::format($cheapest ? PlanGroups::perMonth($cheapest, $cheapest->price_cents) : 0);
        $values = [
            ':plan_desde' => $cheapest?->name ?? '',
            ':precio_desde' => $price,
            ':pago_desde' => $cheapest?->interval === 'year' ? Money::format($cheapest->price_cents).' en un solo pago al año' : 'pago mensual',
        ];

        $texts = config('landing');
        array_walk_recursive($texts, function (&$text) use ($values) {
            $text = is_string($text) ? strtr($text, $values) : $text;
        });
        config(['landing' => $texts]);

        return $price;
    }
}
