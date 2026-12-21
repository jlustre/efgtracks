<div class="space-y-6">
    <section class="flex items-center justify-between rounded-lg bg-[#0B1F3A] px-6 py-5 text-white">
        <div><p class="text-xs font-semibold uppercase text-[#C8A24A]">Business Finance</p><h1 class="mt-1 text-2xl font-semibold">Mileage Tracker</h1></div>
        <div class="flex gap-2"><button type="button" wire:click="$set('showVehicleForm', true)" class="rounded-md border border-white/20 px-3 py-2 text-sm">Add vehicle</button><button type="button" wire:click="$set('showTripForm', true)" class="rounded-md bg-[#C8A24A] px-4 py-2 text-sm font-semibold text-[#0B1F3A]">Record trip</button></div>
    </section>

    @if ($showVehicleForm)
        <section class="rounded-lg border border-slate-200 bg-white p-5"><h2 class="font-semibold text-[#0B1F3A]">Add vehicle</h2><div class="mt-4 max-w-md"><label class="text-sm font-medium">Vehicle name<input wire:model="vehicleName" class="mt-1 w-full rounded-md border-slate-300" placeholder="Personal vehicle"></label></div><div class="mt-4 flex justify-end gap-2"><button type="button" wire:click="$set('showVehicleForm', false)" class="rounded-md border px-4 py-2 text-sm">Cancel</button><button type="button" wire:click="saveVehicle" class="rounded-md bg-[#0B1F3A] px-4 py-2 text-sm font-semibold text-white">Save vehicle</button></div></section>
    @endif

    @if ($showTripForm)
        <section class="rounded-lg border border-slate-200 bg-white p-5">
            <h2 class="font-semibold text-[#0B1F3A]">Record mileage trip</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                <label class="text-sm font-medium">Vehicle<select wire:model="vehicleId" class="mt-1 w-full rounded-md border-slate-300"><option value="">Select vehicle</option>@foreach ($vehicles as $vehicle)<option value="{{ $vehicle->id }}">{{ $vehicle->name }}</option>@endforeach</select></label>
                <label class="text-sm font-medium">Trip date<input type="date" wire:model="tripDate" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium">Trip classification<select wire:model="tripClassification" class="mt-1 w-full rounded-md border-slate-300"><option value="client_appointment">Client appointment</option><option value="prospect_meeting">Prospect meeting</option><option value="recruiting">Recruiting</option><option value="agency_meeting">Agency meeting</option><option value="training">Training</option><option value="conference">Conference</option><option value="business_errand">Business errand</option><option value="personal">Personal</option></select></label>
                <label class="text-sm font-medium">Starting location<input wire:model="startLocation" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium">Destination<input wire:model="destination" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium">Distance, direct<input type="number" step="0.01" wire:model="distance" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium">Starting odometer<input type="number" step="0.01" wire:model="startingOdometer" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium">Ending odometer<input type="number" step="0.01" wire:model="endingOdometer" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium">Illustrative mileage rate<input type="number" step="0.0001" wire:model="rate" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium">Parking fees<input type="number" step="0.01" wire:model="parkingFees" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium">Toll fees<input type="number" step="0.01" wire:model="tollFees" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" wire:model="roundTrip" class="rounded border-slate-300"> Round trip</label>
                <label class="text-sm font-medium md:col-span-2 xl:col-span-3">Business purpose<textarea wire:model="businessPurpose" rows="2" class="mt-1 w-full rounded-md border-slate-300"></textarea></label>
            </div>
            @include('livewire.finance.partials.validation-errors')
            <div class="mt-5 flex justify-end gap-2"><button type="button" wire:click="$set('showTripForm', false)" class="rounded-md border px-4 py-2 text-sm">Cancel</button><button type="button" wire:click="saveTrip" class="rounded-md bg-[#0B1F3A] px-4 py-2 text-sm font-semibold text-white">Save trip</button></div>
        </section>
    @endif

    <div class="grid gap-4 sm:grid-cols-3">
        <article class="rounded-lg border border-slate-200 bg-white p-5"><p class="text-xs uppercase text-slate-500">Recorded trips</p><p class="mt-2 text-2xl font-semibold text-[#0B1F3A]">{{ $trips->count() }}</p></article>
        <article class="rounded-lg border border-slate-200 bg-white p-5"><p class="text-xs uppercase text-slate-500">Business distance</p><p class="mt-2 text-2xl font-semibold text-[#0B1F3A]">{{ number_format((float) $businessDistance, 2) }}</p></article>
        <article class="rounded-lg border border-slate-200 bg-white p-5"><p class="text-xs uppercase text-slate-500">Estimated mileage amount</p><p class="mt-2 text-2xl font-semibold text-[#0B1F3A]">${{ number_format((float) $estimatedMileageAmount, 2) }}</p></article>
    </div>

    <section class="overflow-hidden rounded-lg border border-slate-200 bg-white"><div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-200 text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-4 py-3 text-left">Date</th><th class="px-4 py-3 text-left">Vehicle / purpose</th><th class="px-4 py-3 text-left">Classification</th><th class="px-4 py-3 text-right">Distance</th><th class="px-4 py-3 text-right">Mileage amount</th></tr></thead><tbody class="divide-y divide-slate-100">@forelse ($trips as $trip)<tr><td class="px-4 py-3">{{ $trip->trip_date->format('M j, Y') }}</td><td class="px-4 py-3"><p class="font-semibold text-[#0B1F3A]">{{ $trip->vehicle->name }}</p><p class="text-xs text-slate-500">{{ $trip->business_purpose ?: '—' }}</p></td><td class="px-4 py-3">{{ str($trip->trip_classification)->replace('_', ' ')->title() }}</td><td class="px-4 py-3 text-right">{{ number_format((float) $trip->distance, 2) }} {{ $trip->unit }}</td><td class="px-4 py-3 text-right font-semibold">${{ number_format((float) $trip->mileage_amount, 2) }}</td></tr>@empty<tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">No mileage trips recorded.</td></tr>@endforelse</tbody></table></div></section>
</div>
