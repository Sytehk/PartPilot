<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->default(0)->index();
            $table->string('session_id')->nullable()->index();
            $table->unsignedBigInteger('product_id')->index();
            $table->unsignedBigInteger('variation_id')->nullable();
            $table->integer('quantity')->default(1);
            $table->decimal('price', 28, 8)->default(0);
            $table->decimal('original_price', 28, 8)->default(0);
            $table->unsignedBigInteger('offer_id')->nullable();
            $table->decimal('offer_discount', 28, 8)->nullable()->default(0);
            $table->text('variation_attributes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
