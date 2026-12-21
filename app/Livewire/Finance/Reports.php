<?php

namespace App\Livewire\Finance;

use App\Models\Finance\BusinessProfile;
use App\Models\Finance\Expense;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Reports extends Component
{
    public string $startDate = '';

    public string $endDate = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('finance.reports.view'), 403);
        $this->startDate = now()->startOfYear()->toDateString();
        $this->endDate = now()->toDateString();
    }

    private function profile(): BusinessProfile
    {
        return BusinessProfile::query()->where('user_id', auth()->id())->firstOrFail();
    }

    public function render(): View
    {
        $profile = $this->profile();
        $start = strtotime($this->startDate);
        $end = strtotime($this->endDate);
        $expenses = ($start === false || $end === false)
            ? collect()
            : Expense::query()
            ->where('business_profile_id', $profile->id)
            ->whereBetween('expense_date', [date('Y-m-d', $start), date('Y-m-d', $end)])
            ->with(['category', 'vendor', 'paymentAccount'])
            ->latest('expense_date')
            ->get();

        $categoryTotals = $expenses->groupBy(fn (Expense $expense) => $expense->category?->name ?? 'Unclassified')
            ->map(fn ($items) => $items->sum(fn (Expense $expense) => (float) $expense->business_amount))
            ->sortDesc();

        return view('livewire.finance.reports', [
            'expenses' => $expenses,
            'categoryTotals' => $categoryTotals,
            'total' => $expenses->where('status', '!=', 'void')->sum(fn (Expense $expense) => (float) $expense->business_amount),
        ])->layout('layouts.app');
    }
}
