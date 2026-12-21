<?php

namespace App\Livewire\Finance;

use App\Models\Finance\Budget;
use App\Models\Finance\BusinessProfile;
use App\Models\Finance\Expense;
use App\Models\Finance\ExpenseCategory;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Budgets extends Component
{
    public bool $showForm = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $amount = '3000.00';

    public string $periodStart = '';

    public string $periodEnd = '';

    public string $budgetType = 'monthly';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('finance.budgets.manage'), 403);
        $this->periodStart = now()->startOfMonth()->toDateString();
        $this->periodEnd = now()->endOfMonth()->toDateString();
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $budgetId): void
    {
        $budget = Budget::query()->where('business_profile_id', $this->profile()->id)->findOrFail($budgetId);
        $this->editingId = $budget->id;
        $this->name = $budget->name;
        $this->amount = (string) $budget->amount;
        $this->periodStart = $budget->period_start->toDateString();
        $this->periodEnd = $budget->period_end?->toDateString() ?? '';
        $this->budgetType = $budget->budget_type;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:150'],
            'amount' => ['required', 'numeric', 'min:0'],
            'periodStart' => ['required', 'date'],
            'periodEnd' => ['nullable', 'date', 'after_or_equal:periodStart'],
        ]);

        $profile = $this->profile();
        $budget = Budget::query()->updateOrCreate(
            ['id' => $this->editingId, 'business_profile_id' => $profile->id],
            [
                'business_profile_id' => $profile->id,
                'created_by' => auth()->id(),
                'name' => $this->name,
                'budget_type' => $this->budgetType,
                'currency' => $profile->default_currency,
                'amount' => round((float) $this->amount, 4),
                'period_start' => $this->periodStart,
                'period_end' => $this->periodEnd ?: null,
                'is_active' => true,
            ],
        );

        $this->resetForm();
        $this->dispatch('notify', message: 'Budget saved.');
    }

    private function profile(): BusinessProfile
    {
        return BusinessProfile::query()->where('user_id', auth()->id())->firstOrFail();
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'name', 'amount', 'showForm']);
        $this->amount = '3000.00';
        $this->budgetType = 'monthly';
        $this->periodStart = now()->startOfMonth()->toDateString();
        $this->periodEnd = now()->endOfMonth()->toDateString();
    }

    public function render(): View
    {
        $profile = $this->profile();
        $budgets = Budget::query()
            ->where('business_profile_id', $profile->id)
            ->with('items.category')
            ->latest('period_start')
            ->get();

        $budgetRows = $budgets->map(function (Budget $budget) use ($profile): array {
            $spent = Expense::query()
                ->where('business_profile_id', $profile->id)
                ->where('status', '!=', 'void')
                ->whereBetween('expense_date', [
                    $budget->period_start,
                    $budget->period_end ?? now(),
                ])
                ->sum('business_amount');

            $budgetAmount = (float) $budget->amount;
            $spentAmount = (float) $spent;

            return [
                'budget' => $budget,
                'spent' => $spentAmount,
                'remaining' => max(0, $budgetAmount - $spentAmount),
                'percent' => $budgetAmount > 0 ? min(100, round($spentAmount / $budgetAmount * 100, 1)) : 0,
            ];
        });

        return view('livewire.finance.budgets', [
            'budgetRows' => $budgetRows,
            'categories' => ExpenseCategory::visibleFor($profile->id, activeOnly: true),
        ])->layout('layouts.app');
    }
}
