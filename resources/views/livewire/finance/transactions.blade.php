<div class="space-y-6">
    <section class="flex items-center justify-between rounded-lg bg-[#0B1F3A] px-6 py-5 text-white">
        <div><p class="text-xs font-semibold uppercase text-[#C8A24A]">Business Finance</p><h1 class="mt-1 text-2xl font-semibold">Transactions & Reconciliation</h1></div>
        <div class="flex gap-2">
            @can('finance.transactions.reconcile')
                <button type="button" wire:click="$set('showReconciliationForm', true)" class="rounded-md border border-white/20 px-3 py-2 text-sm">Reconcile account</button>
            @endcan
            <button type="button" wire:click="openCreate" class="rounded-md bg-[#C8A24A] px-4 py-2 text-sm font-semibold text-[#0B1F3A]">Add transaction</button>
        </div>
    </section>

    @if ($showForm)
        <section class="rounded-lg border border-slate-200 bg-white p-5">
            <h2 class="font-semibold text-[#0B1F3A]">Add financial transaction</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                <label class="text-sm font-medium">Transaction date<input type="date" wire:model="transactionDate" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium">Account<select wire:model="accountId" class="mt-1 w-full rounded-md border-slate-300"><option value="">Unassigned</option>@foreach ($accounts as $account)<option value="{{ $account->id }}">{{ $account->name }}</option>@endforeach</select></label>
                <label class="text-sm font-medium">Type<select wire:model="transactionType" class="mt-1 w-full rounded-md border-slate-300"><option value="debit">Debit / expense</option><option value="credit">Credit / deposit</option><option value="transfer">Transfer</option><option value="refund">Refund</option></select></label>
                <label class="text-sm font-medium md:col-span-2">Description<input wire:model="description" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium">Amount<input type="number" step="0.01" wire:model="amount" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium md:col-span-2 xl:col-span-3">Match existing expense<select wire:model="matchedExpenseId" class="mt-1 w-full rounded-md border-slate-300"><option value="">Leave unmatched</option>@foreach ($expenses as $expense)<option value="{{ $expense->id }}">{{ $expense->expense_number }} · {{ $expense->description }} · ${{ number_format((float) $expense->amount, 2) }}</option>@endforeach</select></label>
            </div>
            @include('livewire.finance.partials.validation-errors')
            <div class="mt-5 flex justify-end gap-2"><button type="button" wire:click="$set('showForm', false)" class="rounded-md border px-4 py-2 text-sm">Cancel</button><button type="button" wire:click="save" class="rounded-md bg-[#0B1F3A] px-4 py-2 text-sm font-semibold text-white">Save transaction</button></div>
        </section>
    @endif

    @if ($showReconciliationForm)
        <section class="rounded-lg border border-emerald-200 bg-emerald-50 p-5">
            <h2 class="font-semibold text-[#0B1F3A]">Create reconciliation record</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                <label class="text-sm font-medium">Account<select wire:model="accountId" class="mt-1 w-full rounded-md border-slate-300"><option value="">Select account</option>@foreach ($accounts as $account)<option value="{{ $account->id }}">{{ $account->name }}</option>@endforeach</select></label>
                <label class="text-sm font-medium">Statement start<input type="date" wire:model="statementStartDate" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium">Statement end<input type="date" wire:model="statementEndDate" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium">Beginning balance<input type="number" step="0.01" wire:model="beginningBalance" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium">Ending balance<input type="number" step="0.01" wire:model="endingBalance" class="mt-1 w-full rounded-md border-slate-300"></label>
            </div>
            <div class="mt-5 flex justify-end gap-2"><button type="button" wire:click="$set('showReconciliationForm', false)" class="rounded-md border px-4 py-2 text-sm">Cancel</button><button type="button" wire:click="reconcile" class="rounded-md bg-emerald-700 px-4 py-2 text-sm font-semibold text-white">Create record</button></div>
        </section>
    @endif

    <section class="grid gap-6 xl:grid-cols-[2fr_1fr]">
        <div class="overflow-hidden rounded-lg border border-slate-200 bg-white">
            <div class="border-b px-5 py-4"><h2 class="font-semibold text-[#0B1F3A]">Review queue</h2></div>
            <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-200 text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-4 py-3 text-left">Date</th><th class="px-4 py-3 text-left">Description</th><th class="px-4 py-3 text-left">Status</th><th class="px-4 py-3 text-right">Amount</th></tr></thead><tbody class="divide-y divide-slate-100">@forelse ($transactions as $transaction)<tr><td class="px-4 py-3">{{ $transaction->transaction_date->format('M j, Y') }}</td><td class="px-4 py-3"><p class="font-semibold text-[#0B1F3A]">{{ $transaction->description }}</p><p class="text-xs text-slate-500">{{ $transaction->account?->name ?: 'Unassigned account' }}</p></td><td class="px-4 py-3">{{ str($transaction->status)->replace('_', ' ')->title() }}</td><td class="px-4 py-3 text-right font-semibold">${{ number_format((float) $transaction->amount, 2) }}</td></tr>@empty<tr><td colspan="4" class="px-4 py-10 text-center text-slate-500">No transactions imported or recorded.</td></tr>@endforelse</tbody></table></div>
        </div>
        <aside class="rounded-lg border border-slate-200 bg-white p-5">
            <h2 class="font-semibold text-[#0B1F3A]">Reconciliation history</h2>
            <div class="mt-4 space-y-3">@forelse ($reconciliations as $reconciliation)<article class="rounded-md border border-slate-200 p-3"><p class="text-sm font-semibold text-[#0B1F3A]">{{ $reconciliation->account?->name }}</p><p class="mt-1 text-xs text-slate-500">{{ $reconciliation->statement_start_date->format('M j') }} – {{ $reconciliation->statement_end_date->format('M j, Y') }}</p><p class="mt-2 text-sm">Difference: ${{ number_format((float) $reconciliation->reconciliation_difference, 2) }}</p></article>@empty<p class="py-6 text-center text-sm text-slate-500">No reconciliation records.</p>@endforelse</div>
        </aside>
    </section>
</div>
