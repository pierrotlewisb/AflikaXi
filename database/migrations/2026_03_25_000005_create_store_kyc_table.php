<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_kyc', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('store_id')->constrained('stores')->cascadeOnDelete();
            $table->string('business_name', 200)->nullable();
            $table->enum('business_type', ['individual', 'company', 'association'])->nullable();
            $table->string('registration_number', 100)->nullable();
            $table->enum('id_document_type', ['passport', 'national_id', 'driver_license'])->nullable();
            $table->text('id_document_url')->nullable();
            $table->text('selfie_url')->nullable();
            $table->json('bank_account_info')->nullable();
            $table->json('mobile_money_info')->nullable();
            $table->enum('kyc_status', ['pending', 'under_review', 'approved', 'rejected'])->default('pending')->index();
            $table->foreignUuid('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('submitted_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_kyc');
    }
};
