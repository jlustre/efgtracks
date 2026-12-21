<?php

namespace App\Models\Finance;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'business_profile_id', 'category_id', 'vendor_id', 'payment_account_id',
        'created_by', 'updated_by', 'expense_date', 'expense_number', 'description',
        'business_purpose', 'payment_method', 'reference_number', 'invoice_number',
        'currency', 'subtotal', 'sales_tax', 'additional_charges', 'discount',
        'amount', 'business_use_percent', 'business_amount', 'personal_amount',
        'reimbursement_eligible', 'tax_review_status', 'status', 'notes',
        'reviewed_at', 'voided_at', 'voided_by', 'void_reason',
    ];

    protected function casts(): array
    {
        return [
            'expense_date' => 'date',
            'subtotal' => 'decimal:4',
            'sales_tax' => 'decimal:4',
            'additional_charges' => 'decimal:4',
            'discount' => 'decimal:4',
            'amount' => 'decimal:4',
            'business_use_percent' => 'decimal:2',
            'business_amount' => 'decimal:4',
            'personal_amount' => 'decimal:4',
            'reimbursement_eligible' => 'boolean',
            'reviewed_at' => 'datetime',
            'voided_at' => 'datetime',
        ];
    }

    public function businessProfile(): BelongsTo
    {
        return $this->belongsTo(BusinessProfile::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'category_id');
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function paymentAccount(): BelongsTo
    {
        return $this->belongsTo(FinancialAccount::class, 'payment_account_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ExpenseItem::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ExpenseAttachment::class);
    }
}
