<div class="space-y-6">
    <x-page-header>
        <x-slot:actions>
            <button type="button" wire:click="openCreate" class="rounded-md bg-[#C8A24A] px-4 py-2 text-sm font-semibold text-[#0B1F3A]">Add income</button>
        </x-slot:actions>
    </x-page-header>
    @if ($showForm)
        <section class="rounded-lg border border-slate-200 bg-white p-5"><h2 class="font-semibold text-[#0B1F3A]">Record business income</h2><div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <label class="text-sm font-medium">Income date<input type="date" wire:model="incomeDate" class="mt-1 w-full rounded-md border-slate-300"></label>
            <label class="text-sm font-medium">Category<select wire:model="incomeCategory" class="mt-1 w-full rounded-md border-slate-300"><option value="first_year_commissions">First-year commissions</option><option value="renewal_commissions">Renewal commissions</option><option value="trail_commissions">Trail commissions</option><option value="override_commissions">Override commissions</option><option value="performance_bonuses">Performance bonuses</option><option value="agency_income">Agency income</option><option value="referral_income">Referral income</option><option value="consulting_income">Consulting income</option><option value="other">Other</option></select></label>
            <label class="text-sm font-medium">Status<select wire:model="status" class="mt-1 w-full rounded-md border-slate-300"><option value="earned">Earned</option><option value="pending">Pending</option><option value="received">Received</option><option value="projected">Projected</option><option value="chargeback">Chargeback</option></select></label>
            <label class="text-sm font-medium">Amount<input type="number" step="0.01" wire:model="amount" class="mt-1 w-full rounded-md border-slate-300"></label>
            <label class="text-sm font-medium md:col-span-2 xl:col-span-4">Description<input wire:model="description" class="mt-1 w-full rounded-md border-slate-300"></label>
        </div>@include('livewire.finance.partials.validation-errors')<div class="mt-5 flex justify-end gap-2"><button type="button" wire:click="$set('showForm', false)" class="rounded-md border px-4 py-2 text-sm">Cancel</button><button type="button" wire:click="save" class="rounded-md bg-[#0B1F3A] px-4 py-2 text-sm font-semibold text-white">Save income</button></div></section>
    @endif
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-lg border border-slate-200 bg-white p-5"><p class="text-xs uppercase text-slate-500">Gross business income</p><p class="mt-2 text-2xl font-semibold text-[#0B1F3A]">${{ number_format($grossIncome, 2) }}</p></article>
        <article class="rounded-lg border border-slate-200 bg-white p-5"><p class="text-xs uppercase text-slate-500">Business expenses</p><p class="mt-2 text-2xl font-semibold text-[#0B1F3A]">${{ number_format($totalExpenses, 2) }}</p></article>
        <article class="rounded-lg border border-slate-200 bg-white p-5"><p class="text-xs uppercase text-slate-500">Estimated net income</p><p class="mt-2 text-2xl font-semibold text-[#0B1F3A]">${{ number_format($netIncome, 2) }}</p></article>
        <article class="rounded-lg border border-slate-200 bg-white p-5"><p class="text-xs uppercase text-slate-500">Profit margin</p><p class="mt-2 text-2xl font-semibold text-[#0B1F3A]">{{ $profitMargin }}%</p></article>
    </div>
    <section class="overflow-hidden rounded-lg border border-slate-200 bg-white"><div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-200 text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-4 py-3 text-left">Date</th><th class="px-4 py-3 text-left">Description</th><th class="px-4 py-3 text-left">Category / status</th><th class="px-4 py-3 text-right">Amount</th></tr></thead><tbody class="divide-y divide-slate-100">@forelse ($income as $item)<tr><td class="px-4 py-3">{{ $item->income_date->format('M j, Y') }}</td><td class="px-4 py-3 font-semibold text-[#0B1F3A]">{{ $item->description }}</td><td class="px-4 py-3">{{ str($item->income_category)->replace('_', ' ')->title() }} · {{ str($item->status)->title() }}</td><td class="px-4 py-3 text-right font-semibold">${{ number_format((float) $item->amount, 2) }}</td></tr>@empty<tr><td colspan="4" class="px-4 py-10 text-center text-slate-500">No income records found.</td></tr>@endforelse</tbody></table></div></section>
</div>
