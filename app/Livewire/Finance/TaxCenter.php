<?php

namespace App\Livewire\Finance;

use App\Models\Finance\BusinessProfile;
use App\Models\Finance\Expense;
use App\Models\Finance\MileageLog;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class TaxCenter extends Component
{
    public string $year = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('finance.tax.review'), 403);
        $this->year = now()->format('Y');
    }

    private function profile(): BusinessProfile
    {
        return BusinessProfile::query()->where('user_id', auth()->id())->firstOrFail();
    }

    public function render(): View
    {
        $profile = $this->profile();
        $start = $this->year.'-01-01';
        $end = $this->year.'-12-31';
        $expenses = Expense::query()->where('business_profile_id', $profile->id)->whereBetween('expense_date', [$start, $end])->get();
        $mileage = MileageLog::query()->where('business_profile_id', $profile->id)->whereBetween('trip_date', [$start, $end])->get();

        return view('livewire.finance.tax-center', [
            'profile' => $profile,
            'expenseCount' => $expenses->count(),
            'missingReceipts' => $expenses->filter(fn (Expense $expense) => $expense->attachments()->count() === 0)->count(),
            'unclassified' => $expenses->whereNull('category_id')->count(),
            'totalExpenses' => $expenses->where('status', '!=', 'void')->sum(fn (Expense $expense) => (float) $expense->business_amount),
            'businessMileage' => $mileage->sum(fn (MileageLog $trip) => (float) $trip->distance),
        ])->layout('layouts.app');
    }
}
