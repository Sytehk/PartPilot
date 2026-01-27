<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id')->index();
            // Sorted attribute value ids as JSON text; the code matches it as a plain string.
            $table->string('attribute_values')->nullable();
            $table->decimal('regular_price', 28, 8)->default(0);
            $table->decimal('sale_price', 28, 8)->default(0);
            $table->tinyInteger('sale_is_scheduled')->default(0);
            $table->dateTime('schedule_sale_start')->nullable();
            $table->dateTime('schedule_sale_end')->nullable();
            $table->string('sku')->nullable();
            $table->string('gtin')->nullable();
            $table->tinyInteger('inventory_type')->default(0);
            $table->integer('stock_quantity')->default(0);
            $table->unsignedBigInteger('stock_unit_id')->default(0);
            $table->tinyInteger('display_available')->default(0);
            $table->tinyInteger('display_stock_quantity')->default(0);
            $table->integer('min_stock_quantity')->default(0);
            $table->tinyInteger('low_stock_activity')->default(0);
            $table->integer('threshold_quantity')->default(0);
            $table->tinyInteger('allow_backorder')->default(0);
            $table->integer('min_cart_quantity')->default(0);
            $table->integer('max_cart_quantity')->default(0);
            $table->decimal('weight', 28, 8)->default(0);
            $table->decimal('length', 28, 8)->default(0);
            $table->decimal('width', 28, 8)->default(0);
            $table->decimal('height', 28, 8)->default(0);
            $table->unsignedBigInteger('shipping_class')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variations');
    }
};
