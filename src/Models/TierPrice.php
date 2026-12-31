<?php

declare(strict_types=1);

namespace SchilinskiAlexander\MoonShineTierPrices\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use SchilinskiAlexander\MoonShineShop\Models\Product;

/**
 * Stückpreis ab einer Menge, je Produkt und Kanal. Betrag in Cent, im Preismodus des Kanals.
 *
 * @property int $id
 * @property int $product_id
 * @property string $channel_key
 * @property int $min_quantity
 * @property int $price
 */
class TierPrice extends Model
{
    protected $table = 'shop_tier_prices';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'min_quantity' => 'integer',
            'price' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
