<?php

namespace App\Livewire\Finance;

use App\Models\Finance\BusinessProfile;
use App\Models\Finance\FinancialAccount;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Accounts extends Component
{
    public bool $showForm = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $financialInstitution = '';

    public string $accountType = 'checking';

    public string $classification = 'business';

    public string $lastFour = '';

    public string $currency = 'USD';

    public string $openingBalance = '0.00';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('finance.accounts.manage'), 403);
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $accountId): void
    {
        $profile = $this->profile();
        $account = FinancialAccount::query()->where('business_profile_id', $profile->id)->findOrFail($accountId);
        $this->editingId = $account->id;
        $this->name = $account->name;
        $this->financialInstitution = $account->financial_institution ?? '';
        $this->accountType = $account->account_type;
        $this->classification = $account->classification;
        $this->lastFour = $account->last_four ?? '';
        $this->currency = $account->currency;
        $this->openingBalance = (string) $account->opening_balance;
        $this->showForm = true;
    }

    public function save(): void
    {
        $profile = $this->profile();
        $this->validate([
            'name' => ['required', 'string', 'max:150'],
            'accountType' => ['required', 'string', 'max:30'],
            'classification' => ['required', 'in:business,personal'],
            'lastFour' => ['nullable', 'digits:4'],
            'currency' => ['required', 'string', 'size:3'],
            'openingBalance' => ['required', 'numeric'],
        ]);

        FinancialAccount::query()->updateOrCreate(
            ['id' => $this->editingId, 'business_profile_id' => $profile->id],
            [
                'business_profile_id' => $profile->id,
                'name' => $this->name,
                'financial_institution' => $this->financialInstitution ?: null,
                'account_type' => $this->accountType,
                'classification' => $this->classification,
                'last_four' => $this->lastFour ?: null,
                'currency' => strtoupper($this->currency),
                'opening_balance' => round((float) $this->openingBalance, 4),
                'opening_balance_date' => now()->toDateString(),
                'is_active' => true,
            ],
        );

        $this->resetForm();
        $this->dispatch('notify', message: 'Payment account saved.');
    }

    public function deactivate(int $accountId): void
    {
        $account = FinancialAccount::query()->where('business_profile_id', $this->profile()->id)->findOrFail($accountId);
        $account->update(['is_active' => false]);
        $this->dispatch('notify', message: 'Payment account deactivated.');
    }

    private function profile(): BusinessProfile
    {
        return BusinessProfile::query()->where('user_id', auth()->id())->firstOrFail();
    }

    private function resetForm(): void
    {
        $this->reset([
            'editingId', 'name', 'financialInstitution', 'lastFour',
            'openingBalance', 'showForm',
        ]);
        $this->accountType = 'checking';
        $this->classification = 'business';
        $this->currency = $this->profile()->default_currency;
        $this->openingBalance = '0.00';
    }

    public function render(): View
    {
        $profile = $this->profile();

        return view('livewire.finance.accounts', [
            'accounts' => FinancialAccount::query()
                ->where('business_profile_id', $profile->id)
                ->orderByDesc('is_active')
                ->orderBy('name')
                ->get(),
        ])->layout('layouts.app');
    }
}
