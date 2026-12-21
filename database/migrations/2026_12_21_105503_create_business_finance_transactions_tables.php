<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('financial_account_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('vendor_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->date('transaction_date');
            $table->string('description');
            $table->string('external_reference')->nullable();
            $table->string('transaction_type', 30)->default('debit');
            $table->decimal('amount', 20, 4);
            $table->string('currency', 3)->default('USD');
            $table->string('status', 30)->default('unmatched');
            $table->foreignId('matched_expense_id')->nullable()->constrained('expenses')->nullOnDelete();
            $table->timestamp('reconciled_at')->nullable();
            $table->timestamps();
            $table->unique(['business_profile_id', 'financial_account_id', 'external_reference'], 'finance_external_transaction_unique');
            $table->index(['business_profile_id', 'status', 'transaction_date'], 'finance_transaction_status_date_index');
        });

        Schema::create('account_reconciliations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('financial_account_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->date('statement_start_date');
            $table->date('statement_end_date');
            $table->decimal('statement_beginning_balance', 20, 4);
            $table->decimal('statement_ending_balance', 20, 4);
            $table->decimal('reconciliation_difference', 20, 4)->default(0);
            $table->timestamp('locked_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_reconciliations');
        Schema::dropIfExists('financial_transactions');
    }
};
