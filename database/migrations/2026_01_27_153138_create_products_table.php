<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // A product row is created first with only its type, then filled from the
        // product form segments, so the form columns are nullable.
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('product_type', 40)->default('simple')->comment('simple, variable, grouped, external');
            $table->string('name')->nullable();
            $table->string('slug')->nullable()->index();
            $table->longText('description')->nullable();
            $table->text('short_description')->nullable();
            $table->unsignedBigInteger('brand_id')->nullable()->index();
            $table->tinyInteger('is_featured')->default(0);
            $table->tinyInteger('show_deals')->default(0);
            $table->tinyInteger('limited_stock')->default(0);

            $table->string('vehicle_year', 40)->nullable();
            $table->string('vehicle_model')->nullable();
            $table->string('vehicle_engine')->nullable();
            $table->string('vehicle_engine_type')->nullable();

            $table->string('product_url')->nullable();
            $table->string('button_text')->nullable();

            $table->decimal('regular_price', 28, 8)->nullable()->default(0);
            $table->decimal('sale_price', 28, 8)->nullable()->default(0);
            $table->tinyInteger('sale_is_scheduled')->default(0);
            $table->dateTime('schedule_sale_start')->nullable();
            $table->dateTime('schedule_sale_end')->nullable();

            $table->string('tax_status', 40)->nullable()->comment('taxable, tax_free');
            $table->unsignedBigInteger('tax_class')->nullable()->comment('taxes.id');
            $table->tinyInteger('show_tax')->default(0);

            $table->string('sku')->nullable();
            $table->string('gtin')->nullable();
            $table->tinyInteger('inventory_type')->nullable()->default(0)->comment('0: do not track, 1: track');
            $table->integer('stock_quantity')->nullable()->default(0);
            $table->unsignedBigInteger('stock_unit_id')->nullable()->default(0);
            $table->tinyInteger('display_available')->default(0);
            $table->tinyInteger('display_stock_quantity')->default(0);
            $table->integer('min_stock_quantity')->nullable()->default(0);
            $table->tinyInteger('low_stock_activity')->nullable()->default(0)->comment('0: nothing, 1: disable buy button, 2: unpublish');
            $table->tinyInteger('allow_backorder')->nullable();
            $table->integer('threshold_quantity')->nullable()->default(0);
            $table->integer('min_cart_quantity')->nullable()->default(0);
            $table->integer('max_cart_quantity')->nullable()->default(0);

            $table->decimal('weight', 28, 8)->nullable()->default(0);
            $table->decimal('length', 28, 8)->nullable()->default(0);
            $table->decimal('width', 28, 8)->nullable()->default(0);
            $table->decimal('height', 28, 8)->nullable()->default(0);
            $table->unsignedBigInteger('shipping_class')->nullable()->comment('shipping_classes.id');

            $table->integer('up_sell_quantity')->nullable();
            $table->integer('cross_sell_quantity')->nullable();
            $table->text('specifications')->nullable();

            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('category_product', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id')->index();
            $table->unsignedBigInteger('product_id')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_product');
        Schema::dropIfExists('products');
    }
};
