<?php

namespace App\Policies\Finance;

use App\Models\Finance\Expense;
use App\Models\User;

class ExpensePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyPermission(['finance.dashboard.view', 'finance.expenses.view']);
    }

    public function view(User $user, Expense $expense): bool
    {
        return $this->hasProfileAccess($user, $expense)
            && $user->can('finance.expenses.view');
    }

    public function create(User $user): bool
    {
        return $user->can('finance.expenses.create');
    }

    public function update(User $user, Expense $expense): bool
    {
        return $expense->voided_at === null
            && $this->hasProfileAccess($user, $expense)
            && $user->can('finance.expenses.update');
    }

    public function void(User $user, Expense $expense): bool
    {
        return $expense->voided_at === null
            && $this->hasProfileAccess($user, $expense)
            && $user->can('finance.expenses.void');
    }

    private function hasProfileAccess(User $user, Expense $expense): bool
    {
        return $expense->businessProfile()->whereHas('user', fn ($query) => $query->whereKey($user->id))->exists();
    }
}
