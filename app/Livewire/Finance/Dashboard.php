<?php

namespace App\Livewire\Finance;

use App\Models\Finance\BusinessProfile;
use App\Models\Finance\Expense;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Dashboard extends Component
{
    public string $period = 'month';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('finance.dashboard.view'), 403);

        if (! BusinessProfile::query()->where('user_id', auth()->id())->where('onboarding_completed', true)->exists()) {
            $this->redirect(route('finance.setup'), navigate: true);
        }
    }

    public function render(): View
    {
        $profile = BusinessProfile::query()->where('user_id', auth()->id())->firstOrFail();

        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();
        $yearStart = now()->startOfYear();

        $expenses = Expense::query()->where('business_profile_id', $profile->id)->where('status', '!=', 'void');
        $monthlyExpenses = (clone $expenses)->whereBetween('expense_date', [$monthStart, $monthEnd])->sum('business_amount');
        $yearlyExpenses = (clone $expenses)->whereBetween('expense_date', [$yearStart, now()])->sum('business_amount');
        $missingReceipts = (clone $expenses)->doesntHave('attachments')->count();
        $pendingReview = (clone $expenses)->where('tax_review_status', 'not_reviewed')->count();

        $budget = $profile->budgets()
            ->where('is_active', true)
            ->where('period_start', '<=', now())
            ->where(fn ($query) => $query->whereNull('period_end')->orWhere('period_end', '>=', now()))
            ->latest('period_start')
            ->first();

        $monthlyBudget = $budget ? (float) $budget->amount : 3000;
        $remainingBudget = max(0, $monthlyBudget - (float) $monthlyExpenses);

        $categoryTotals = (clone $expenses)
            ->whereBetween('expense_date', [$monthStart, $monthEnd])
            ->with('category')
            ->get()
            ->groupBy(fn (Expense $expense) => $expense->category?->name ?? 'Other')
            ->map(fn ($items) => $items->sum(fn (Expense $expense) => (float) $expense->business_amount))
            ->sortDesc()
            ->take(5);

        $recentExpenses = (clone $expenses)
            ->with(['category', 'vendor'])
            ->latest('expense_date')
            ->limit(8)
            ->get();

        return view('livewire.finance.dashboard', [
            'profile' => $profile,
            'monthlyExpenses' => $monthlyExpenses,
            'yearlyExpenses' => $yearlyExpenses,
            'missingReceipts' => $missingReceipts,
            'pendingReview' => $pendingReview,
            'monthlyBudget' => $monthlyBudget,
            'remainingBudget' => $remainingBudget,
            'categoryTotals' => $categoryTotals,
            'recentExpenses' => $recentExpenses,
        ])->layout('layouts.app');
    }
}
