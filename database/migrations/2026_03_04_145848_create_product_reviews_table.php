<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id')->index();
            $table->unsignedBigInteger('user_id')->index();
            $table->tinyInteger('rating')->default(0);
            $table->text('review')->nullable();
            $table->text('images')->nullable();
            $table->tinyInteger('status')->default(0)->comment('0: pending, 1: approved, 2: rejected');
            $table->tinyInteger('is_viewed')->default(0);
            $table->text('reject_reason')->nullable();
            $table->timestamps();
        });

        Schema::create('product_review_replies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_review_id')->index();
            $table->unsignedBigInteger('admin_id')->default(0);
            $table->text('comment')->nullable();
            $table->text('images')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_review_replies');
        Schema::dropIfExists('product_reviews');
    }
};
