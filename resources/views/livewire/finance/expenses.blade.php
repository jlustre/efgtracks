<div class="space-y-6">
    <section class="flex items-center justify-between rounded-lg bg-[#0B1F3A] px-6 py-5 text-white">
        <div><p class="text-xs font-semibold uppercase text-[#C8A24A]">Business Finance</p><h1 class="mt-1 text-2xl font-semibold">All Expenses</h1></div>
        @can('finance.expenses.create')
            <button type="button" wire:click="openCreate" class="rounded-md bg-[#C8A24A] px-4 py-2 text-sm font-semibold text-[#0B1F3A]">Add expense</button>
        @endcan
    </section>

    @if ($showForm)
        <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between"><h2 class="text-lg font-semibold text-[#0B1F3A]">{{ $editingId ? 'Edit expense' : 'Add expense' }}</h2><button type="button" wire:click="$set('showForm', false)" class="text-sm text-slate-500">Close</button></div>
            <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                <label class="text-sm font-medium text-slate-700">Expense date<input type="date" wire:model="expenseDate" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium text-slate-700 md:col-span-2">Description<input type="text" wire:model="description" class="mt-1 w-full rounded-md border-slate-300" placeholder="What was purchased?"></label>
                <label class="text-sm font-medium text-slate-700">Vendor<select wire:model="vendorId" class="mt-1 w-full rounded-md border-slate-300"><option value="">Select vendor</option>@foreach ($vendors as $vendor)<option value="{{ $vendor->id }}">{{ $vendor->name }}</option>@endforeach</select></label>
                <label class="text-sm font-medium text-slate-700">Category<select wire:model="categoryId" class="mt-1 w-full rounded-md border-slate-300"><option value="">Unclassified</option>@foreach ($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></label>
                <label class="text-sm font-medium text-slate-700">Payment account<select wire:model="paymentAccountId" class="mt-1 w-full rounded-md border-slate-300"><option value="">None</option>@foreach ($accounts as $account)<option value="{{ $account->id }}">{{ $account->name }}</option>@endforeach</select></label>
                <label class="text-sm font-medium text-slate-700">Amount<input type="number" step="0.01" wire:model.live="amount" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium text-slate-700">Business use %<input type="number" step="1" wire:model.live="businessUsePercent" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium text-slate-700">Currency<select wire:model="currency" class="mt-1 w-full rounded-md border-slate-300"><option value="USD">USD</option><option value="CAD">CAD</option></select></label>
                <label class="text-sm font-medium text-slate-700 md:col-span-2">Business purpose<textarea wire:model="businessPurpose" rows="2" class="mt-1 w-full rounded-md border-slate-300"></textarea></label>
                <label class="text-sm font-medium text-slate-700">Receipt<input type="file" wire:model="receipt" accept=".jpg,.jpeg,.png,.webp,.pdf,.heic" class="mt-1 w-full text-sm"></label>
                <label class="flex items-center gap-2 text-sm text-slate-700"><input type="checkbox" wire:model="reimbursementEligible" class="rounded border-slate-300 text-[#C8A24A]">Reimbursement eligible</label>
            </div>
            @include('livewire.finance.partials.validation-errors')
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" wire:click="$set('showForm', false)" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Cancel</button>
                <button type="button" wire:click="save" class="rounded-md bg-[#0B1F3A] px-4 py-2 text-sm font-semibold text-white">Save expense</button>
            </div>
        </section>
    @endif

    <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 p-4"><input type="search" wire:model.live.debounce.300ms="search" placeholder="Search expenses..." class="w-full rounded-md border-slate-300 md:max-w-sm"></div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-4 py-3">Date</th><th class="px-4 py-3">Expense</th><th class="px-4 py-3">Category</th><th class="px-4 py-3 text-right">Amount</th><th class="px-4 py-3">Receipt</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Actions</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($expenses as $expense)
                        <tr>
                            <td class="whitespace-nowrap px-4 py-3 text-slate-600">{{ $expense->expense_date->format('M j, Y') }}</td>
                            <td class="px-4 py-3"><p class="font-semibold text-[#0B1F3A]">{{ $expense->description }}</p><p class="text-xs text-slate-500">{{ $expense->expense_number }}</p></td>
                            <td class="px-4 py-3 text-slate-600">{{ $expense->category?->name ?? 'Unclassified' }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-[#0B1F3A]">${{ number_format((float) $expense->amount, 2) }}</td>
                            <td class="px-4 py-3">{!! $expense->attachments->isNotEmpty() ? '<span class="text-emerald-600">Attached</span>' : '<span class="text-amber-600">Missing</span>' !!}</td>
                            <td class="px-4 py-3"><span class="rounded-full bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-700">{{ str($expense->status)->replace('_', ' ')->title() }}</span></td>
                            <td class="px-4 py-3 text-right">
                                @can('update', $expense)<button type="button" wire:click="edit({{ $expense->id }})" class="text-sm font-semibold text-[#0B1F3A] hover:underline">Edit</button>@endcan
                                @can('void', $expense)<button type="button" wire:click="void({{ $expense->id }})" wire:confirm="Void this expense?" class="ml-3 text-sm font-semibold text-red-600 hover:underline">Void</button>@endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-10 text-center text-slate-500">No expenses found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 p-4">{{ $expenses->links() }}</div>
    </section>
</div>
