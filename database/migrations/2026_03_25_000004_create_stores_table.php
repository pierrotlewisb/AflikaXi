<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stores', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('name', 150)->index();
            $table->string('slug', 150)->unique();
            $table->text('description')->nullable();
            $table->text('logo_url')->nullable();
            $table->text('banner_url')->nullable();
            $table->enum('status', ['pending', 'active', 'suspended', 'closed'])->default('pending')->index();
            $table->char('country_code', 2)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('phone_contact', 20)->nullable();
            $table->string('email_contact', 255)->nullable();
            $table->string('whatsapp_number', 20)->nullable();
            $table->decimal('rating_avg', 3, 2)->default(0);
            $table->integer('rating_count')->default(0);
            $table->bigInteger('total_sales')->default(0);
            $table->decimal('commission_rate', 5, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};
