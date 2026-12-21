<div class="space-y-6">
    <section class="flex items-center justify-between rounded-lg bg-[#0B1F3A] px-6 py-5 text-white">
        <div><p class="text-xs font-semibold uppercase text-[#C8A24A]">Business Finance</p><h1 class="mt-1 text-2xl font-semibold">Payment Accounts</h1></div>
        <button type="button" wire:click="openCreate" class="rounded-md bg-[#C8A24A] px-4 py-2 text-sm font-semibold text-[#0B1F3A]">Add account</button>
    </section>
    @if ($showForm)
        <section class="rounded-lg border border-slate-200 bg-white p-5">
            <h2 class="font-semibold text-[#0B1F3A]">{{ $editingId ? 'Edit account' : 'Add account' }}</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                <label class="text-sm font-medium">Account name<input wire:model="name" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium">Financial institution<input wire:model="financialInstitution" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium">Account type<select wire:model="accountType" class="mt-1 w-full rounded-md border-slate-300"><option value="checking">Checking</option><option value="savings">Savings</option><option value="credit_card">Credit card</option><option value="debit">Debit</option><option value="cash">Cash</option><option value="digital_wallet">Digital wallet</option><option value="line_of_credit">Line of credit</option><option value="other">Other</option></select></label>
                <label class="text-sm font-medium">Classification<select wire:model="classification" class="mt-1 w-full rounded-md border-slate-300"><option value="business">Business</option><option value="personal">Personal used for business</option></select></label>
                <label class="text-sm font-medium">Last four digits<input wire:model="lastFour" maxlength="4" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium">Opening balance<input type="number" step="0.01" wire:model="openingBalance" class="mt-1 w-full rounded-md border-slate-300"></label>
            </div>
            @include('livewire.finance.partials.validation-errors')
            <div class="mt-5 flex justify-end gap-2"><button type="button" wire:click="$set('showForm', false)" class="rounded-md border px-4 py-2 text-sm">Cancel</button><button type="button" wire:click="save" class="rounded-md bg-[#0B1F3A] px-4 py-2 text-sm font-semibold text-white">Save account</button></div>
        </section>
    @endif
    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($accounts as $account)
            <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex justify-between"><div><h2 class="font-semibold text-[#0B1F3A]">{{ $account->name }}</h2><p class="text-xs text-slate-500">{{ str($account->account_type)->replace('_', ' ')->title() }} · {{ str($account->classification)->title() }}</p></div><span class="text-xs {{ $account->is_active ? 'text-emerald-600' : 'text-slate-400' }}">{{ $account->is_active ? 'Active' : 'Inactive' }}</span></div>
                <p class="mt-4 text-xl font-semibold text-[#0B1F3A]">{{ $account->currency }} {{ number_format((float) $account->opening_balance, 2) }}</p>
                <div class="mt-4 flex gap-3"><button type="button" wire:click="edit({{ $account->id }})" class="text-sm font-semibold text-[#0B1F3A]">Edit</button>@if ($account->is_active)<button type="button" wire:click="deactivate({{ $account->id }})" class="text-sm text-red-600">Deactivate</button>@endif</div>
            </article>
        @empty
            <p class="col-span-full rounded-lg border border-slate-200 bg-white py-10 text-center text-sm text-slate-500">No payment accounts yet.</p>
        @endforelse
    </section>
</div>
