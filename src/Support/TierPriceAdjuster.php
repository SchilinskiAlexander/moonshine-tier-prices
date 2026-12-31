<?php

declare(strict_types=1);

namespace SchilinskiAlexander\MoonShineTierPrices\Support;

use SchilinskiAlexander\MoonShineShop\Cart\LinePricing;
use SchilinskiAlexander\MoonShineShop\Contracts\LinePriceAdjuster;

/**
 * Stückpreis nach Staffel. Nie teurer als der Kanalpreis (z. B. laufendes Angebot).
 */
final readonly class TierPriceAdjuster implements LinePriceAdjuster
{
    public const int PRIORITY = 10;

    public function __construct(private Tiers $tiers) {}

    public function priority(): int
    {
        return self::PRIORITY;
    }

    public function adjust(LinePricing $pricing): void
    {
        $price = $this->tiers->priceFor($pricing->product, $pricing->channel, $pricing->quantity);

        if ($price !== null) {
            $pricing->unitPrice = min($pricing->unitPrice, $price);
        }
    }
}
