<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('code', 40)->unique();
            $table->string('description')->nullable();
            $table->tinyInteger('discount_type')->default(1)->comment('1: percent, 2: fixed cart, 3: fixed product');
            $table->decimal('amount', 28, 8)->default(0);
            $table->date('expiry_date')->nullable();
            $table->integer('limit_per_coupon')->nullable();
            $table->integer('limit_per_customer')->nullable();
            $table->decimal('minimum_spend', 28, 8)->nullable();
            $table->decimal('maximum_spend', 28, 8)->nullable();
            $table->decimal('max_discount', 28, 8)->nullable()->default(0);
            $table->tinyInteger('exclude_sale_items')->default(0);
            $table->tinyInteger('exclude_offers')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('coupon_product', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('coupon_id')->index();
            $table->unsignedBigInteger('product_id')->index();
        });

        Schema::create('coupon_category', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('coupon_id')->index();
            $table->unsignedBigInteger('category_id')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupon_category');
        Schema::dropIfExists('coupon_product');
        Schema::dropIfExists('coupons');
    }
};
