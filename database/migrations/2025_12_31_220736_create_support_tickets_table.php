<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('support_tickets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->default(0)->index();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('ticket', 40)->nullable()->index();
            $table->string('subject')->nullable();
            $table->tinyInteger('status')->default(0)->comment('0: open, 1: answered, 2: replied, 3: closed');
            $table->tinyInteger('priority')->default(0)->comment('1: low, 2: medium, 3: high');
            $table->dateTime('last_reply')->nullable();
            $table->timestamps();
        });

        Schema::create('support_messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('support_ticket_id')->default(0)->index();
            $table->unsignedBigInteger('admin_id')->default(0);
            $table->longText('message')->nullable();
            $table->timestamps();
        });

        Schema::create('support_attachments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('support_message_id')->index();
            $table->string('attachment')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('support_attachments');
        Schema::dropIfExists('support_messages');
        Schema::dropIfExists('support_tickets');
    }
};
