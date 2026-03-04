<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->tinyInteger('discount_type')->default(1)->comment('1: percent, 2: fixed');
            $table->decimal('amount', 28, 8)->default(0);
            $table->dateTime('start_at')->nullable();
            $table->dateTime('end_at')->nullable();
            $table->integer('priority')->default(1);
            $table->tinyInteger('apply_once_per_cart')->default(0);
            $table->tinyInteger('show_on_section')->default(0);
            $table->string('image')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('offer_product', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('offer_id')->index();
            $table->unsignedBigInteger('product_id')->index();
        });

        Schema::create('offer_category', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('offer_id')->index();
            $table->unsignedBigInteger('category_id')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offer_category');
        Schema::dropIfExists('offer_product');
        Schema::dropIfExists('offers');
    }
};
