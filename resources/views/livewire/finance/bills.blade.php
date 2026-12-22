<div class="space-y-6">
    <x-page-header>
        <x-slot:actions>
            <button type="button" wire:click="openCreate" class="rounded-md bg-[#C8A24A] px-4 py-2 text-sm font-semibold text-[#0B1F3A]">Add bill</button>
        </x-slot:actions>
    </x-page-header>
    @if ($showForm)
        <section class="rounded-lg border border-slate-200 bg-white p-5"><h2 class="font-semibold text-[#0B1F3A]">Add bill</h2><div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <label class="text-sm font-medium">Vendor<select wire:model="vendorId" class="mt-1 w-full rounded-md border-slate-300"><option value="">None</option>@foreach ($vendors as $vendor)<option value="{{ $vendor->id }}">{{ $vendor->name }}</option>@endforeach</select></label>
            <label class="text-sm font-medium">Invoice number<input wire:model="invoiceNumber" class="mt-1 w-full rounded-md border-slate-300"></label>
            <label class="text-sm font-medium">Amount<input type="number" step="0.01" wire:model="amount" class="mt-1 w-full rounded-md border-slate-300"></label>
            <label class="text-sm font-medium">Invoice date<input type="date" wire:model="invoiceDate" class="mt-1 w-full rounded-md border-slate-300"></label>
            <label class="text-sm font-medium">Due date<input type="date" wire:model="dueDate" class="mt-1 w-full rounded-md border-slate-300"></label>
            <label class="text-sm font-medium md:col-span-2 xl:col-span-3">Notes<textarea wire:model="notes" rows="2" class="mt-1 w-full rounded-md border-slate-300"></textarea></label>
        </div>@include('livewire.finance.partials.validation-errors')<div class="mt-5 flex justify-end gap-2"><button type="button" wire:click="$set('showForm', false)" class="rounded-md border px-4 py-2 text-sm">Cancel</button><button type="button" wire:click="save" class="rounded-md bg-[#0B1F3A] px-4 py-2 text-sm font-semibold text-white">Save bill</button></div></section>
    @endif
    @if ($showPaymentForm)
        <section class="rounded-lg border border-emerald-200 bg-emerald-50 p-5"><h2 class="font-semibold text-[#0B1F3A]">Record payment</h2><div class="mt-3 max-w-xs"><label class="text-sm font-medium">Payment amount<input type="number" step="0.01" wire:model="paymentAmount" class="mt-1 w-full rounded-md border-slate-300"></label></div><div class="mt-4 flex justify-end gap-2"><button type="button" wire:click="$set('showPaymentForm', false)" class="rounded-md border px-4 py-2 text-sm">Cancel</button><button type="button" wire:click="recordPayment" class="rounded-md bg-emerald-700 px-4 py-2 text-sm font-semibold text-white">Record payment</button></div></section>
    @endif
    <section class="overflow-hidden rounded-lg border border-slate-200 bg-white"><table class="min-w-full divide-y divide-slate-200 text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-4 py-3 text-left">Vendor / invoice</th><th class="px-4 py-3 text-left">Due date</th><th class="px-4 py-3 text-right">Remaining</th><th class="px-4 py-3 text-left">Status</th><th class="px-4 py-3 text-right">Action</th></tr></thead><tbody class="divide-y divide-slate-100">@forelse ($bills as $bill)<tr><td class="px-4 py-3"><p class="font-semibold text-[#0B1F3A]">{{ $bill->vendor?->name ?: 'No vendor' }}</p><p class="text-xs text-slate-500">{{ $bill->invoice_number ?: 'No invoice number' }}</p></td><td class="px-4 py-3">{{ $bill->due_date->format('M j, Y') }}</td><td class="px-4 py-3 text-right font-semibold">${{ number_format($bill->remainingBalance(), 2) }}</td><td class="px-4 py-3">{{ str($bill->status)->replace('_', ' ')->title() }}</td><td class="px-4 py-3 text-right">@if ($bill->status !== 'paid')<button type="button" wire:click="openPayment({{ $bill->id }})" class="font-semibold text-emerald-700">Record payment</button>@endif</td></tr>@empty<tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">No bills found.</td></tr>@endforelse</tbody></table></section>
</div>
