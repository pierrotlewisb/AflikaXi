<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carriers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 100);
            $table->string('code', 30)->unique();
            $table->text('api_base_url')->nullable();
            $table->text('api_key_encrypted')->nullable();
            $table->json('countries_served')->nullable(); // tableau de codes pays
            $table->boolean('is_active')->default(true);
            $table->text('logo_url')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carriers');
    }
};
