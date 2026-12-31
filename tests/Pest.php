<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;
use MoonShine\Laravel\Models\MoonshineUser;
use MoonShine\Laravel\Models\MoonshineUserRole;
use SchilinskiAlexander\MoonShineShop\Models\Product;
use SchilinskiAlexander\MoonShineTierPrices\Models\QuantityRule;
use SchilinskiAlexander\MoonShineTierPrices\Models\TierPrice;
use SchilinskiAlexander\MoonShineTierPrices\Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class)->in('Feature');

/**
 * MoonShine-Admin; Rolle 1 ist die Standardrolle aus den MoonShine-Migrationen.
 */
function admin(): MoonshineUser
{
    if (! MoonshineUserRole::query()->whereKey(1)->exists()) {
        MoonshineUserRole::query()->forceCreate(['id' => 1, 'name' => 'Admin']);
    }

    return MoonshineUser::query()->forceCreate([
        'moonshine_user_role_id' => 1,
        'email' => 'admin-'.uniqid().'@example.test',
        'password' => bcrypt('geheim'),
        'name' => 'Admin',
    ]);
}

/**
 * Staffel eines Produkts im Kanal: [ab-menge => preis in Cent].
 *
 * @param  array<int, int>  $tiers
 */
function tiers(Product $product, string $channel, array $tiers): void
{
    foreach ($tiers as $from => $price) {
        TierPrice::query()->create(['product_id' => $product->id, 'channel_key' => $channel, 'min_quantity' => $from, 'price' => $price]);
    }
}

function quantityRule(Product $product, string $channel, int $min, int $step = 1, ?int $max = null): void
{
    QuantityRule::query()->create(['product_id' => $product->id, 'channel_key' => $channel, 'min_quantity' => $min, 'step' => $step, 'max_quantity' => $max]);
}
