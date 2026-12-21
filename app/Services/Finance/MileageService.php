<?php

namespace App\Services\Finance;

use App\Models\Finance\MileageLog;

class MileageService
{
    public function calculate(float $distance, float $rate, float $parking = 0, float $tolls = 0): array
    {
        $mileageAmount = round($distance * $rate, 4);
        $fees = round($parking + $tolls, 4);

        return [
            'mileage_amount' => $mileageAmount,
            'parking_fees' => round($parking, 4),
            'toll_fees' => round($tolls, 4),
            'estimated_total' => round($mileageAmount + $fees, 4),
        ];
    }

    public function distanceFromOdometer(MileageLog|array $trip): float
    {
        $starting = is_array($trip) ? (float) ($trip['starting_odometer'] ?? 0) : (float) $trip->starting_odometer;
        $ending = is_array($trip) ? (float) ($trip['ending_odometer'] ?? 0) : (float) $trip->ending_odometer;

        return round(max(0, $ending - $starting), 2);
    }
}
