<?php

declare(strict_types=1);

use Illuminate\Testing\TestResponse;
use SchilinskiAlexander\MoonShineShop\Models\Product;
use SchilinskiAlexander\MoonShineShop\MoonShine\Resources\Product\ProductResource;
use SchilinskiAlexander\MoonShineTierPrices\Models\QuantityRule;
use SchilinskiAlexander\MoonShineTierPrices\Models\TierPrice;

beforeEach(function (): void {
    $this->product = Product::factory()->create(['name' => ['de' => 'Stoffarmband'], 'slug' => ['de' => 'stoffarmband'], 'price' => 120]);
    $this->admin = admin();
});

/**
 * @param  array<string, array<string, mixed>>  $tierPrices
 */
function saveTiers(Product $product, array $tierPrices): TestResponse
{
    return test()->actingAs(test()->admin, 'moonshine')->putJson(app(ProductResource::class)->getRoute('crud.update', $product->id), [
        'name' => ['de' => 'Stoffarmband'],
        'slug' => ['de' => 'stoffarmband'],
        'type' => $product->type->value,
        'status' => $product->status->value,
        'price' => '1.20',
        'tier_prices' => $tierPrices,
    ]);
}

/**
 * @return array<int, int>
 */
function storedTiers(Product $product, string $channel): array
{
    return TierPrice::query()->where('product_id', $product->id)->where('channel_key', $channel)->orderBy('min_quantity')->pluck('price', 'min_quantity')->all();
}

// @hlv tiers_admin_form
it('speichert Staffel und Regeln je Shop und löscht leere', function (): void {
    saveTiers($this->product, [
        'b2b' => ['min' => '100', 'step' => '', 'max' => '5000', 'tiers' => [
            ['min_quantity' => '200', 'price' => '0,69'],
            ['min_quantity' => '100', 'price' => '0.96'],
        ]],
        'b2c' => ['min' => '', 'step' => '', 'max' => '', 'tiers' => []],
    ])->assertOk();

    $rule = QuantityRule::query()->sole();

    expect(storedTiers($this->product, 'b2b'))->toBe([100 => 96, 200 => 69])
        ->and(storedTiers($this->product, 'b2c'))->toBe([])
        ->and([$rule->channel_key, $rule->min_quantity, $rule->step, $rule->max_quantity])->toBe(['b2b', 100, 1, 5000]);

    $form = (string) $this->actingAs($this->admin, 'moonshine')
        ->get(app(ProductResource::class)->getFormPageUrl($this->product->id))
        ->assertOk()
        ->getContent();

    expect($form)->toContain('Staffelpreise')
        ->toContain('Mindestmenge')
        ->toContain('Stückpreis netto (€)')
        ->toContain('Stückpreis brutto (€)');

    saveTiers($this->product, ['b2b' => ['min' => '', 'step' => '', 'max' => '', 'tiers' => []]])->assertOk();

    expect(storedTiers($this->product, 'b2b'))->toBe([])
        ->and(QuantityRule::query()->count())->toBe(0);
});

// @hlv TIERS_NOT_ASCENDING
it('lehnt doppelte Ab-Mengen und negative Preise ab', function (): void {
    saveTiers($this->product, ['b2b' => ['tiers' => [
        ['min_quantity' => '100', 'price' => '0.96'],
        ['min_quantity' => '100', 'price' => '0.69'],
    ]]])->assertStatus(422)->assertJsonFragment(['Jede Ab-Menge darf in der Staffel nur einmal vorkommen.']);

    saveTiers($this->product, ['b2b' => ['tiers' => [
        ['min_quantity' => '100', 'price' => '-1'],
    ]]])->assertStatus(422);

    expect(TierPrice::query()->count())->toBe(0);
});

// @hlv RULES_INVALID
it('lehnt eine Höchstmenge unter der Mindestmenge ab', function (): void {
    saveTiers($this->product, ['b2b' => ['min' => '100', 'max' => '50', 'tiers' => []]])
        ->assertStatus(422)
        ->assertJsonFragment(['Die Höchstmenge darf nicht unter der Mindestmenge liegen.']);

    saveTiers($this->product, ['b2b' => ['min' => '0', 'tiers' => []]])->assertStatus(422);

    expect(QuantityRule::query()->count())->toBe(0);
});
