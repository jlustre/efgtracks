<?php

namespace App\Models\Finance;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReceiptInbox extends Model
{
    protected $table = 'receipt_inbox';

    protected $fillable = [
        'business_profile_id', 'uploaded_by', 'expense_id', 'disk', 'path',
        'original_name', 'mime_type', 'size', 'processing_status', 'extracted_data',
    ];

    protected function casts(): array
    {
        return ['extracted_data' => 'array'];
    }

    public function businessProfile(): BelongsTo
    {
        return $this->belongsTo(BusinessProfile::class);
    }

    public function expense(): BelongsTo
    {
        return $this->belongsTo(Expense::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
