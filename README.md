# moonshine-tier-prices

**English** | [Deutsch](README.de.md) | [Русский](README.ru.md)

Tier prices and minimum quantities per product and channel for the MoonShine shop (`schilinskialexander/moonshine-shop`), MoonShine v5 / Laravel 13.

![moonshine-tier-prices: Screenshot 1](https://raw.githubusercontent.com/SchilinskiAlexander/moonshine-tier-prices/main/docs/images/tier-prices.png)

## Features

- Per product and channel (e.g. online shop and dealer shop) a tier list “from quantity → unit price”.
- Per product and channel a minimum quantity, step (counted from the minimum quantity) and maximum quantity.
- Cart and checkout calculate with the highest tier reached; a cheaper channel or sale price is kept.
- Quantity changes in the cart select the tier anew; quantities outside the rules are rejected with a notice.
- “Tier prices” tab in the admin's product form, per channel with minimum quantity, step, maximum quantity and tier list.
- Tier table with savings and minimum order quantity on the product page (also below a configurator such as the designer).

Amounts in cents, in the price mode of the channel (gross or net). Without an entry, the shop defaults apply (quantity 1 to `moonshine-shop.max_quantity`).

## Integration with the shop

- `Contracts\QuantityPolicy` → `Support\TierQuantityPolicy`
- `Contracts\LinePriceAdjuster` (priority 10) → `Support\TierPriceAdjuster`
- `Contracts\ProductAdminExtension` → `MoonShine\Extensions\ProductTierPricesExtension`
- `moonshine-shop.product_action_partials` → `moonshine-tier-prices::partials.tier-table`

## Installation

```bash
composer require schilinskialexander/moonshine-tier-prices
php artisan migrate
```

The service provider is detected automatically (package discovery).

### Customising (optional)

```bash
php artisan vendor:publish --tag=moonshine-tier-prices-lang
php artisan vendor:publish --tag=moonshine-tier-prices-views
```

## Development

```bash
composer install
composer test      # Pest
composer lint      # Pint
composer analyse   # Larastan
```

## Related packages

| Package | Purpose | Relation |
|---|---|---|
| [moonshine-shop](https://github.com/SchilinskiAlexander/moonshine-shop) | Shop for MoonShine: catalogue, cart, checkout, orders, promotions and customer accounts | required |
| [moonshine-translatable](https://github.com/SchilinskiAlexander/moonshine-translatable) | Translatable fields, slugs and locale prefixes for MoonShine | required |

All packages target MoonShine 5: [overview on Packagist](https://packagist.org/users/SchilinskiAlexander/packages/).

## Support

If this package saves you time, you can say thank you via [GitHub Sponsors](https://github.com/sponsors/SchilinskiAlexander). I am saving up for a sailing catamaran. ⛵

## License

MIT, see [LICENSE](LICENSE).
