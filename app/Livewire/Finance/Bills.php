<?php

namespace App\Livewire\Finance;

use App\Models\Finance\Bill;
use App\Models\Finance\BillPayment;
use App\Models\Finance\BusinessProfile;
use App\Models\Finance\Vendor;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Bills extends Component
{
    public bool $showForm = false;

    public bool $showPaymentForm = false;

    public ?int $billId = null;

    public string $invoiceNumber = '';

    public string $invoiceDate = '';

    public string $dueDate = '';

    public string $amount = '0.00';

    public ?int $vendorId = null;

    public string $notes = '';

    public string $paymentAmount = '0.00';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('finance.expenses.create'), 403);
        $this->invoiceDate = now()->toDateString();
        $this->dueDate = now()->addDays(30)->toDateString();
    }

    public function openCreate(): void
    {
        $this->reset(['billId', 'invoiceNumber', 'vendorId', 'notes', 'amount', 'showForm', 'showPaymentForm']);
        $this->invoiceDate = now()->toDateString();
        $this->dueDate = now()->addDays(30)->toDateString();
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate([
            'invoiceDate' => ['required', 'date'],
            'dueDate' => ['required', 'date', 'after_or_equal:invoiceDate'],
            'amount' => ['required', 'numeric', 'min:0'],
        ]);

        $profile = $this->profile();
        Bill::query()->create([
            'business_profile_id' => $profile->id,
            'created_by' => auth()->id(),
            'vendor_id' => $this->vendorId,
            'invoice_number' => $this->invoiceNumber ?: null,
            'invoice_date' => $this->invoiceDate,
            'due_date' => $this->dueDate,
            'original_amount' => round((float) $this->amount, 4),
            'amount_paid' => 0,
            'currency' => $profile->default_currency,
            'status' => 'unpaid',
            'notes' => $this->notes ?: null,
        ]);
        $this->reset(['billId', 'invoiceNumber', 'vendorId', 'notes', 'amount', 'showForm']);
        $this->dispatch('notify', message: 'Bill added.');
    }

    public function openPayment(int $billId): void
    {
        $this->billId = $billId;
        $this->paymentAmount = '0.00';
        $this->showPaymentForm = true;
    }

    public function recordPayment(): void
    {
        $this->validate(['paymentAmount' => ['required', 'numeric', 'min:0.01']]);
        $profile = $this->profile();
        $bill = Bill::query()->where('business_profile_id', $profile->id)->findOrFail($this->billId);
        $paymentAmount = round((float) $this->paymentAmount, 4);

        BillPayment::query()->create([
            'bill_id' => $bill->id,
            'amount' => $paymentAmount,
            'payment_date' => now()->toDateString(),
        ]);

        $totalPaid = round((float) $bill->amount_paid + $paymentAmount, 4);
        $bill->update([
            'amount_paid' => $totalPaid,
            'status' => $totalPaid >= (float) $bill->original_amount ? 'paid' : 'partially_paid',
        ]);

        $this->reset(['billId', 'paymentAmount', 'showPaymentForm']);
        $this->dispatch('notify', message: 'Bill payment recorded.');
    }

    private function profile(): BusinessProfile
    {
        return BusinessProfile::query()->where('user_id', auth()->id())->firstOrFail();
    }

    public function render(): View
    {
        $profile = $this->profile();

        return view('livewire.finance.bills', [
            'bills' => Bill::query()->where('business_profile_id', $profile->id)->with('vendor')->latest('due_date')->get(),
            'vendors' => Vendor::query()->where('business_profile_id', $profile->id)->where('is_active', true)->orderBy('name')->get(),
        ])->layout('layouts.app');
    }
}
