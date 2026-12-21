<div class="space-y-6">
    <section class="flex items-center justify-between rounded-lg bg-[#0B1F3A] px-6 py-5 text-white">
        <div><p class="text-xs font-semibold uppercase text-[#C8A24A]">Business Finance</p><h1 class="mt-1 text-2xl font-semibold">Budgets</h1></div>
        <button type="button" wire:click="openCreate" class="rounded-md bg-[#C8A24A] px-4 py-2 text-sm font-semibold text-[#0B1F3A]">Add budget</button>
    </section>

    @if ($showForm)
        <section class="rounded-lg border border-slate-200 bg-white p-5">
            <h2 class="font-semibold text-[#0B1F3A]">{{ $editingId ? 'Edit budget' : 'Create budget' }}</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <label class="text-sm font-medium md:col-span-2">Budget name<input wire:model="name" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium">Budget amount<input type="number" step="0.01" wire:model="amount" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium">Type<select wire:model="budgetType" class="mt-1 w-full rounded-md border-slate-300"><option value="monthly">Monthly</option><option value="quarterly">Quarterly</option><option value="annual">Annual</option><option value="custom">Custom period</option></select></label>
                <label class="text-sm font-medium">Period start<input type="date" wire:model="periodStart" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium">Period end<input type="date" wire:model="periodEnd" class="mt-1 w-full rounded-md border-slate-300"></label>
            </div>
            @include('livewire.finance.partials.validation-errors')
            <div class="mt-5 flex justify-end gap-2"><button type="button" wire:click="$set('showForm', false)" class="rounded-md border px-4 py-2 text-sm">Cancel</button><button type="button" wire:click="save" class="rounded-md bg-[#0B1F3A] px-4 py-2 text-sm font-semibold text-white">Save budget</button></div>
        </section>
    @endif

    <section class="grid gap-4 md:grid-cols-2">
        @forelse ($budgetRows as $row)
            @php $budget = $row['budget']; @endphp
            <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between">
                    <div><h2 class="font-semibold text-[#0B1F3A]">{{ $budget->name }}</h2><p class="text-xs text-slate-500">{{ str($budget->budget_type)->title() }} · {{ $budget->period_start->format('M j, Y') }}{{ $budget->period_end ? ' – '.$budget->period_end->format('M j, Y') : '' }}</p></div>
                    <button type="button" wire:click="edit({{ $budget->id }})" class="text-sm font-semibold text-[#0B1F3A]">Edit</button>
                </div>
                <div class="mt-5 flex items-end justify-between"><div><p class="text-2xl font-semibold text-[#0B1F3A]">${{ number_format($row['remaining'], 2) }}</p><p class="text-xs text-slate-500">remaining</p></div><p class="text-sm text-slate-600">{{ $row['percent'] }}% used</p></div>
                <div class="mt-3 h-3 rounded-full bg-slate-100"><div class="h-3 rounded-full {{ $row['percent'] >= 100 ? 'bg-red-500' : 'bg-[#2F7D5B]' }}" style="width: {{ $row['percent'] }}%"></div></div>
                <p class="mt-2 text-xs text-slate-500">${{ number_format($row['spent'], 2) }} spent of ${{ number_format((float) $budget->amount, 2) }}</p>
            </article>
        @empty
            <p class="col-span-full rounded-lg border border-slate-200 bg-white py-10 text-center text-sm text-slate-500">No budgets created.</p>
        @endforelse
    </section>
</div>
