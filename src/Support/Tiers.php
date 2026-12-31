<?php

declare(strict_types=1);

namespace SchilinskiAlexander\MoonShineTierPrices\Support;

use Illuminate\Http\Request;
use SchilinskiAlexander\MoonShineShop\Channels\Channel;
use SchilinskiAlexander\MoonShineShop\Models\Product;
use SchilinskiAlexander\MoonShineTierPrices\Models\QuantityRule;
use SchilinskiAlexander\MoonShineTierPrices\Models\TierPrice;
use WeakMap;

/**
 * Staffeln und Mengenregeln eines Produkts im Kanal, je Request einmal geladen.
 */
final class Tiers
{
    /** @var WeakMap<Request, array<string, array{tiers: list<TierPrice>, rule: QuantityRule|null}>> */
    private WeakMap $cache;

    public function __construct()
    {
        $this->cache = new WeakMap;
    }

    /**
     * Stufen aufsteigend nach Ab-Menge.
     *
     * @return list<TierPrice>
     */
    public function tiers(Product $product, Channel $channel): array
    {
        return $this->load($product, $channel)['tiers'];
    }

    public function rule(Product $product, Channel $channel): ?QuantityRule
    {
        return $this->load($product, $channel)['rule'];
    }

    /**
     * Preis der höchsten Stufe, deren Ab-Menge erreicht ist, sonst null.
     */
    public function priceFor(Product $product, Channel $channel, int $quantity): ?int
    {
        $price = null;

        foreach ($this->tiers($product, $channel) as $tier) {
            if ($quantity >= $tier->min_quantity) {
                $price = $tier->price;
            }
        }

        return $price;
    }

    /**
     * Nach dem Speichern im Admin neu laden.
     */
    public function forget(): void
    {
        $this->cache = new WeakMap;
    }

    /**
     * @return array{tiers: list<TierPrice>, rule: QuantityRule|null}
     */
    private function load(Product $product, Channel $channel): array
    {
        $request = app('request');
        $key = $product->id.'|'.$channel->key;

        if (! isset($this->cache[$request][$key])) {
            $this->cache[$request] = [...($this->cache[$request] ?? []), $key => [
                'tiers' => array_values(TierPrice::query()
                    ->where('product_id', $product->id)
                    ->where('channel_key', $channel->key)
                    ->orderBy('min_quantity')
                    ->get()
                    ->all()),
                'rule' => QuantityRule::query()
                    ->where('product_id', $product->id)
                    ->where('channel_key', $channel->key)
                    ->first(),
            ]];
        }

        return $this->cache[$request][$key];
    }
}
