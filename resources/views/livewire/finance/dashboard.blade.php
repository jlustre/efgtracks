<div class="space-y-6">
    <section class="rounded-lg bg-[#0B1F3A] px-6 py-5 text-white">
        <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-[#C8A24A]">EFGTrack Business Finance</p>
                <h1 class="mt-2 text-2xl font-semibold">Business Expenses</h1>
                <p class="mt-1 text-sm text-slate-200">{{ $profile->business_name }}</p>
            </div>
            <a href="{{ route('finance.expenses.index') }}" class="rounded-md bg-[#C8A24A] px-4 py-2 text-sm font-semibold text-[#0B1F3A]">Add expense</a>
        </div>
    </section>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Monthly expenses', '$'.number_format((float) $monthlyExpenses, 2), 'This month'],
            ['Year-to-date expenses', '$'.number_format((float) $yearlyExpenses, 2), 'Current year'],
            ['Missing receipts', $missingReceipts, 'Require review'],
            ['Tax review', $pendingReview, 'Pending classification'],
        ] as [$label, $value, $caption])
            <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</p>
                <p class="mt-2 text-2xl font-semibold text-[#0B1F3A]">{{ $value }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ $caption }}</p>
            </article>
        @endforeach
    </div>

    <div class="grid gap-6 xl:grid-cols-[2fr_1fr]">
        <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-base font-semibold text-[#0B1F3A]">Spending by category</h2>
            <div class="mt-4 space-y-3">
                @forelse ($categoryTotals as $category => $amount)
                    @php $percent = $monthlyExpenses > 0 ? round(((float) $amount / (float) $monthlyExpenses) * 100) : 0; @endphp
                    <div>
                        <div class="flex justify-between text-sm"><span class="font-medium text-slate-700">{{ $category }}</span><span class="text-slate-600">${{ number_format((float) $amount, 2) }} · {{ $percent }}%</span></div>
                        <div class="mt-1 h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-[#C8A24A]" style="width: {{ $percent }}%"></div></div>
                    </div>
                @empty
                    <p class="py-8 text-center text-sm text-slate-500">No expenses recorded this month.</p>
                @endforelse
            </div>
        </section>

        <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-base font-semibold text-[#0B1F3A]">Monthly budget</h2>
            @php $usedPercent = $monthlyBudget > 0 ? min(100, round(((float) $monthlyExpenses / $monthlyBudget) * 100, 1)) : 0; @endphp
            <p class="mt-4 text-3xl font-semibold text-[#0B1F3A]">${{ number_format((float) $remainingBudget, 2) }}</p>
            <p class="text-sm text-slate-500">remaining</p>
            <div class="mt-4 h-3 rounded-full bg-slate-100"><div class="h-3 rounded-full bg-[#2F7D5B]" style="width: {{ $usedPercent }}%"></div></div>
            <p class="mt-2 text-xs text-slate-500">${{ number_format((float) $monthlyExpenses, 2) }} spent of ${{ number_format($monthlyBudget, 2) }} ({{ $usedPercent }}%)</p>
        </section>
    </div>

    <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4"><h2 class="text-base font-semibold text-[#0B1F3A]">Recent expenses</h2></div>
        <div class="divide-y divide-slate-100">
            @forelse ($recentExpenses as $expense)
                <div class="flex items-center justify-between gap-4 px-5 py-4">
                    <div>
                        <p class="font-medium text-[#0B1F3A]">{{ $expense->description }}</p>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $expense->category?->name ?? 'Unclassified' }} · {{ $expense->expense_date->format('M j, Y') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold text-[#0B1F3A]">${{ number_format((float) $expense->amount, 2) }}</p>
                        <p class="text-xs {{ $expense->attachments->isEmpty() ? 'text-amber-600' : 'text-emerald-600' }}">{{ $expense->attachments->isEmpty() ? 'Missing receipt' : 'Receipt attached' }}</p>
                    </div>
                </div>
            @empty
                <p class="px-5 py-10 text-center text-sm text-slate-500">No recent expenses.</p>
            @endforelse
        </div>
    </section>
</div>
