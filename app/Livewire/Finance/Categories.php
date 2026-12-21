<?php

namespace App\Livewire\Finance;

use App\Models\Finance\BusinessProfile;
use App\Models\Finance\ExpenseCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Component;

class Categories extends Component
{
    public bool $showForm = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $description = '';

    public string $taxCode = '';

    public string $businessUsePercent = '100';

    public bool $receiptRequired = false;

    public bool $isActive = true;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('finance.settings.manage'), 403);
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $categoryId): void
    {
        $profile = $this->profile();
        $category = ExpenseCategory::query()
            ->where(fn ($query) => $query->whereNull('business_profile_id')->orWhere('business_profile_id', $profile->id))
            ->findOrFail($categoryId);
        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->description = $category->description ?? '';
        $this->taxCode = $category->tax_code ?? '';
        $this->businessUsePercent = (string) $category->default_business_use_percent;
        $this->receiptRequired = $category->receipt_required;
        $this->isActive = $category->is_active;
        $this->showForm = true;
    }

    public function save(): void
    {
        $profile = $this->profile();
        $this->validate([
            'name' => ['required', 'string', 'max:150'],
            'businessUsePercent' => ['required', 'numeric', 'between:0,100'],
        ]);

        $attributes = [
            'business_profile_id' => $profile->id,
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'description' => $this->description ?: null,
            'tax_code' => $this->taxCode ?: null,
            'default_business_use_percent' => round((float) $this->businessUsePercent, 2),
            'receipt_required' => $this->receiptRequired,
            'is_active' => $this->isActive,
        ];

        if ($this->editingId) {
            $category = ExpenseCategory::query()
                ->where(fn ($query) => $query->whereNull('business_profile_id')->orWhere('business_profile_id', $profile->id))
                ->findOrFail($this->editingId);

            if ($category->business_profile_id === null) {
                $this->saveRecommendedOverride($profile, $category, $attributes);
            } elseif ((int) $category->business_profile_id === (int) $profile->id) {
                $category->update($attributes);
            } else {
                abort(403);
            }
        } else {
            $slugTaken = ExpenseCategory::query()
                ->where('business_profile_id', $profile->id)
                ->where('slug', $attributes['slug'])
                ->exists();

            if ($slugTaken) {
                $this->addError('name', 'A category with this name already exists.');

                return;
            }

            ExpenseCategory::query()->create($attributes);
        }
        $this->resetForm();
        $this->dispatch('notify', message: 'Expense category saved.');
    }

    private function saveRecommendedOverride(BusinessProfile $profile, ExpenseCategory $recommended, array $attributes): void
    {
        $override = ExpenseCategory::query()
            ->where('business_profile_id', $profile->id)
            ->where(function ($query) use ($recommended): void {
                $query->where('parent_id', $recommended->id)
                    ->orWhere('name', $recommended->name);
            })
            ->first();

        $attributes['parent_id'] = $recommended->id;
        $attributes['slug'] = Str::slug($this->name).'-'.$profile->id;

        if ($override) {
            $override->update($attributes);

            return;
        }

        ExpenseCategory::query()->create($attributes);
    }

    private function profile(): BusinessProfile
    {
        return BusinessProfile::query()->where('user_id', auth()->id())->firstOrFail();
    }

    private function resetForm(): void
    {
        $this->reset([
            'editingId', 'name', 'description', 'taxCode',
            'businessUsePercent', 'receiptRequired', 'isActive', 'showForm',
        ]);
        $this->businessUsePercent = '100';
        $this->receiptRequired = false;
        $this->isActive = true;
    }

    public function render(): View
    {
        return view('livewire.finance.categories', [
            'categories' => ExpenseCategory::visibleFor($this->profile()->id),
        ])->layout('layouts.app');
    }
}
