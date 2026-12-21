<?php

namespace App\Models\Finance;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReimbursementRequest extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'business_profile_id', 'created_by', 'reimbursement_type', 'request_number',
        'status', 'requested_amount', 'approved_amount', 'paid_amount', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'requested_amount' => 'decimal:4',
            'approved_amount' => 'decimal:4',
            'paid_amount' => 'decimal:4',
        ];
    }

    public function businessProfile(): BelongsTo
    {
        return $this->belongsTo(BusinessProfile::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ReimbursementItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(ReimbursementPayment::class);
    }
}
