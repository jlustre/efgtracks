<?php

namespace App\Models\Finance;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExpenseItem extends Model
{
    protected $fillable = [
        'expense_id', 'category_id', 'description', 'amount',
        'business_use_percent', 'business_amount',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:4',
            'business_use_percent' => 'decimal:2',
            'business_amount' => 'decimal:4',
        ];
    }

    public function expense(): BelongsTo
    {
        return $this->belongsTo(Expense::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'category_id');
    }
}
