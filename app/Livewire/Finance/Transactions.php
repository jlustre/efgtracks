<?php

namespace App\Livewire\Finance;

use App\Models\Finance\AccountReconciliation;
use App\Models\Finance\BusinessProfile;
use App\Models\Finance\Expense;
use App\Models\Finance\FinancialAccount;
use App\Models\Finance\FinancialTransaction;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Transactions extends Component
{
    public bool $showForm = false;

    public bool $showReconciliationForm = false;

    public ?int $accountId = null;

    public string $transactionDate = '';

    public string $description = '';

    public string $amount = '0.00';

    public string $transactionType = 'debit';

    public ?int $matchedExpenseId = null;

    public string $statementStartDate = '';

    public string $statementEndDate = '';

    public string $beginningBalance = '0.00';

    public string $endingBalance = '0.00';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('finance.transactions.import'), 403);
        $this->transactionDate = now()->toDateString();
        $this->statementStartDate = now()->startOfMonth()->toDateString();
        $this->statementEndDate = now()->endOfMonth()->toDateString();
    }

    public function openCreate(): void
    {
        $this->reset(['accountId', 'description', 'amount', 'matchedExpenseId', 'showForm']);
        $this->transactionDate = now()->toDateString();
        $this->transactionType = 'debit';
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate([
            'transactionDate' => ['required', 'date'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'accountId' => ['nullable', 'integer'],
        ]);
        $profile = $this->profile();
        FinancialTransaction::query()->create([
            'business_profile_id' => $profile->id,
            'financial_account_id' => $this->accountId,
            'created_by' => auth()->id(),
            'transaction_date' => $this->transactionDate,
            'description' => $this->description,
            'transaction_type' => $this->transactionType,
            'amount' => round((float) $this->amount, 4),
            'currency' => $profile->default_currency,
            'status' => $this->matchedExpenseId ? 'matched' : 'unmatched',
            'matched_expense_id' => $this->matchedExpenseId,
            'reconciled_at' => $this->matchedExpenseId ? now() : null,
        ]);
        $this->reset(['accountId', 'description', 'amount', 'matchedExpenseId', 'showForm']);
        $this->dispatch('notify', message: 'Transaction added.');
    }

    public function reconcile(): void
    {
        abort_unless(auth()->user()?->can('finance.transactions.reconcile'), 403);
        $this->validate([
            'accountId' => ['required', 'integer'],
            'statementStartDate' => ['required', 'date'],
            'statementEndDate' => ['required', 'date', 'after_or_equal:statementStartDate'],
            'beginningBalance' => ['required', 'numeric'],
            'endingBalance' => ['required', 'numeric'],
        ]);

        $profile = $this->profile();
        AccountReconciliation::query()->create([
            'business_profile_id' => $profile->id,
            'financial_account_id' => $this->accountId,
            'created_by' => auth()->id(),
            'statement_start_date' => $this->statementStartDate,
            'statement_end_date' => $this->statementEndDate,
            'statement_beginning_balance' => round((float) $this->beginningBalance, 4),
            'statement_ending_balance' => round((float) $this->endingBalance, 4),
            'reconciliation_difference' => 0,
        ]);
        $this->showReconciliationForm = false;
        $this->dispatch('notify', message: 'Reconciliation record created.');
    }

    private function profile(): BusinessProfile
    {
        return BusinessProfile::query()->where('user_id', auth()->id())->firstOrFail();
    }

    public function render(): View
    {
        $profile = $this->profile();

        return view('livewire.finance.transactions', [
            'transactions' => FinancialTransaction::query()
                ->where('business_profile_id', $profile->id)
                ->with(['account', 'matchedExpense'])
                ->latest('transaction_date')
                ->get(),
            'accounts' => FinancialAccount::query()->where('business_profile_id', $profile->id)->where('is_active', true)->get(),
            'expenses' => Expense::query()->where('business_profile_id', $profile->id)->where('status', '!=', 'void')->latest('expense_date')->limit(100)->get(),
            'reconciliations' => AccountReconciliation::query()->where('business_profile_id', $profile->id)->with('account')->latest()->get(),
        ])->layout('layouts.app');
    }
}
