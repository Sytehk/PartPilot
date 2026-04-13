<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 40)->unique();
            $table->unsignedBigInteger('user_id')->default(0)->index();
            $table->unsignedBigInteger('guest_id')->default(0)->index();
            $table->unsignedBigInteger('coupon_id')->default(0);
            $table->unsignedBigInteger('shipping_method_id')->nullable();
            $table->text('shipping_address')->nullable();
            $table->decimal('subtotal', 28, 8)->default(0);
            $table->decimal('discount', 28, 8)->default(0);
            $table->decimal('shipping_charge', 28, 8)->default(0);
            $table->decimal('total_tax', 28, 8)->default(0);
            $table->decimal('total', 28, 8)->default(0);
            $table->tinyInteger('cod')->default(0);
            $table->tinyInteger('payment_status')->default(0);
            $table->tinyInteger('status')->default(0)->comment('0: pending, 1: paid, 2: processing, 3: dispatched, 4: delivered, 6: returned, 7: cancelled');
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id')->index();
            $table->unsignedBigInteger('product_id')->index();
            $table->unsignedBigInteger('variation_id')->nullable();
            $table->integer('quantity')->default(1);
            $table->decimal('price', 28, 8)->default(0);
            $table->decimal('subtotal', 28, 8)->default(0);
            $table->decimal('total_tax', 28, 8)->default(0);
            $table->text('attribute_values')->nullable();
            $table->timestamps();
        });

        Schema::create('coupon_usages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('coupon_id')->index();
            $table->unsignedBigInteger('user_id')->default(0);
            $table->unsignedBigInteger('guest_id')->default(0);
            $table->unsignedBigInteger('order_id')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupon_usages');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
