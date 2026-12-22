<div class="mx-auto max-w-4xl space-y-6">
    <section class="rounded-lg border border-slate-200 bg-[#0B1F3A] px-6 py-6 text-white shadow-sm">
        <p data-page-header-group class="text-sm font-semibold uppercase tracking-wide text-[#C8A24A]">Business Finance</p>
        <h1 data-page-header-title class="mt-2 text-2xl font-semibold">{{ $settingsMode ? 'Settings' : 'Set up your business finances' }}</h1>
        <p class="mt-2 text-sm text-slate-200">A private workspace for expenses, receipts, mileage and tax preparation.</p>
    </section>

    <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @unless ($settingsMode)
            <div class="mb-6 flex items-center gap-2">
                @foreach ([1, 2, 3, 4] as $stepNumber)
                    <div class="h-2 flex-1 rounded-full {{ $step >= $stepNumber ? 'bg-[#C8A24A]' : 'bg-slate-200' }}"></div>
                @endforeach
            </div>
        @endunless

        @if ($settingsMode || $step === 1)
            <h2 class="text-lg font-semibold text-[#0B1F3A]">{{ $settingsMode ? 'Business profile' : '1. Business profile' }}</h2>
            <div class="mt-5 grid gap-4 md:grid-cols-2">
                <label class="block text-sm font-medium text-slate-700">Business or agency name
                    <input type="text" wire:model="business_name" class="mt-1 w-full rounded-md border-slate-300">
                </label>
                <label class="block text-sm font-medium text-slate-700">Business owner
                    <input type="text" wire:model="business_owner" class="mt-1 w-full rounded-md border-slate-300">
                </label>
                <label class="block text-sm font-medium text-slate-700">Business structure
                    <select wire:model="business_structure" class="mt-1 w-full rounded-md border-slate-300">
                        <option value="sole_proprietorship">Sole proprietorship</option>
                        <option value="independent_contractor">Independent contractor</option>
                        <option value="partnership">Partnership</option>
                        <option value="llc">Limited liability company</option>
                        <option value="corporation">Corporation</option>
                        <option value="other">Other</option>
                    </select>
                </label>
                <label class="block text-sm font-medium text-slate-700">Country
                    <select wire:model="country" class="mt-1 w-full rounded-md border-slate-300">
                        <option value="US">United States</option>
                        <option value="CA">Canada</option>
                    </select>
                </label>
                <label class="block text-sm font-medium text-slate-700">State or province
                    <input type="text" wire:model="state_province" class="mt-1 w-full rounded-md border-slate-300">
                </label>
                <label class="block text-sm font-medium text-slate-700">Default currency
                    <select wire:model="default_currency" class="mt-1 w-full rounded-md border-slate-300">
                        <option value="USD">USD</option><option value="CAD">CAD</option>
                    </select>
                </label>
                <label class="block text-sm font-medium text-slate-700 md:col-span-2">Business address
                    <textarea wire:model="business_address" rows="2" class="mt-1 w-full rounded-md border-slate-300"></textarea>
                </label>
                <label class="block text-sm font-medium text-slate-700">Accounting method
                    <select wire:model="accounting_method" class="mt-1 w-full rounded-md border-slate-300">
                        <option value="accrual">Accrual</option><option value="cash">Cash</option>
                    </select>
                </label>
                <label class="block text-sm font-medium text-slate-700">Fiscal year start
                    <input type="date" wire:model="fiscal_year_start" class="mt-1 w-full rounded-md border-slate-300">
                </label>
            </div>
        @endif

        @if ($settingsMode || $step === 2)
            <h2 class="{{ $settingsMode ? 'mt-8' : '' }} text-lg font-semibold text-[#0B1F3A]">{{ $settingsMode ? 'Expense categories' : '2. Expense categories' }}</h2>
            <p class="mt-2 text-sm text-slate-600">Recommended insurance-industry categories are available by default. Customize them from Expense Categories.</p>
        @endif

        @if ($settingsMode || $step === 3)
            <h2 class="{{ $settingsMode ? 'mt-8' : '' }} text-lg font-semibold text-[#0B1F3A]">{{ $settingsMode ? 'Payment accounts' : '3. Payment accounts' }}</h2>
            <p class="mt-2 text-sm text-slate-600">Payment accounts can be added from the finance accounts page.</p>
        @endif

        @if ($settingsMode || $step === 4)
            <h2 class="{{ $settingsMode ? 'mt-8' : '' }} text-lg font-semibold text-[#0B1F3A]">{{ $settingsMode ? 'Business preferences' : '4. Business preferences' }}</h2>
            <div class="mt-5 grid gap-4 md:grid-cols-2">
                <label class="block text-sm font-medium text-slate-700">Mileage unit
                    <select wire:model="mileage_unit" class="mt-1 w-full rounded-md border-slate-300">
                        <option value="miles">Miles</option><option value="kilometers">Kilometers</option>
                    </select>
                </label>
                <label class="flex items-center gap-2 rounded-md border border-slate-200 p-3 text-sm text-slate-700">
                    <input type="checkbox" wire:model="receipt_required" class="rounded border-slate-300 text-[#C8A24A]">
                    Require receipts for new expenses
                </label>
            </div>
        @endif

        @include('livewire.finance.partials.validation-errors')

        <div class="mt-6 flex justify-between">
            @if ($settingsMode)
                <a href="{{ route('finance.dashboard') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Back to overview</a>
                <button type="button" wire:click="saveSettings" class="rounded-md bg-[#0B1F3A] px-4 py-2 text-sm font-semibold text-white">Save settings</button>
            @else
                <button type="button" wire:click="previousStep" @disabled($step === 1) class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 disabled:opacity-40">Back</button>
                @if ($step < 4)
                    <button type="button" wire:click="nextStep" class="rounded-md bg-[#0B1F3A] px-4 py-2 text-sm font-semibold text-white">Continue</button>
                @else
                    <button type="button" wire:click="complete" class="rounded-md bg-[#C8A24A] px-4 py-2 text-sm font-semibold text-[#0B1F3A]">Complete setup</button>
                @endif
            @endif
        </div>
    </section>
</div>
