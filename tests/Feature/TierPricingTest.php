<?php

declare(strict_types=1);

use SchilinskiAlexander\MoonShineShop\Models\Cart;
use SchilinskiAlexander\MoonShineShop\Models\Product;

beforeEach(function (): void {
    $this->band = Product::factory()->create([
        'name' => ['de' => 'Stoffarmband'],
        'slug' => ['de' => 'stoffarmband'],
        'price' => 120,
        'sold_individually' => false,
    ]);
});

function tierCart(string $channel): ?Cart
{
    return Cart::query()->where('channel', $channel)->latest('id')->first();
}

/**
 * Stückpreis der ersten Position, wie ihn der Warenkorb des Kanals berechnet.
 */
function tierUnitPrice(string $prefix, string $channel): string
{
    $cookie = $channel === 'b2c' ? 'shop_cart' : 'shop_cart_b2b';
    $html = (string) test()->withCookie($cookie, (string) tierCart($channel)?->token)->get($prefix.'/warenkorb')->assertOk()->getContent();
    preg_match('/<td class="py-3">([^<]+€)<\/td>/u', $html, $match);

    return trim(html_entity_decode($match[1] ?? ''));
}

// @hlv tiers_select_highest
it('wählt die höchste erreichte Stufe und bleibt nie über dem Kanalpreis', function (int $quantity, string $expected): void {
    quantityRule($this->band, 'b2c', 1);
    tiers($this->band, 'b2c', [100 => 96, 200 => 69, 300 => 56]);

    $this->post('/warenkorb', ['product_id' => $this->band->id, 'quantity' => $quantity])->assertSessionHas('success');

    expect(tierUnitPrice('', 'b2c'))->toBe($expected);
})->with([
    'unter der ersten Stufe' => [99, '1,20 €'],
    'genau erste Stufe' => [100, '0,96 €'],
    'zwischen Stufen' => [250, '0,69 €'],
    'über der letzten' => [5000, '0,56 €'],
]);

// @hlv tiers_select_highest
it('behält einen günstigeren Angebotspreis', function (): void {
    quantityRule($this->band, 'b2c', 1);
    $this->band->update(['sale_price' => 50]);
    tiers($this->band, 'b2c', [100 => 96]);

    $this->post('/warenkorb', ['product_id' => $this->band->id, 'quantity' => 100]);

    expect(tierUnitPrice('', 'b2c'))->toBe('0,50 €');
});

// @hlv tiers_per_channel
it('trennt Staffeln je Shop', function (): void {
    quantityRule($this->band, 'b2c', 1);
    quantityRule($this->band, 'b2b', 1);
    tiers($this->band, 'b2b', [100 => 80]);

    $this->post('/warenkorb', ['product_id' => $this->band->id, 'quantity' => 100]);
    $this->post('/b2b/shop/warenkorb', ['product_id' => $this->band->id, 'quantity' => 100]);

    expect(tierUnitPrice('', 'b2c'))->toBe('1,20 €')
        ->and(tierUnitPrice('/b2b/shop', 'b2b'))->toBe('0,80 €');
});

// @hlv tiers_quantity_policy
it('wendet Mindestmenge, Schritt und Höchstmenge des Shops an', function (): void {
    quantityRule($this->band, 'b2b', 100, 50, 5000);

    $this->post('/b2b/shop/warenkorb', ['product_id' => $this->band->id, 'quantity' => 50])
        ->assertSessionHas('error', 'Die Mindestmenge beträgt 100 Stück.');
    $this->post('/b2b/shop/warenkorb', ['product_id' => $this->band->id, 'quantity' => 120])
        ->assertSessionHas('error');
    $this->post('/b2b/shop/warenkorb', ['product_id' => $this->band->id, 'quantity' => 6000])
        ->assertSessionHas('error', 'Die Höchstmenge beträgt 5000 Stück.');
    $this->post('/b2b/shop/warenkorb', ['product_id' => $this->band->id, 'quantity' => 150])
        ->assertSessionHas('success');

    // Ohne Regel: Standard des Shops.
    $this->post('/warenkorb', ['product_id' => $this->band->id, 'quantity' => 2])->assertSessionHas('success');
    $this->post('/warenkorb', ['product_id' => $this->band->id, 'quantity' => 100])->assertSessionHas('error', 'Die Höchstmenge beträgt 99 Stück.');
});

// @hlv tiers_product_table
it('zeigt die Staffel des Shops auf der Produktseite', function (): void {
    tiers($this->band, 'b2b', [100 => 96, 200 => 69]);
    quantityRule($this->band, 'b2b', 100);

    $this->get('/b2b/shop/produkt/stoffarmband')
        ->assertOk()
        ->assertSeeText('Staffelpreise')
        ->assertSeeText('ab 100 Stück')
        ->assertSeeText('0,69 €')
        ->assertSeeText('−20 %')
        ->assertSeeText('−43 %')
        ->assertSeeText('Mindestbestellmenge: 100 Stück')
        ->assertSee('value="100" min="100"', false);

    $this->get('/produkt/stoffarmband')
        ->assertOk()
        ->assertDontSeeText('Staffelpreise');
});

// @hlv tiers_cart_reprices
it('berechnet den Stückpreis nach einer Mengenänderung neu', function (): void {
    tiers($this->band, 'b2c', [1 => 120, 50 => 96, 90 => 56]);

    $this->post('/warenkorb', ['product_id' => $this->band->id, 'quantity' => 50]);
    expect(tierUnitPrice('', 'b2c'))->toBe('0,96 €');

    $item = tierCart('b2c')?->items()->sole();
    $this->withCookie('shop_cart', (string) tierCart('b2c')?->token)
        ->patch('/warenkorb', ['quantities' => [$item->id => 90]])
        ->assertSessionHas('success');

    expect(tierUnitPrice('', 'b2c'))->toBe('0,56 €');
});
