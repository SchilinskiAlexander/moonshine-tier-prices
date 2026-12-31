<?php

declare(strict_types=1);

namespace SchilinskiAlexander\MoonShineTierPrices\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use SchilinskiAlexander\MoonShineShop\Cart\QuantityRules;
use SchilinskiAlexander\MoonShineShop\Models\Product;

/**
 * Mindestmenge, Schrittweite und Höchstmenge je Produkt und Kanal.
 *
 * @property int $id
 * @property int $product_id
 * @property string $channel_key
 * @property int $min_quantity
 * @property int $step
 * @property int|null $max_quantity
 */
class QuantityRule extends Model
{
    protected $table = 'shop_quantity_rules';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'min_quantity' => 'integer',
            'step' => 'integer',
            'max_quantity' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function toRules(): QuantityRules
    {
        return new QuantityRules($this->min_quantity, $this->step, $this->max_quantity);
    }
}
