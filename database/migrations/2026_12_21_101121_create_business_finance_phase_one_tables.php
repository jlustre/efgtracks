<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('business_name');
            $table->string('business_owner')->nullable();
            $table->string('business_structure', 50)->default('sole_proprietorship');
            $table->string('country', 2)->default('US');
            $table->string('state_province', 100)->nullable();
            $table->text('business_address')->nullable();
            $table->string('default_currency', 3)->default('USD');
            $table->string('accounting_method', 20)->default('accrual');
            $table->date('fiscal_year_start')->nullable();
            $table->string('registration_number')->nullable();
            $table->string('tax_registration_number')->nullable();
            $table->string('mileage_unit', 10)->default('miles');
            $table->boolean('onboarding_completed')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('financial_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_profile_id')->unique()->constrained()->cascadeOnDelete();
            $table->boolean('receipt_required')->default(false);
            $table->boolean('expense_approval_required')->default(false);
            $table->json('notification_preferences')->nullable();
            $table->string('currency_format', 20)->default('symbol');
            $table->timestamps();
        });

        Schema::create('expense_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_profile_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('expense_categories')->nullOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->string('color', 20)->nullable();
            $table->decimal('default_business_use_percent', 5, 2)->default(100);
            $table->string('tax_code')->nullable();
            $table->string('accountant_review', 30)->default('standard');
            $table->boolean('receipt_required')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->unique(['business_profile_id', 'slug']);
            $table->index(['business_profile_id', 'is_active', 'sort_order'], 'expense_categories_active_order_index');
        });

        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_profile_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('company_name')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('website')->nullable();
            $table->text('billing_address')->nullable();
            $table->foreignId('default_category_id')->nullable()->constrained('expense_categories')->nullOnDelete();
            $table->string('payment_terms', 50)->nullable();
            $table->string('currency', 3)->default('USD');
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['business_profile_id', 'name']);
        });

        Schema::create('financial_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_profile_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('financial_institution')->nullable();
            $table->string('account_type', 30);
            $table->string('classification', 30)->default('business');
            $table->string('last_four', 4)->nullable();
            $table->string('currency', 3)->default('USD');
            $table->decimal('opening_balance', 20, 4)->default(0);
            $table->date('opening_balance_date')->nullable();
            $table->decimal('credit_limit', 20, 4)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['business_profile_id', 'is_active']);
        });

        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('expense_categories')->nullOnDelete();
            $table->foreignId('vendor_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('payment_account_id')->nullable()->constrained('financial_accounts')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('expense_date');
            $table->string('expense_number')->nullable();
            $table->string('description');
            $table->text('business_purpose')->nullable();
            $table->string('payment_method', 30)->nullable();
            $table->string('reference_number')->nullable();
            $table->string('invoice_number')->nullable();
            $table->string('currency', 3)->default('USD');
            $table->decimal('subtotal', 20, 4)->default(0);
            $table->decimal('sales_tax', 20, 4)->default(0);
            $table->decimal('additional_charges', 20, 4)->default(0);
            $table->decimal('discount', 20, 4)->default(0);
            $table->decimal('amount', 20, 4);
            $table->decimal('business_use_percent', 5, 2)->default(100);
            $table->decimal('business_amount', 20, 4)->default(0);
            $table->decimal('personal_amount', 20, 4)->default(0);
            $table->boolean('reimbursement_eligible')->default(false);
            $table->string('tax_review_status', 30)->default('not_reviewed');
            $table->string('status', 30)->default('draft');
            $table->text('notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('voided_at')->nullable();
            $table->foreignId('voided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('void_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['business_profile_id', 'expense_number']);
            $table->index(['business_profile_id', 'expense_date', 'status']);
            $table->index(['business_profile_id', 'category_id']);
        });

        Schema::create('expense_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expense_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('expense_categories')->nullOnDelete();
            $table->string('description');
            $table->decimal('amount', 20, 4);
            $table->decimal('business_use_percent', 5, 2)->default(100);
            $table->decimal('business_amount', 20, 4);
            $table->timestamps();
        });

        Schema::create('expense_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expense_id')->constrained()->cascadeOnDelete();
            $table->foreignId('uploaded_by')->constrained('users')->restrictOnDelete();
            $table->string('disk', 30)->default('private');
            $table->string('path');
            $table->string('original_name');
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('size');
            $table->timestamps();
        });

        Schema::create('receipt_inbox', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('uploaded_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('expense_id')->nullable()->constrained()->nullOnDelete();
            $table->string('disk', 30)->default('private');
            $table->string('path');
            $table->string('original_name');
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('size');
            $table->string('processing_status', 30)->default('pending');
            $table->json('extracted_data')->nullable();
            $table->timestamps();
            $table->index(['business_profile_id', 'processing_status']);
        });

        Schema::create('budgets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->string('name');
            $table->string('budget_type', 30)->default('monthly');
            $table->string('currency', 3)->default('USD');
            $table->decimal('amount', 20, 4);
            $table->date('period_start');
            $table->date('period_end')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['business_profile_id', 'period_start', 'period_end']);
        });

        Schema::create('budget_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('expense_categories')->nullOnDelete();
            $table->decimal('amount', 20, 4);
            $table->timestamps();
        });

        Schema::create('financial_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('affected_type');
            $table->unsignedBigInteger('affected_id')->nullable();
            $table->string('action', 50);
            $table->json('before')->nullable();
            $table->json('after')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->index(['business_profile_id', 'affected_type', 'affected_id'], 'finance_audit_record_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_audit_logs');
        Schema::dropIfExists('budget_items');
        Schema::dropIfExists('budgets');
        Schema::dropIfExists('receipt_inbox');
        Schema::dropIfExists('expense_attachments');
        Schema::dropIfExists('expense_items');
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('financial_accounts');
        Schema::dropIfExists('vendors');
        Schema::dropIfExists('expense_categories');
        Schema::dropIfExists('financial_settings');
        Schema::dropIfExists('business_profiles');
    }
};
