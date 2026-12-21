<?php

namespace App\Models\Finance;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecurringExpenseLog extends Model
{
    protected $fillable = ['recurring_expense_id', 'expense_id', 'scheduled_date', 'status'];

    protected function casts(): array
    {
        return ['scheduled_date' => 'date'];
    }

    public function recurringExpense(): BelongsTo
    {
        return $this->belongsTo(RecurringExpense::class);
    }

    public function expense(): BelongsTo
    {
        return $this->belongsTo(Expense::class);
    }
}
