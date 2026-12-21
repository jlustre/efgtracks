<?php

namespace App\Models\Finance;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExpenseCategory extends Model
{
    protected $fillable = [
        'business_profile_id', 'parent_id', 'name', 'slug', 'description', 'icon', 'color',
        'default_business_use_percent', 'tax_code', 'accountant_review',
        'receipt_required', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'default_business_use_percent' => 'decimal:2',
            'receipt_required' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function businessProfile(): BelongsTo
    {
        return $this->belongsTo(BusinessProfile::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'category_id');
    }

    public static function visibleFor(int $profileId, bool $activeOnly = false): Collection
    {
        $owned = static::query()->where('business_profile_id', $profileId)->get();

        return static::query()
            ->where(fn ($query) => $query->whereNull('business_profile_id')->orWhere('business_profile_id', $profileId))
            ->when($activeOnly, fn ($query) => $query->where('is_active', true))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->reject(function (self $category) use ($owned): bool {
                if ($category->business_profile_id !== null) {
                    return false;
                }

                return $owned->contains(fn (self $override): bool => (int) $override->parent_id === (int) $category->id
                    || strcasecmp((string) $override->name, (string) $category->name) === 0);
            })
            ->values();
    }
}
