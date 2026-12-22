<div class="space-y-6">
    <x-page-header>
        <x-slot:actions>
            <button type="button" wire:click="openCreate" class="rounded-md bg-[#C8A24A] px-4 py-2 text-sm font-semibold text-[#0B1F3A]">Add recurring expense</button>
        </x-slot:actions>
    </x-page-header>
    @if ($showForm)
        <section class="rounded-lg border border-slate-200 bg-white p-5"><h2 class="font-semibold text-[#0B1F3A]">Recurring expense</h2><div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <label class="text-sm font-medium">Name<input wire:model="name" class="mt-1 w-full rounded-md border-slate-300"></label>
            <label class="text-sm font-medium">Vendor<select wire:model="vendorId" class="mt-1 w-full rounded-md border-slate-300"><option value="">None</option>@foreach ($vendors as $vendor)<option value="{{ $vendor->id }}">{{ $vendor->name }}</option>@endforeach</select></label>
            <label class="text-sm font-medium">Amount<input type="number" step="0.01" wire:model="amount" class="mt-1 w-full rounded-md border-slate-300"></label>
            <label class="text-sm font-medium">Frequency<select wire:model="frequency" class="mt-1 w-full rounded-md border-slate-300"><option value="weekly">Weekly</option><option value="biweekly">Biweekly</option><option value="monthly">Monthly</option><option value="quarterly">Quarterly</option><option value="semiannually">Semiannually</option><option value="annually">Annually</option><option value="custom">Custom</option></select></label>
            <label class="text-sm font-medium">Start date<input type="date" wire:model="startDate" class="mt-1 w-full rounded-md border-slate-300"></label>
            <label class="text-sm font-medium">Next payment<input type="date" wire:model="nextPaymentDate" class="mt-1 w-full rounded-md border-slate-300"></label>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" wire:model="autoCreate" class="rounded border-slate-300"> Automatically create drafts</label>
        </div>@include('livewire.finance.partials.validation-errors')<div class="mt-5 flex justify-end gap-2"><button type="button" wire:click="$set('showForm', false)" class="rounded-md border px-4 py-2 text-sm">Cancel</button><button type="button" wire:click="save" class="rounded-md bg-[#0B1F3A] px-4 py-2 text-sm font-semibold text-white">Save recurring expense</button></div></section>
    @endif
    <section class="overflow-hidden rounded-lg border border-slate-200 bg-white"><table class="min-w-full divide-y divide-slate-200 text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-4 py-3 text-left">Expense</th><th class="px-4 py-3 text-left">Frequency</th><th class="px-4 py-3 text-left">Next payment</th><th class="px-4 py-3 text-right">Amount</th></tr></thead><tbody class="divide-y divide-slate-100">@forelse ($recurring as $item)<tr><td class="px-4 py-3"><p class="font-semibold text-[#0B1F3A]">{{ $item->name }}</p><p class="text-xs text-slate-500">{{ $item->vendor?->name ?: 'No vendor' }}</p></td><td class="px-4 py-3">{{ str($item->frequency)->title() }}</td><td class="px-4 py-3">{{ $item->next_payment_date->format('M j, Y') }}</td><td class="px-4 py-3 text-right font-semibold">${{ number_format((float) $item->amount, 2) }}</td></tr>@empty<tr><td colspan="4" class="px-4 py-10 text-center text-slate-500">No recurring expenses found.</td></tr>@endforelse</tbody></table></section>
</div>
