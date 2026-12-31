<?php

declare(strict_types=1);

namespace SchilinskiAlexander\MoonShineTierPrices\Support;

use SchilinskiAlexander\MoonShineShop\Cart\QuantityRules;
use SchilinskiAlexander\MoonShineShop\Channels\Channel;
use SchilinskiAlexander\MoonShineShop\Contracts\QuantityPolicy;
use SchilinskiAlexander\MoonShineShop\Models\Product;
use SchilinskiAlexander\MoonShineShop\Support\NullQuantityPolicy;

/**
 * Mengenregeln aus dem Admin; ohne Eintrag der Standard des Shops.
 */
final readonly class TierQuantityPolicy implements QuantityPolicy
{
    public function __construct(
        private Tiers $tiers,
        private NullQuantityPolicy $default,
    ) {}

    public function rules(Product $product, Channel $channel): QuantityRules
    {
        return $this->tiers->rule($product, $channel)?->toRules() ?? $this->default->rules($product, $channel);
    }
}
