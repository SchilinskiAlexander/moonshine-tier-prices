<?php

declare(strict_types=1);

namespace SchilinskiAlexander\MoonShineTierPrices\MoonShine\Extensions;

use Illuminate\Support\Facades\DB;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\UI\Components\Heading;
use MoonShine\UI\Components\Layout\Column;
use MoonShine\UI\Components\Layout\Grid;
use MoonShine\UI\Components\Tabs\Tab;
use MoonShine\UI\Fields\Json;
use MoonShine\UI\Fields\Number;
use SchilinskiAlexander\MoonShineShop\Channels\Channel;
use SchilinskiAlexander\MoonShineShop\Channels\ChannelRegistry;
use SchilinskiAlexander\MoonShineShop\Contracts\ProductAdminExtension;
use SchilinskiAlexander\MoonShineShop\Models\Product;
use SchilinskiAlexander\MoonShineTierPrices\Models\QuantityRule;
use SchilinskiAlexander\MoonShineTierPrices\Models\TierPrice;
use SchilinskiAlexander\MoonShineTierPrices\Support\Tiers;

/**
 * Tab „Staffelpreise“ im Produktformular: je Kanal Mindestmenge, Schritt,
 * Höchstmenge und eine Liste „ab Menge → Stückpreis“.
 * Formularfelder: `tier_prices[{key}][min|step|max|tiers][…]`.
 */
final class ProductTierPricesExtension implements ProductAdminExtension
{
    private const string INPUT = 'tier_prices';

    public function __construct(private readonly ChannelRegistry $channels) {}

    public function with(): array
    {
        return [];
    }

    public function indexFields(): array
    {
        return [];
    }

    public function formTabs(): array
    {
        $rows = [];

        foreach ($this->channels->all() as $channel) {
            $prefix = self::INPUT.'.'.$channel->key;

            $rows[] = Heading::make($channel->label)->h(3);
            $rows[] = Grid::make([
                Column::make([$this->ruleField($channel, 'min', 'min_quantity')])->columnSpan(4),
                Column::make([$this->ruleField($channel, 'step', 'step')])->columnSpan(4),
                Column::make([$this->ruleField($channel, 'max', 'max_quantity')])->columnSpan(4),
            ]);
            $rows[] = Json::make(self::t('tiers'), $prefix.'.tiers')
                ->fields([
                    Number::make(self::t('from_quantity'), 'min_quantity')->min(1),
                    Number::make(self::t($channel->pricesIncludeTax ? 'unit_price_gross' : 'unit_price_net'), 'price')->min(0)->step(0.01),
                ])
                ->creatable()
                ->removable()
                ->changeFill(static fn (mixed $product): array => $product instanceof Product && $product->exists
                    ? array_map(static fn (TierPrice $tier): array => [
                        'min_quantity' => $tier->min_quantity,
                        'price' => $tier->price / 100,
                    ], TierPrice::query()->where('product_id', $product->id)->where('channel_key', $channel->key)->orderBy('min_quantity')->get()->all())
                    : [])
                // Nur Anzeige und Eingabe: gespeichert wird gesammelt in save() (über das Feld Mindestmenge).
                ->canApply(static fn (): bool => false);
        }

        return [Tab::make(self::t('tab'), $rows)->icon('chart-bar')];
    }

    public function rules(DataWrapperContract $item): array
    {
        $rules = [self::INPUT => ['sometimes', 'array']];

        foreach (array_keys($this->channels->all()) as $key) {
            $prefix = self::INPUT.'.'.$key;
            $rules[$prefix.'.min'] = ['nullable', 'integer', 'min:1'];
            $rules[$prefix.'.step'] = ['nullable', 'integer', 'min:1'];
            $rules[$prefix.'.max'] = ['nullable', 'integer', 'min:1', 'gte:'.$prefix.'.min'];
            $rules[$prefix.'.tiers'] = ['nullable', 'array'];
            $rules[$prefix.'.tiers.*.min_quantity'] = ['required', 'integer', 'min:1', 'distinct'];
            $rules[$prefix.'.tiers.*.price'] = ['required', 'regex:/^\d+([.,]\d{1,2})?$/'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            self::INPUT.'.*.min.min' => self::t('rules_invalid'),
            self::INPUT.'.*.step.min' => self::t('rules_invalid'),
            self::INPUT.'.*.max.gte' => self::t('max_below_min'),
            self::INPUT.'.*.max.min' => self::t('rules_invalid'),
            self::INPUT.'.*.tiers.*.min_quantity.distinct' => self::t('tiers_duplicate'),
            self::INPUT.'.*.tiers.*.min_quantity.required' => self::t('tiers_incomplete'),
            self::INPUT.'.*.tiers.*.price.required' => self::t('tiers_incomplete'),
            self::INPUT.'.*.tiers.*.price.regex' => self::t('tiers_price_invalid'),
        ];
    }

    private function ruleField(Channel $channel, string $input, string $column): Number
    {
        return Number::make(self::t($input), self::INPUT.'.'.$channel->key.'.'.$input)
            ->nullable()
            ->min(1)
            ->hint(self::t($input.'_hint'))
            ->changeFill(static fn (mixed $product): ?int => $product instanceof Product && $product->exists
                ? QuantityRule::query()->where('product_id', $product->id)->where('channel_key', $channel->key)->value($column)
                : null)
            ->onApply(static fn (mixed $item): mixed => $item)
            // Erst nach dem Speichern des Produkts (neue Produkte haben vorher keine ID); einmal je Kanal.
            ->when($input === 'min', static fn (Number $field): Number => $field->onAfterApply(static function (mixed $product) use ($channel): mixed {
                if ($product instanceof Product) {
                    self::save($product, $channel);
                }

                return $product;
            }));
    }

    /**
     * Ersetzt Regeln und Staffeln des Kanals; leere Eingaben löschen sie.
     */
    private static function save(Product $product, Channel $channel): void
    {
        $input = request()->input(self::INPUT.'.'.$channel->key);

        if (! \is_array($input)) {
            return;
        }

        $match = ['product_id' => $product->id, 'channel_key' => $channel->key];
        $number = static fn (mixed $value): ?int => $value === null || $value === '' ? null : (int) $value;
        [$min, $step, $max] = [$number($input['min'] ?? null), $number($input['step'] ?? null), $number($input['max'] ?? null)];

        DB::transaction(static function () use ($match, $min, $step, $max, $input): void {
            if ($min === null && $step === null && $max === null) {
                QuantityRule::query()->where($match)->delete();
            } else {
                QuantityRule::query()->updateOrCreate($match, [
                    'min_quantity' => $min ?? 1,
                    'step' => $step ?? 1,
                    'max_quantity' => $max,
                ]);
            }

            TierPrice::query()->where($match)->delete();

            foreach ((array) ($input['tiers'] ?? []) as $row) {
                if (! \is_array($row) || ($row['min_quantity'] ?? '') === '' || ($row['price'] ?? '') === '') {
                    continue;
                }

                TierPrice::query()->create([
                    ...$match,
                    'min_quantity' => (int) $row['min_quantity'],
                    'price' => (int) round((float) str_replace(',', '.', (string) $row['price']) * 100),
                ]);
            }
        });

        app(Tiers::class)->forget();
    }

    /**
     * @param  array<string, string>  $replace
     */
    private static function t(string $key, array $replace = []): string
    {
        return (string) __('moonshine-tier-prices::admin.'.$key, $replace);
    }
}
