<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('general_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name', 40)->nullable();
            $table->string('cur_text', 40)->nullable();
            $table->string('cur_sym', 40)->nullable();
            $table->string('email_from', 40)->nullable();
            $table->string('email_from_name')->nullable();
            $table->text('email_template')->nullable();
            $table->text('sms_template')->nullable();
            $table->string('sms_from')->nullable();
            $table->string('push_title')->nullable();
            $table->text('push_template')->nullable();
            $table->string('base_color', 40)->nullable();
            $table->string('secondary_color', 40)->nullable();
            $table->text('mail_config')->nullable();
            $table->text('sms_config')->nullable();
            $table->text('firebase_config')->nullable();
            $table->text('global_shortcodes')->nullable();
            $table->text('socialite_credentials')->nullable();
            $table->text('config_progress')->nullable();
            $table->tinyInteger('ev')->default(0)->comment('email verification');
            $table->tinyInteger('en')->default(0)->comment('email notification');
            $table->tinyInteger('sv')->default(0)->comment('mobile verification');
            $table->tinyInteger('sn')->default(0)->comment('sms notification');
            $table->tinyInteger('pn')->default(0)->comment('push notification');
            $table->tinyInteger('force_ssl')->default(0);
            $table->tinyInteger('maintenance_mode')->default(0);
            $table->tinyInteger('secure_password')->default(0);
            $table->tinyInteger('agree')->default(0);
            $table->tinyInteger('multi_language')->default(1);
            $table->tinyInteger('registration')->default(1);
            $table->tinyInteger('has_cod')->default(1);
            $table->tinyInteger('show_unit')->default(0);
            $table->string('active_template', 40)->nullable();
            $table->integer('paginate_number')->default(20);
            $table->tinyInteger('currency_format')->default(1)->comment('1: both, 2: text, 3: symbol');
            $table->string('order_number_prefix', 10)->nullable();
            $table->tinyInteger('default_engine')->nullable()->comment('1: Gemini, 2: OpenAI');
            $table->string('gemini_api_key')->nullable();
            $table->string('openai_api_key')->nullable();
            $table->string('openai_api_model')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('general_settings');
    }
};
