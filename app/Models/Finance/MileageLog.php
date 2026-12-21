<?php

namespace App\Models\Finance;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MileageLog extends Model
{
    protected $fillable = [
        'business_profile_id', 'vehicle_id', 'created_by', 'trip_date',
        'start_location', 'destination', 'round_trip', 'starting_odometer',
        'ending_odometer', 'distance', 'unit', 'trip_classification',
        'business_purpose', 'parking_fees', 'toll_fees', 'rate',
        'mileage_amount', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'trip_date' => 'date',
            'round_trip' => 'boolean',
            'starting_odometer' => 'decimal:2',
            'ending_odometer' => 'decimal:2',
            'distance' => 'decimal:2',
            'parking_fees' => 'decimal:4',
            'toll_fees' => 'decimal:4',
            'rate' => 'decimal:4',
            'mileage_amount' => 'decimal:4',
        ];
    }

    public function businessProfile(): BelongsTo
    {
        return $this->belongsTo(BusinessProfile::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
