<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignUuid('carrier_id')->nullable()->constrained('carriers')->nullOnDelete();
            $table->string('tracking_number', 100)->nullable()->index();
            $table->enum('status', [
                'pending', 'picked_up', 'in_transit', 'out_for_delivery', 'delivered', 'failed', 'returned'
            ])->default('pending')->index();
            $table->date('estimated_delivery')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->json('pickup_address')->nullable();
            $table->json('delivery_address')->nullable();
            $table->integer('weight_grams')->nullable();
            $table->decimal('shipping_cost', 12, 2)->default(0);
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
