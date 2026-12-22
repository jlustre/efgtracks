<div class="space-y-6">
    <x-page-header>
        <x-slot:actions>
            <button type="button" wire:click="openCreate" class="rounded-md bg-[#C8A24A] px-4 py-2 text-sm font-semibold text-[#0B1F3A]">Create request</button>
        </x-slot:actions>
    </x-page-header>
    @if ($showForm)
        <section class="rounded-lg border border-slate-200 bg-white p-5"><h2 class="font-semibold text-[#0B1F3A]">Create reimbursement request</h2><label class="mt-4 block max-w-sm text-sm font-medium">Reimbursement type<select wire:model="reimbursementType" class="mt-1 w-full rounded-md border-slate-300"><option value="agency">Agency</option><option value="company">Company</option><option value="client">Client-related</option><option value="travel">Travel</option><option value="employee">Employee</option><option value="contractor">Contractor</option></select></label>
            @include('livewire.finance.partials.validation-errors')
            <div class="mt-4 max-h-64 overflow-y-auto rounded-md border border-slate-200">@forelse ($eligibleExpenses as $expense)<label class="flex items-center justify-between border-b px-4 py-3 text-sm"><span><input type="checkbox" value="{{ $expense->id }}" wire:model="expenseIds" class="mr-2 rounded border-slate-300">{{ $expense->description }}</span><span class="font-semibold">${{ number_format((float) $expense->business_amount, 2) }}</span></label>@empty<p class="py-8 text-center text-sm text-slate-500">No reimbursement-eligible expenses.</p>@endforelse</div>
            <div class="mt-5 flex justify-end gap-2"><button type="button" wire:click="$set('showForm', false)" class="rounded-md border px-4 py-2 text-sm">Cancel</button><button type="button" wire:click="save" class="rounded-md bg-[#0B1F3A] px-4 py-2 text-sm font-semibold text-white">Submit request</button></div>
        </section>
    @endif
    <section class="grid gap-4 md:grid-cols-2">@forelse ($requests as $request)<article class="rounded-lg border border-slate-200 bg-white p-5"><div class="flex justify-between"><div><h2 class="font-semibold text-[#0B1F3A]">{{ $request->request_number }}</h2><p class="text-xs text-slate-500">{{ str($request->reimbursement_type)->title() }} · {{ $request->items->count() }} expense(s)</p></div><span class="rounded-full bg-slate-100 px-2 py-1 text-xs font-semibold">{{ str($request->status)->replace('_', ' ')->title() }}</span></div><p class="mt-4 text-xl font-semibold text-[#0B1F3A]">${{ number_format((float) $request->requested_amount, 2) }}</p></article>@empty<p class="col-span-full rounded-lg border border-slate-200 bg-white py-10 text-center text-sm text-slate-500">No reimbursement requests.</p>@endforelse</section>
</div>
