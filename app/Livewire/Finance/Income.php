<?php

namespace App\Livewire\Finance;

use App\Models\Finance\BusinessIncome;
use App\Models\Finance\BusinessProfile;
use App\Models\Finance\Expense;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Income extends Component
{
    public bool $showForm = false;

    public string $incomeDate = '';

    public string $incomeCategory = 'first_year_commissions';

    public string $description = '';

    public string $amount = '0.00';

    public string $status = 'earned';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('finance.income.manage'), 403);
        $this->incomeDate = now()->toDateString();
    }

    public function openCreate(): void
    {
        $this->reset(['description', 'amount', 'showForm']);
        $this->incomeDate = now()->toDateString();
        $this->incomeCategory = 'first_year_commissions';
        $this->status = 'earned';
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate([
            'incomeDate' => ['required', 'date'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
        ]);
        $profile = $this->profile();
        BusinessIncome::query()->create([
            'business_profile_id' => $profile->id,
            'created_by' => auth()->id(),
            'income_date' => $this->incomeDate,
            'income_category' => $this->incomeCategory,
            'description' => $this->description,
            'amount' => round((float) $this->amount, 4),
            'currency' => $profile->default_currency,
            'status' => $this->status,
        ]);
        $this->reset(['description', 'amount', 'showForm']);
        $this->dispatch('notify', message: 'Income recorded.');
    }

    private function profile(): BusinessProfile
    {
        return BusinessProfile::query()->where('user_id', auth()->id())->firstOrFail();
    }

    public function render(): View
    {
        $profile = $this->profile();
        $income = BusinessIncome::query()->where('business_profile_id', $profile->id)->where('status', '!=', 'projected')->latest('income_date')->get();
        $expenses = Expense::query()->where('business_profile_id', $profile->id)->where('status', '!=', 'void')->sum('business_amount');
        $grossIncome = $income->whereIn('status', ['earned', 'received'])->sum(fn (BusinessIncome $item) => (float) $item->amount);
        $netIncome = $grossIncome - (float) $expenses;
        $margin = $grossIncome > 0 ? round($netIncome / $grossIncome * 100, 1) : 0;

        return view('livewire.finance.income', [
            'income' => $income,
            'grossIncome' => $grossIncome,
            'totalExpenses' => (float) $expenses,
            'netIncome' => $netIncome,
            'profitMargin' => $margin,
        ])->layout('layouts.app');
    }
}
