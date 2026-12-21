<?php

namespace App\Livewire\Finance;

use App\Models\Finance\BusinessProfile;
use App\Models\Finance\Expense;
use App\Models\Finance\ExpenseAttachment;
use App\Models\Finance\ExpenseCategory;
use App\Models\Finance\FinancialAccount;
use App\Models\Finance\Vendor;
use App\Services\Finance\ExpenseService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Expenses extends Component
{
    use WithFileUploads;
    use WithPagination;

    #[Url]
    public string $search = '';

    public ?int $editingId = null;

    public bool $showForm = false;

    public bool $reimbursementEligible = false;

    public string $expenseDate = '';

    public ?int $vendorId = null;

    public ?int $categoryId = null;

    public ?int $paymentAccountId = null;

    public string $description = '';

    public string $businessPurpose = '';

    public string $paymentMethod = 'credit_card';

    public string $amount = '0.00';

    public string $businessUsePercent = '100';

    public string $currency = 'USD';

    public string $taxReviewStatus = 'not_reviewed';

    public string $notes = '';

    public $receipt;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('finance.expenses.view'), 403);
        $this->expenseDate = now()->toDateString();
    }

    public function openCreate(): void
    {
        abort_unless(auth()->user()?->can('finance.expenses.create'), 403);
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $expenseId): void
    {
        $profile = $this->profile();
        $expense = Expense::query()
            ->where('business_profile_id', $profile->id)
            ->findOrFail($expenseId);
        abort_unless(auth()->user()->can('update', $expense), 403);

        $this->editingId = $expense->id;
        $this->expenseDate = $expense->expense_date->toDateString();
        $this->vendorId = $expense->vendor_id;
        $this->categoryId = $expense->category_id;
        $this->paymentAccountId = $expense->payment_account_id;
        $this->description = $expense->description;
        $this->businessPurpose = $expense->business_purpose ?? '';
        $this->paymentMethod = $expense->payment_method ?? 'credit_card';
        $this->amount = (string) $expense->amount;
        $this->businessUsePercent = (string) $expense->business_use_percent;
        $this->currency = $expense->currency;
        $this->taxReviewStatus = $expense->tax_review_status;
        $this->notes = $expense->notes ?? '';
        $this->reimbursementEligible = $expense->reimbursement_eligible;
        $this->showForm = true;
    }

    public function save(ExpenseService $expenseService): void
    {
        $profile = $this->profile();

        $this->validate([
            'expenseDate' => ['required', 'date'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'businessUsePercent' => ['required', 'numeric', 'between:0,100'],
            'currency' => ['required', 'string', 'size:3'],
            'vendorId' => ['nullable', 'integer'],
            'categoryId' => ['nullable', 'integer'],
            'paymentAccountId' => ['nullable', 'integer'],
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf,heic', 'max:10240'],
        ]);

        $data = [
            'expense_date' => $this->expenseDate,
            'vendor_id' => $this->vendorId,
            'category_id' => $this->categoryId,
            'payment_account_id' => $this->paymentAccountId,
            'description' => $this->description,
            'business_purpose' => $this->businessPurpose ?: null,
            'payment_method' => $this->paymentMethod,
            'currency' => strtoupper($this->currency),
            'subtotal' => $this->amount,
            'amount' => $this->amount,
            'business_use_percent' => $this->businessUsePercent,
            'reimbursement_eligible' => $this->reimbursementEligible,
            'tax_review_status' => $this->taxReviewStatus,
            'notes' => $this->notes ?: null,
        ];

        if ($this->editingId) {
            $expense = Expense::query()->where('business_profile_id', $profile->id)->findOrFail($this->editingId);
            abort_unless(auth()->user()->can('update', $expense), 403);
            $expense = $expenseService->update($expense, auth()->user(), $data);
        } else {
            abort_unless(auth()->user()->can('finance.expenses.create'), 403);
            $expense = $expenseService->create($profile, auth()->user(), $data);
        }

        if ($this->receipt) {
            $storedPath = $this->receipt->store('finance/receipts/'.$profile->id, 'local');
            ExpenseAttachment::query()->create([
                'expense_id' => $expense->id,
                'uploaded_by' => auth()->id(),
                'disk' => 'local',
                'path' => $storedPath,
                'original_name' => $this->receipt->getClientOriginalName(),
                'mime_type' => $this->receipt->getMimeType(),
                'size' => $this->receipt->getSize(),
            ]);
        }

        $this->resetForm();
        $this->dispatch('notify', message: 'Expense saved.');
    }

    public function void(int $expenseId, ExpenseService $expenseService): void
    {
        $expense = Expense::query()->where('business_profile_id', $this->profile()->id)->findOrFail($expenseId);
        abort_unless(auth()->user()->can('void', $expense), 403);
        $expenseService->void($expense, auth()->user(), 'Voided from expense list');
        $this->dispatch('notify', message: 'Expense voided.');
    }

    private function profile(): BusinessProfile
    {
        return BusinessProfile::query()->where('user_id', auth()->id())->firstOrFail();
    }

    private function resetForm(): void
    {
        $this->reset([
            'editingId', 'expenseDate', 'vendorId', 'categoryId', 'paymentAccountId',
            'description', 'businessPurpose', 'amount', 'businessUsePercent', 'notes',
            'receipt', 'reimbursementEligible', 'taxReviewStatus', 'showForm',
        ]);
        $this->expenseDate = now()->toDateString();
        $this->amount = '0.00';
        $this->businessUsePercent = '100';
        $this->paymentMethod = 'credit_card';
        $this->taxReviewStatus = 'not_reviewed';
        $this->currency = $this->profile()->default_currency;
    }

    public function render(): View
    {
        $profile = $this->profile();
        $expenses = Expense::query()
            ->where('business_profile_id', $profile->id)
            ->with(['category', 'vendor', 'paymentAccount', 'attachments'])
            ->when($this->search !== '', fn ($query) => $query->where(function ($query) {
                $query->where('description', 'like', '%'.$this->search.'%')
                    ->orWhere('expense_number', 'like', '%'.$this->search.'%');
            }))
            ->latest('expense_date')
            ->paginate(20);

        return view('livewire.finance.expenses', [
            'expenses' => $expenses,
            'categories' => ExpenseCategory::visibleFor($profile->id, activeOnly: true),
            'vendors' => Vendor::query()->where('business_profile_id', $profile->id)->where('is_active', true)->orderBy('name')->get(),
            'accounts' => FinancialAccount::query()->where('business_profile_id', $profile->id)->where('is_active', true)->orderBy('name')->get(),
        ])->layout('layouts.app');
    }
}
