<?php

namespace App\Models\Finance;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class RecurringExpense extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'business_profile_id', 'vendor_id', 'category_id', 'payment_account_id',
        'created_by', 'name', 'amount', 'currency', 'frequency', 'start_date',
        'next_payment_date', 'end_date', 'renewal_date', 'auto_create',
        'reminder_enabled', 'status',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:4',
            'start_date' => 'date',
            'next_payment_date' => 'date',
            'end_date' => 'date',
            'renewal_date' => 'date',
            'auto_create' => 'boolean',
            'reminder_enabled' => 'boolean',
        ];
    }

    public function businessProfile(): BelongsTo
    {
        return $this->belongsTo(BusinessProfile::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'category_id');
    }

    public function paymentAccount(): BelongsTo
    {
        return $this->belongsTo(FinancialAccount::class, 'payment_account_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(RecurringExpenseLog::class);
    }
}
