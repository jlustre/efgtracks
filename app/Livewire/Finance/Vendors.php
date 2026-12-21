<?php

namespace App\Livewire\Finance;

use App\Models\Finance\BusinessProfile;
use App\Models\Finance\ExpenseCategory;
use App\Models\Finance\Vendor;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Vendors extends Component
{
    public bool $showForm = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $companyName = '';

    public string $email = '';

    public string $phone = '';

    public string $website = '';

    public ?int $defaultCategoryId = null;

    public string $notes = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('finance.expenses.create'), 403);
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $vendorId): void
    {
        $vendor = Vendor::query()->where('business_profile_id', $this->profile()->id)->findOrFail($vendorId);
        $this->editingId = $vendor->id;
        $this->name = $vendor->name;
        $this->companyName = $vendor->company_name ?? '';
        $this->email = $vendor->email ?? '';
        $this->phone = $vendor->phone ?? '';
        $this->website = $vendor->website ?? '';
        $this->defaultCategoryId = $vendor->default_category_id;
        $this->notes = $vendor->notes ?? '';
        $this->showForm = true;
    }

    public function save(): void
    {
        $profile = $this->profile();
        $this->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150'],
            'website' => ['nullable', 'url', 'max:255'],
            'defaultCategoryId' => ['nullable', 'integer'],
        ]);

        Vendor::query()->updateOrCreate(
            ['id' => $this->editingId, 'business_profile_id' => $profile->id],
            [
                'business_profile_id' => $profile->id,
                'name' => $this->name,
                'company_name' => $this->companyName ?: null,
                'email' => $this->email ?: null,
                'phone' => $this->phone ?: null,
                'website' => $this->website ?: null,
                'default_category_id' => $this->defaultCategoryId,
                'currency' => $profile->default_currency,
                'notes' => $this->notes ?: null,
                'is_active' => true,
            ],
        );
        $this->resetForm();
        $this->dispatch('notify', message: 'Vendor saved.');
    }

    private function profile(): BusinessProfile
    {
        return BusinessProfile::query()->where('user_id', auth()->id())->firstOrFail();
    }

    private function resetForm(): void
    {
        $this->reset([
            'editingId', 'name', 'companyName', 'email', 'phone',
            'website', 'defaultCategoryId', 'notes', 'showForm',
        ]);
    }

    public function render(): View
    {
        $profile = $this->profile();

        return view('livewire.finance.vendors', [
            'vendors' => Vendor::query()->where('business_profile_id', $profile->id)->orderBy('name')->get(),
            'categories' => ExpenseCategory::visibleFor($profile->id, activeOnly: true),
        ])->layout('layouts.app');
    }
}
