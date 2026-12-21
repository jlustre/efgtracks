<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_income', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->date('income_date');
            $table->string('income_category', 50);
            $table->string('description');
            $table->decimal('amount', 20, 4);
            $table->string('currency', 3)->default('USD');
            $table->string('status', 30)->default('earned');
            $table->string('source_reference')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['business_profile_id', 'income_date', 'status']);
        });

        Schema::create('reimbursement_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reimbursement_request_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 20, 4);
            $table->date('payment_date');
            $table->string('reference_number')->nullable();
            $table->timestamps();
        });

        Schema::create('tax_categories', function (Blueprint $table) {
            $table->id();
            $table->string('country', 2)->default('US');
            $table->string('code');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('business_structure')->nullable();
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['country', 'code', 'effective_from'], 'tax_category_effective_unique');
        });

        Schema::create('saved_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->string('name');
            $table->string('report_type', 50);
            $table->json('configuration')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saved_reports');
        Schema::dropIfExists('tax_categories');
        Schema::dropIfExists('reimbursement_payments');
        Schema::dropIfExists('business_income');
    }
};
