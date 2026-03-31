<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('payment_method', [
                'mobile_money', 'card', 'bank_transfer', 'cash_on_delivery', 'wallet'
            ])->index();
            $table->string('provider', 50)->nullable(); // ex: "Orange Money", "MTN", "Stripe"
            $table->string('provider_tx_id', 191)->unique()->nullable();
            $table->decimal('amount', 14, 2);
            $table->char('currency', 3)->default('XOF');
            $table->enum('status', ['pending', 'completed', 'failed', 'cancelled'])->default('pending')->index();
            $table->string('phone_number', 20)->nullable(); // pour mobile money
            $table->text('failure_reason')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
