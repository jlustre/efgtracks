<?php

namespace App\Models\Finance;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReimbursementPayment extends Model
{
    protected $fillable = ['reimbursement_request_id', 'amount', 'payment_date', 'reference_number'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:4', 'payment_date' => 'date'];
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(ReimbursementRequest::class, 'reimbursement_request_id');
    }
}
