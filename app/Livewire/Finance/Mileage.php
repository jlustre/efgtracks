<?php

namespace App\Livewire\Finance;

use App\Models\Finance\BusinessProfile;
use App\Models\Finance\MileageLog;
use App\Models\Finance\Vehicle;
use App\Services\Finance\MileageService;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Mileage extends Component
{
    public bool $showVehicleForm = false;

    public bool $showTripForm = false;

    public string $vehicleName = '';

    public ?int $vehicleId = null;

    public string $tripDate = '';

    public string $startLocation = '';

    public string $destination = '';

    public bool $roundTrip = false;

    public string $startingOdometer = '';

    public string $endingOdometer = '';

    public string $distance = '';

    public string $tripClassification = 'client_appointment';

    public string $businessPurpose = '';

    public string $rate = '0.6500';

    public string $parkingFees = '0.00';

    public string $tollFees = '0.00';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('finance.expenses.create'), 403);
        $this->tripDate = now()->toDateString();
    }

    public function saveVehicle(): void
    {
        $this->validate([
            'vehicleName' => ['required', 'string', 'max:150'],
        ]);
        $profile = $this->profile();
        Vehicle::query()->create([
            'business_profile_id' => $profile->id,
            'name' => $this->vehicleName,
            'default_mileage_unit' => $profile->mileage_unit,
        ]);
        $this->reset('vehicleName', 'showVehicleForm');
        $this->dispatch('notify', message: 'Vehicle added.');
    }

    public function saveTrip(MileageService $service): void
    {
        $this->validate([
            'vehicleId' => ['required', 'integer'],
            'tripDate' => ['required', 'date'],
            'tripClassification' => ['required', 'string', 'max:50'],
            'distance' => ['nullable', 'numeric', 'min:0'],
            'startingOdometer' => ['nullable', 'numeric', 'min:0'],
            'endingOdometer' => ['nullable', 'numeric', 'min:0'],
            'rate' => ['required', 'numeric', 'min:0'],
        ]);

        $profile = $this->profile();
        $vehicle = Vehicle::query()->where('business_profile_id', $profile->id)->findOrFail($this->vehicleId);
        $trip = [
            'starting_odometer' => $this->startingOdometer,
            'ending_odometer' => $this->endingOdometer,
        ];
        $distance = $this->distance !== ''
            ? (float) $this->distance
            : $service->distanceFromOdometer($trip);

        if ($this->roundTrip) {
            $distance *= 2;
        }

        $calculation = $service->calculate(
            $distance,
            (float) $this->rate,
            (float) $this->parkingFees,
            (float) $this->tollFees,
        );

        MileageLog::query()->create([
            'business_profile_id' => $profile->id,
            'vehicle_id' => $vehicle->id,
            'created_by' => auth()->id(),
            'trip_date' => $this->tripDate,
            'start_location' => $this->startLocation ?: null,
            'destination' => $this->destination ?: null,
            'round_trip' => $this->roundTrip,
            'starting_odometer' => $this->startingOdometer ?: null,
            'ending_odometer' => $this->endingOdometer ?: null,
            'distance' => $distance,
            'unit' => $profile->mileage_unit,
            'trip_classification' => $this->tripClassification,
            'business_purpose' => $this->businessPurpose ?: null,
            'parking_fees' => $calculation['parking_fees'],
            'toll_fees' => $calculation['toll_fees'],
            'rate' => (float) $this->rate,
            'mileage_amount' => $calculation['mileage_amount'],
        ]);

        $this->reset([
            'vehicleId', 'startLocation', 'destination', 'startingOdometer',
            'endingOdometer', 'distance', 'businessPurpose', 'parkingFees',
            'tollFees', 'showTripForm', 'roundTrip',
        ]);
        $this->tripDate = now()->toDateString();
        $this->parkingFees = '0.00';
        $this->tollFees = '0.00';
        $this->dispatch('notify', message: 'Mileage trip recorded.');
    }

    private function profile(): BusinessProfile
    {
        return BusinessProfile::query()->where('user_id', auth()->id())->firstOrFail();
    }

    public function render(): View
    {
        $profile = $this->profile();
        $trips = MileageLog::query()
            ->where('business_profile_id', $profile->id)
            ->with('vehicle')
            ->latest('trip_date')
            ->limit(100)
            ->get();

        return view('livewire.finance.mileage', [
            'vehicles' => Vehicle::query()->where('business_profile_id', $profile->id)->where('is_active', true)->get(),
            'trips' => $trips,
            'businessDistance' => $trips->sum(fn (MileageLog $trip) => (float) $trip->distance),
            'estimatedMileageAmount' => $trips->sum(fn (MileageLog $trip) => (float) $trip->mileage_amount),
        ])->layout('layouts.app');
    }
}
