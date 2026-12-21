<?php

namespace App\Livewire\Finance;

use App\Models\Finance\BusinessProfile;
use App\Models\Finance\RecurringExpense;
use App\Models\Finance\Vendor;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class RecurringExpenses extends Component
{
    public bool $showForm = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $amount = '0.00';

    public string $frequency = 'monthly';

    public string $startDate = '';

    public string $nextPaymentDate = '';

    public ?int $vendorId = null;

    public bool $autoCreate = false;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('finance.expenses.create'), 403);
        $this->startDate = now()->toDateString();
        $this->nextPaymentDate = now()->toDateString();
    }

    public function openCreate(): void
    {
        $this->reset(['editingId', 'name', 'amount', 'vendorId', 'autoCreate', 'showForm']);
        $this->frequency = 'monthly';
        $this->startDate = now()->toDateString();
        $this->nextPaymentDate = now()->toDateString();
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:150'],
            'amount' => ['required', 'numeric', 'min:0'],
            'frequency' => ['required', 'string', 'max:30'],
            'startDate' => ['required', 'date'],
            'nextPaymentDate' => ['required', 'date', 'after_or_equal:startDate'],
        ]);

        $profile = $this->profile();
        RecurringExpense::query()->updateOrCreate(
            ['id' => $this->editingId, 'business_profile_id' => $profile->id],
            [
                'business_profile_id' => $profile->id,
                'created_by' => auth()->id(),
                'vendor_id' => $this->vendorId,
                'name' => $this->name,
                'amount' => round((float) $this->amount, 4),
                'currency' => $profile->default_currency,
                'frequency' => $this->frequency,
                'start_date' => $this->startDate,
                'next_payment_date' => $this->nextPaymentDate,
                'auto_create' => $this->autoCreate,
                'reminder_enabled' => true,
                'status' => 'active',
            ],
        );
        $this->reset(['editingId', 'name', 'amount', 'vendorId', 'autoCreate', 'showForm']);
        $this->dispatch('notify', message: 'Recurring expense saved.');
    }

    private function profile(): BusinessProfile
    {
        return BusinessProfile::query()->where('user_id', auth()->id())->firstOrFail();
    }

    public function render(): View
    {
        $profile = $this->profile();

        return view('livewire.finance.recurring-expenses', [
            'recurring' => RecurringExpense::query()->where('business_profile_id', $profile->id)->with('vendor')->latest()->get(),
            'vendors' => Vendor::query()->where('business_profile_id', $profile->id)->where('is_active', true)->orderBy('name')->get(),
        ])->layout('layouts.app');
    }
}
