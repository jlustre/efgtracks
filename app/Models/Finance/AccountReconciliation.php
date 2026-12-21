<?php

namespace App\Models\Finance;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountReconciliation extends Model
{
    protected $fillable = [
        'business_profile_id', 'financial_account_id', 'created_by',
        'statement_start_date', 'statement_end_date', 'statement_beginning_balance',
        'statement_ending_balance', 'reconciliation_difference', 'locked_at',
    ];

    protected function casts(): array
    {
        return [
            'statement_start_date' => 'date',
            'statement_end_date' => 'date',
            'statement_beginning_balance' => 'decimal:4',
            'statement_ending_balance' => 'decimal:4',
            'reconciliation_difference' => 'decimal:4',
            'locked_at' => 'datetime',
        ];
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(FinancialAccount::class, 'financial_account_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
