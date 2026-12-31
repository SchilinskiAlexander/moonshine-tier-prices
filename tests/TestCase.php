<?php

declare(strict_types=1);

namespace SchilinskiAlexander\MoonShineTierPrices\Tests;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Schema;
use MoonShine\Laravel\Providers\MoonShineServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use SchilinskiAlexander\MoonShineShop\Providers\ShopServiceProvider;
use SchilinskiAlexander\MoonShineTierPrices\Providers\TierPricesServiceProvider;
use SchilinskiAlexander\MoonShineTranslatable\Providers\TranslatableServiceProvider;
use Spatie\MediaLibrary\MediaLibraryServiceProvider;

abstract class TestCase extends Orchestra
{
    /**
     * @param  Application  $app
     * @return list<class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            MoonShineServiceProvider::class,
            MediaLibraryServiceProvider::class,
            TranslatableServiceProvider::class,
            ShopServiceProvider::class,
            TierPricesServiceProvider::class,
        ];
    }

    /**
     * Tabellen wie in einer Laravel-App (Kundenkonto) und aus spatie/laravel-medialibrary.
     */
    protected function defineDatabaseMigrations(): void
    {
        Schema::create('users', static function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        // Admin-Layout von MoonShine liest ungelesene Benachrichtigungen.
        Schema::create('notifications', static function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', static function (Blueprint $table): void {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        $migration = include __DIR__.'/../vendor/spatie/laravel-medialibrary/database/migrations/create_media_table.php.stub';
        $migration->up();
    }

    /**
     * Zwei Kanäle: B2C ohne Präfix, B2B unter /b2b/shop.
     *
     * @param  Application  $app
     */
    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.locale', 'de');
        $app['config']->set('app.fallback_locale', 'de');
        $app['config']->set('moonshine.locale', 'de');
        $app['config']->set('database.default', 'testing');
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('t', 32)));
        $app['config']->set('moonshine-shop.channels', [
            'b2c' => ['label' => 'Onlineshop'],
            'b2b' => ['label' => 'Händlershop', 'prefix' => 'b2b/shop', 'route_name' => 'b2b.shop', 'prices_include_tax' => false, 'promotions' => false],
        ]);
    }
}
