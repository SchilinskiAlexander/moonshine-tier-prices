# moonshine-tier-prices

[English](README.md) | [Deutsch](README.de.md) | **Русский**

Оптовые цены (от количества) и минимальные количества для каждого товара и канала в магазине MoonShine (`schilinskialexander/moonshine-shop`), MoonShine v5 / Laravel 13.

![moonshine-tier-prices: Снимок экрана 1](https://raw.githubusercontent.com/SchilinskiAlexander/moonshine-tier-prices/main/docs/images/tier-prices.png)

## Возможности

- Для каждого товара и канала (например, интернет-магазин и магазин для дилеров) – шкала «от количества → цена за штуку».
- Для каждого товара и канала – минимальное количество, шаг (отсчет от минимального количества) и максимальное количество.
- Корзина и оформление заказа считают по наивысшей достигнутой ступени; более низкая цена канала или цена со скидкой сохраняется.
- При изменении количества в корзине ступень выбирается заново; количество вне правил отклоняется с уведомлением.
- Вкладка «Оптовые цены» в форме товара в админ-панели: для каждого канала минимальное количество, шаг, максимальное количество и шкала цен.
- Таблица цен с экономией и минимальным заказом на странице товара (в том числе под конфигуратором, например дизайнером).

Суммы в центах, в режиме цен канала (с НДС или без НДС). Если ничего не задано, действуют значения магазина по умолчанию (количество от 1 до `moonshine-shop.max_quantity`).

## Интеграция с магазином

- `Contracts\QuantityPolicy` → `Support\TierQuantityPolicy`
- `Contracts\LinePriceAdjuster` (приоритет 10) → `Support\TierPriceAdjuster`
- `Contracts\ProductAdminExtension` → `MoonShine\Extensions\ProductTierPricesExtension`
- `moonshine-shop.product_action_partials` → `moonshine-tier-prices::partials.tier-table`

## Установка

```bash
composer require schilinskialexander/moonshine-tier-prices
php artisan migrate
```

Сервис-провайдер подключается автоматически (package discovery).

### Изменение под себя (необязательно)

```bash
php artisan vendor:publish --tag=moonshine-tier-prices-lang
php artisan vendor:publish --tag=moonshine-tier-prices-views
```

## Разработка

```bash
composer install
composer test      # Pest
composer lint      # Pint
composer analyse   # Larastan
```

## Связанные пакеты

| Пакет | Назначение | Связь |
|---|---|---|
| [moonshine-shop](https://github.com/SchilinskiAlexander/moonshine-shop/blob/main/README.ru.md) | Магазин: каталог, корзина, оформление, заказы, личный кабинет | обязателен |
| [moonshine-translatable](https://github.com/SchilinskiAlexander/moonshine-translatable/blob/main/README.ru.md) | Переводимые поля, slug и языковые префиксы | обязателен |

Все пакеты предназначены для MoonShine 5: [обзор на Packagist](https://packagist.org/users/SchilinskiAlexander/packages/).

## Поддержать проект

Если этот пакет экономит вам время, вы можете сказать спасибо через [GitHub Sponsors](https://github.com/sponsors/SchilinskiAlexander). Я коплю на парусный катамаран. ⛵

## Лицензия

MIT, см. [LICENSE](LICENSE).
