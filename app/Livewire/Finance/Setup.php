<?php

namespace App\Livewire\Finance;

use App\Models\Finance\BusinessProfile;
use App\Models\Finance\FinancialSetting;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Setup extends Component
{
    public int $step = 1;

    public string $business_name = '';

    public string $business_owner = '';

    public string $business_structure = 'sole_proprietorship';

    public string $country = 'US';

    public string $state_province = '';

    public string $business_address = '';

    public string $default_currency = 'USD';

    public string $accounting_method = 'accrual';

    public string $fiscal_year_start = '';

    public string $registration_number = '';

    public string $tax_registration_number = '';

    public string $mileage_unit = 'miles';

    public bool $receipt_required = false;

    public bool $settingsMode = false;

    public bool $settingsSaved = false;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('finance.settings.manage'), 403);
        $this->settingsMode = request()->routeIs('finance.settings');

        $profile = BusinessProfile::query()->where('user_id', auth()->id())->first();
        if ($profile?->onboarding_completed && request()->routeIs('finance.setup')) {
            $this->redirect(route('finance.dashboard'), navigate: true);
        }

        if ($profile) {
            $this->business_name = $profile->business_name;
            $this->business_structure = $profile->business_structure;
            $this->country = $profile->country;
            $this->default_currency = $profile->default_currency;
            $this->accounting_method = $profile->accounting_method;
            $this->mileage_unit = $profile->mileage_unit;
            $this->business_owner = $profile->business_owner ?? '';
            $this->state_province = $profile->state_province ?? '';
            $this->business_address = $profile->business_address ?? '';
            $this->fiscal_year_start = $profile->fiscal_year_start?->format('Y-m-d') ?? '';
            $this->registration_number = $profile->registration_number ?? '';
            $this->tax_registration_number = $profile->tax_registration_number ?? '';
            $this->receipt_required = (bool) $profile->settings?->receipt_required;
        }
    }

    public function nextStep(): void
    {
        $this->validateStep();
        $this->step = min(4, $this->step + 1);
    }

    public function previousStep(): void
    {
        $this->step = max(1, $this->step - 1);
    }

    public function complete(): void
    {
        $this->validateStep();
        $this->persistProfile();
        $this->redirect(route('finance.dashboard'), navigate: true);
    }

    public function saveSettings(): void
    {
        $this->step = 1;
        $this->validateStep();
        $this->persistProfile();
        $this->settingsSaved = true;
        $this->dispatch('notify', message: 'Business finance settings saved.');
    }

    private function persistProfile(): BusinessProfile
    {
        $profile = BusinessProfile::query()->updateOrCreate(
            ['user_id' => auth()->id()],
            [
                'business_name' => $this->business_name,
                'business_owner' => $this->business_owner ?: auth()->user()->name,
                'business_structure' => $this->business_structure,
                'country' => $this->country,
                'state_province' => $this->state_province ?: null,
                'business_address' => $this->business_address ?: null,
                'default_currency' => $this->default_currency,
                'accounting_method' => $this->accounting_method,
                'fiscal_year_start' => $this->fiscal_year_start ?: null,
                'registration_number' => $this->registration_number ?: null,
                'tax_registration_number' => $this->tax_registration_number ?: null,
                'mileage_unit' => $this->mileage_unit,
                'onboarding_completed' => true,
            ],
        );

        FinancialSetting::query()->updateOrCreate(
            ['business_profile_id' => $profile->id],
            [
                'receipt_required' => $this->receipt_required,
                'expense_approval_required' => false,
                'currency_format' => 'symbol',
            ],
        );

        return $profile;
    }

    private function validateStep(): void
    {
        if ($this->step === 1) {
            $this->validate([
                'business_name' => ['required', 'string', 'max:150'],
                'business_owner' => ['nullable', 'string', 'max:150'],
                'business_structure' => ['required', 'string', 'max:50'],
                'country' => ['required', 'string', 'size:2'],
                'state_province' => ['nullable', 'string', 'max:100'],
                'default_currency' => ['required', 'string', 'size:3'],
                'accounting_method' => ['required', 'in:cash,accrual'],
                'fiscal_year_start' => ['nullable', 'date'],
            ]);
        }
    }

    public function render(): View
    {
        return view('livewire.finance.setup')->layout('layouts.app');
    }
}
