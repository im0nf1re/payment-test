<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders');
            $table->string('provider');
            $table->string('payment_intent_id')->unique();
            $table->string('status')->index();
            $table->unsignedInteger('amount_authorized')->default(0);
            $table->unsignedInteger('amount_captured')->default(0);
            $table->string('last_provider_status')->nullable();
            $table->string('idempotency_key')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
