<?php

namespace App\Models\Finance;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancialSetting extends Model
{
    protected $fillable = [
        'business_profile_id', 'receipt_required', 'expense_approval_required',
        'notification_preferences', 'currency_format',
    ];

    protected function casts(): array
    {
        return [
            'receipt_required' => 'boolean',
            'expense_approval_required' => 'boolean',
            'notification_preferences' => 'array',
        ];
    }

    public function businessProfile(): BelongsTo
    {
        return $this->belongsTo(BusinessProfile::class);
    }
}
