<?php

namespace App\Models\Finance;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinancialAccount extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'business_profile_id', 'name', 'financial_institution', 'account_type',
        'classification', 'last_four', 'currency', 'opening_balance',
        'opening_balance_date', 'credit_limit', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'opening_balance' => 'decimal:4',
            'credit_limit' => 'decimal:4',
            'opening_balance_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function businessProfile(): BelongsTo
    {
        return $this->belongsTo(BusinessProfile::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'payment_account_id');
    }
}
