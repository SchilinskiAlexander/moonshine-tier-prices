<?php

declare(strict_types=1);

namespace SchilinskiAlexander\MoonShineTierPrices\Providers;

use Illuminate\Support\ServiceProvider;
use SchilinskiAlexander\MoonShineShop\Contracts\LinePriceAdjuster;
use SchilinskiAlexander\MoonShineShop\Contracts\ProductAdminExtension;
use SchilinskiAlexander\MoonShineShop\Contracts\QuantityPolicy;
use SchilinskiAlexander\MoonShineTierPrices\MoonShine\Extensions\ProductTierPricesExtension;
use SchilinskiAlexander\MoonShineTierPrices\Support\TierPriceAdjuster;
use SchilinskiAlexander\MoonShineTierPrices\Support\TierQuantityPolicy;
use SchilinskiAlexander\MoonShineTierPrices\Support\Tiers;

final class TierPricesServiceProvider extends ServiceProvider
{
    public const string TABLE = 'moonshine-tier-prices::partials.tier-table';

    public function register(): void
    {
        $this->app->singleton(Tiers::class);
        $this->app->singleton(QuantityPolicy::class, TierQuantityPolicy::class);
        $this->app->tag([TierPriceAdjuster::class], LinePriceAdjuster::TAG);
        $this->app->tag([ProductTierPricesExtension::class], ProductAdminExtension::TAG);

        // Staffeltabelle unter dem Bestellbereich der Produktseite (auch beim Designer).
        $this->app->booting(static function (): void {
            $partials = array_values((array) config('moonshine-shop.product_action_partials', []));

            if (! \in_array(self::TABLE, $partials, true)) {
                config(['moonshine-shop.product_action_partials' => [self::TABLE, ...$partials]]);
            }
        });
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');
        $this->loadTranslationsFrom(__DIR__.'/../../lang', 'moonshine-tier-prices');
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'moonshine-tier-prices');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../../lang' => $this->app->langPath('vendor/moonshine-tier-prices'),
            ], 'moonshine-tier-prices-lang');

            $this->publishes([
                __DIR__.'/../../resources/views' => resource_path('views/vendor/moonshine-tier-prices'),
            ], 'moonshine-tier-prices-views');
        }
    }
}
