# moonshine-tier-prices

[English](README.md) | **Deutsch** | [Русский](README.ru.md)

Staffelpreise und Mindestmengen je Produkt und Kanal für den MoonShine-Shop (`schilinskialexander/moonshine-shop`), MoonShine v5 / Laravel 13.

![moonshine-tier-prices: Bildschirmfoto 1](https://raw.githubusercontent.com/SchilinskiAlexander/moonshine-tier-prices/main/docs/images/tier-prices.png)

## Funktionen

- Je Produkt und Kanal (z. B. Onlineshop und Händlershop) eine Staffel „ab Menge → Stückpreis“.
- Je Produkt und Kanal Mindestmenge, Schrittweite (gezählt ab der Mindestmenge) und Höchstmenge.
- Warenkorb und Kasse rechnen mit der höchsten erreichten Stufe; ein günstigerer Kanal- oder Angebotspreis bleibt erhalten.
- Mengenänderungen im Warenkorb wählen die Stufe neu; Mengen außerhalb der Regeln werden mit Hinweis abgelehnt.
- Tab „Staffelpreise“ im Produktformular des Admins, je Kanal mit Mindestmenge, Schritt, Höchstmenge und Staffelliste.
- Staffeltabelle mit Ersparnis und Mindestbestellmenge auf der Produktseite (auch unter einem Konfigurator wie dem Designer).

Beträge in Cent, im Preismodus des Kanals (brutto oder netto). Ohne Eintrag gelten die Standards des Shops (Menge 1 bis `moonshine-shop.max_quantity`).

## Anbindung an den Shop

- `Contracts\QuantityPolicy` → `Support\TierQuantityPolicy`
- `Contracts\LinePriceAdjuster` (Priorität 10) → `Support\TierPriceAdjuster`
- `Contracts\ProductAdminExtension` → `MoonShine\Extensions\ProductTierPricesExtension`
- `moonshine-shop.product_action_partials` → `moonshine-tier-prices::partials.tier-table`

## Installation

```bash
composer require schilinskialexander/moonshine-tier-prices
php artisan migrate
```

Der ServiceProvider wird automatisch erkannt (Package Discovery).

### Anpassen (optional)

```bash
php artisan vendor:publish --tag=moonshine-tier-prices-lang
php artisan vendor:publish --tag=moonshine-tier-prices-views
```

## Entwicklung

```bash
composer install
composer test      # Pest
composer lint      # Pint
composer analyse   # Larastan
```

## Verwandte Pakete

| Paket | Zweck | Beziehung |
|---|---|---|
| [moonshine-shop](https://github.com/SchilinskiAlexander/moonshine-shop/blob/main/README.de.md) | Shop: Katalog, Warenkorb, Kasse, Bestellungen, Kundenkonto | erforderlich |
| [moonshine-translatable](https://github.com/SchilinskiAlexander/moonshine-translatable/blob/main/README.de.md) | Übersetzbare Felder, Slugs und Sprachpräfixe | erforderlich |

Alle Pakete sind für MoonShine 5: [Übersicht auf Packagist](https://packagist.org/users/SchilinskiAlexander/packages/).

## Unterstützen

Wenn dir dieses Paket Zeit spart, kannst du dich über [GitHub Sponsors](https://github.com/sponsors/SchilinskiAlexander) bedanken. Ich spare auf einen Segelkatamaran. ⛵

## Lizenz

MIT, siehe [LICENSE](LICENSE).
