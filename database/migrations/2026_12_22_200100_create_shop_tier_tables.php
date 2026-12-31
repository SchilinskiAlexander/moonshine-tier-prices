<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Staffelpreise (Stückpreis ab Menge, Cent im Preismodus des Kanals) und
 * Mengenregeln je Produkt und Kanal.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shop_tier_prices', static function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->constrained('shop_products')->cascadeOnDelete();
            $table->string('channel_key', 32);
            $table->unsignedInteger('min_quantity');
            $table->unsignedInteger('price');
            $table->timestamps();

            $table->unique(['product_id', 'channel_key', 'min_quantity']);
        });

        Schema::create('shop_quantity_rules', static function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->constrained('shop_products')->cascadeOnDelete();
            $table->string('channel_key', 32);
            $table->unsignedInteger('min_quantity')->default(1);
            $table->unsignedInteger('step')->default(1);
            $table->unsignedInteger('max_quantity')->nullable();
            $table->timestamps();

            $table->unique(['product_id', 'channel_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shop_quantity_rules');
        Schema::dropIfExists('shop_tier_prices');
    }
};
