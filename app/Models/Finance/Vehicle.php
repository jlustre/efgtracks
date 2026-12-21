<?php

namespace App\Models\Finance;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'business_profile_id', 'name', 'year', 'make', 'model',
        'ownership_type', 'beginning_odometer', 'ending_odometer',
        'default_mileage_unit', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'beginning_odometer' => 'decimal:2',
            'ending_odometer' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function businessProfile(): BelongsTo
    {
        return $this->belongsTo(BusinessProfile::class);
    }

    public function mileageLogs(): HasMany
    {
        return $this->hasMany(MileageLog::class);
    }
}
