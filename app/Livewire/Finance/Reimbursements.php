<?php

namespace App\Livewire\Finance;

use App\Models\Finance\BusinessProfile;
use App\Models\Finance\Expense;
use App\Models\Finance\ReimbursementRequest;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Reimbursements extends Component
{
    public bool $showForm = false;

    public string $reimbursementType = 'agency';

    public array $expenseIds = [];

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('finance.expenses.view'), 403);
    }

    public function openCreate(): void
    {
        $this->reset(['expenseIds', 'showForm']);
        $this->reimbursementType = 'agency';
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate(['expenseIds' => ['required', 'array', 'min:1']]);
        $profile = $this->profile();
        $expenses = Expense::query()
            ->where('business_profile_id', $profile->id)
            ->whereIn('id', $this->expenseIds)
            ->where('reimbursement_eligible', true)
            ->get();

        if ($expenses->isEmpty()) {
            $this->addError('expenseIds', 'Select at least one reimbursement-eligible expense.');

            return;
        }
        $requestedAmount = $expenses->sum(fn (Expense $expense) => (float) $expense->business_amount);
        $count = ReimbursementRequest::withTrashed()->where('business_profile_id', $profile->id)->count();

        $request = ReimbursementRequest::query()->create([
            'business_profile_id' => $profile->id,
            'created_by' => auth()->id(),
            'reimbursement_type' => $this->reimbursementType,
            'request_number' => 'REIM-'.now()->format('Y').'-'.str_pad((string) ($count + 1), 5, '0', STR_PAD_LEFT),
            'status' => 'submitted',
            'requested_amount' => $requestedAmount,
        ]);

        foreach ($expenses as $expense) {
            $request->items()->create([
                'expense_id' => $expense->id,
                'amount' => $expense->business_amount,
            ]);
        }

        $this->reset(['expenseIds', 'showForm']);
        $this->dispatch('notify', message: 'Reimbursement request submitted.');
    }

    private function profile(): BusinessProfile
    {
        return BusinessProfile::query()->where('user_id', auth()->id())->firstOrFail();
    }

    public function render(): View
    {
        $profile = $this->profile();

        return view('livewire.finance.reimbursements', [
            'requests' => ReimbursementRequest::query()->where('business_profile_id', $profile->id)->with('items.expense')->latest()->get(),
            'eligibleExpenses' => Expense::query()->where('business_profile_id', $profile->id)->where('reimbursement_eligible', true)->where('status', '!=', 'void')->latest('expense_date')->get(),
        ])->layout('layouts.app');
    }
}
