<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_profile_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('make')->nullable();
            $table->string('model')->nullable();
            $table->string('ownership_type', 30)->default('owned');
            $table->decimal('beginning_odometer', 12, 2)->nullable();
            $table->decimal('ending_odometer', 12, 2)->nullable();
            $table->string('default_mileage_unit', 10)->default('miles');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('mileage_rates', function (Blueprint $table) {
            $table->id();
            $table->string('country', 2)->default('US');
            $table->string('jurisdiction', 100)->nullable();
            $table->decimal('rate', 10, 4);
            $table->string('unit', 10)->default('miles');
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->timestamps();
            $table->index(['country', 'jurisdiction', 'effective_from']);
        });

        Schema::create('mileage_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->date('trip_date');
            $table->string('start_location')->nullable();
            $table->string('destination')->nullable();
            $table->boolean('round_trip')->default(false);
            $table->decimal('starting_odometer', 12, 2)->nullable();
            $table->decimal('ending_odometer', 12, 2)->nullable();
            $table->decimal('distance', 12, 2);
            $table->string('unit', 10)->default('miles');
            $table->string('trip_classification', 50);
            $table->text('business_purpose')->nullable();
            $table->decimal('parking_fees', 20, 4)->default(0);
            $table->decimal('toll_fees', 20, 4)->default(0);
            $table->decimal('rate', 10, 4)->default(0);
            $table->decimal('mileage_amount', 20, 4)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['business_profile_id', 'trip_date']);
        });

        Schema::create('recurring_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('expense_categories')->nullOnDelete();
            $table->foreignId('payment_account_id')->nullable()->constrained('financial_accounts')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->string('name');
            $table->decimal('amount', 20, 4);
            $table->string('currency', 3)->default('USD');
            $table->string('frequency', 30);
            $table->date('start_date');
            $table->date('next_payment_date');
            $table->date('end_date')->nullable();
            $table->date('renewal_date')->nullable();
            $table->boolean('auto_create')->default(false);
            $table->boolean('reminder_enabled')->default(true);
            $table->string('status', 30)->default('active');
            $table->timestamps();
            $table->softDeletes();
            $table->index(['business_profile_id', 'status', 'next_payment_date'], 'recurring_next_payment_index');
        });

        Schema::create('recurring_expense_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recurring_expense_id')->constrained()->cascadeOnDelete();
            $table->foreignId('expense_id')->nullable()->constrained()->nullOnDelete();
            $table->date('scheduled_date');
            $table->string('status', 30)->default('created');
            $table->timestamps();
            $table->unique(['recurring_expense_id', 'scheduled_date'], 'recurring_log_schedule_unique');
        });

        Schema::create('bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('expense_categories')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->string('invoice_number')->nullable();
            $table->date('invoice_date');
            $table->date('due_date');
            $table->decimal('original_amount', 20, 4);
            $table->decimal('amount_paid', 20, 4)->default(0);
            $table->string('currency', 3)->default('USD');
            $table->string('status', 30)->default('unpaid');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['business_profile_id', 'status', 'due_date'], 'bills_status_due_index');
        });

        Schema::create('bill_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bill_id')->constrained()->cascadeOnDelete();
            $table->foreignId('payment_account_id')->nullable()->constrained('financial_accounts')->nullOnDelete();
            $table->foreignId('expense_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('amount', 20, 4);
            $table->date('payment_date');
            $table->string('reference_number')->nullable();
            $table->timestamps();
        });

        Schema::create('reimbursement_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->string('reimbursement_type', 30)->default('agency');
            $table->string('request_number');
            $table->string('status', 30)->default('draft');
            $table->decimal('requested_amount', 20, 4)->default(0);
            $table->decimal('approved_amount', 20, 4)->default(0);
            $table->decimal('paid_amount', 20, 4)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['business_profile_id', 'request_number']);
        });

        Schema::create('reimbursement_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reimbursement_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('expense_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 20, 4);
            $table->timestamps();
            $table->unique(['reimbursement_request_id', 'expense_id'], 'reimbursement_request_expense_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reimbursement_items');
        Schema::dropIfExists('reimbursement_requests');
        Schema::dropIfExists('bill_payments');
        Schema::dropIfExists('bills');
        Schema::dropIfExists('recurring_expense_logs');
        Schema::dropIfExists('recurring_expenses');
        Schema::dropIfExists('mileage_logs');
        Schema::dropIfExists('mileage_rates');
        Schema::dropIfExists('vehicles');
    }
};
