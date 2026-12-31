@use('SchilinskiAlexander\MoonShineShop\Support\Price')
@php
    $channel = app(\SchilinskiAlexander\MoonShineShop\Channels\ChannelContext::class)->current();
    $tierSource = app(\SchilinskiAlexander\MoonShineTierPrices\Support\Tiers::class);
    $tiers = $tierSource->tiers($product, $channel);
    $rule = $tierSource->rule($product, $channel);
    // Ersparnis gegenüber dem Stückpreis ohne Staffel (Shop-Preis, ggf. Aktionspreis).
    $base = app(\SchilinskiAlexander\MoonShineShop\Contracts\ProductPriceResolver::class)->price($product, $channel);
@endphp
{{-- Staffelpreise des Produkts im aktuellen Shop (moonshine-tier-prices). --}}
@if ($tiers !== [] || ($rule !== null && $rule->min_quantity > 1))
    <section class="tier-prices mt-6" aria-labelledby="tier-prices-{{ $product->id }}">
        @if ($tiers !== [])
            <h2 id="tier-prices-{{ $product->id }}" class="font-semibold">{{ __('moonshine-tier-prices::shop.title') }}</h2>
            <table class="tier-prices__table mt-2 w-full text-left text-sm">
                <thead>
                    <tr class="border-b">
                        <th scope="col" class="py-1">{{ __('moonshine-tier-prices::shop.quantity') }}</th>
                        <th scope="col" class="py-1 text-right">{{ __('moonshine-tier-prices::shop.unit_price') }}</th>
                        <th scope="col" class="py-1 text-right">{{ __('moonshine-tier-prices::shop.saving') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tiers as $tier)
                        <tr class="border-b" data-tier-from="{{ $tier->min_quantity }}">
                            <td class="py-1">{{ __('moonshine-tier-prices::shop.from', ['quantity' => number_format($tier->min_quantity, 0, ',', '.')]) }}</td>
                            <td class="py-1 text-right tabular-nums">{{ Price::format($tier->price) }}</td>
                            <td class="py-1 text-right tabular-nums">
                                @if ($base > 0 && $tier->price < $base)
                                    −{{ (int) round(($base - $tier->price) / $base * 100) }} %
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
        @if ($rule !== null && $rule->min_quantity > 1)
            <p class="tier-prices__note mt-2 text-sm text-gray-600">{{ __('moonshine-tier-prices::shop.minimum', ['quantity' => number_format($rule->min_quantity, 0, ',', '.')]) }}</p>
        @endif
        @if ($rule !== null && $rule->step > 1)
            <p class="tier-prices__note text-sm text-gray-600">{{ __('moonshine-tier-prices::shop.step', ['step' => $rule->step]) }}</p>
        @endif
    </section>
@endif
