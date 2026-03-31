<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('store_id')->constrained('stores')->cascadeOnDelete();
            $table->foreignUuid('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('name', 191)->index();
            $table->string('slug', 191)->unique();
            $table->text('description')->nullable();
            $table->text('description_html')->nullable();
            $table->decimal('base_price', 12, 2);
            $table->decimal('sale_price', 12, 2)->nullable();
            $table->char('currency', 3)->default('XOF');
            $table->integer('stock_quantity')->default(0);
            $table->integer('low_stock_threshold')->default(5);
            $table->string('sku', 100)->nullable()->index();
            $table->integer('weight_grams')->nullable();
            $table->json('dimensions_cm')->nullable(); // {length, width, height}
            $table->boolean('is_handmade')->default(false);
            $table->char('origin_country', 2)->nullable();
            $table->enum('status', ['draft', 'active', 'archived', 'out_of_stock'])->default('draft')->index();
            $table->decimal('rating_avg', 3, 2)->default(0);
            $table->integer('rating_count')->default(0);
            $table->bigInteger('view_count')->default(0);
            $table->json('tags')->nullable(); // tableau de tags
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
