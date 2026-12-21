<div class="space-y-6">
    <section class="flex items-center justify-between rounded-lg bg-[#0B1F3A] px-6 py-5 text-white"><div><p class="text-xs font-semibold uppercase text-[#C8A24A]">Business Finance</p><h1 class="mt-1 text-2xl font-semibold">Vendors</h1></div><button type="button" wire:click="openCreate" class="rounded-md bg-[#C8A24A] px-4 py-2 text-sm font-semibold text-[#0B1F3A]">Add vendor</button></section>
    @if ($showForm)
        <section class="rounded-lg border border-slate-200 bg-white p-5"><h2 class="font-semibold text-[#0B1F3A]">{{ $editingId ? 'Edit vendor' : 'Add vendor' }}</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <label class="text-sm font-medium">Vendor name<input wire:model="name" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium">Company name<input wire:model="companyName" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium">Email<input type="email" wire:model="email" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium">Phone<input wire:model="phone" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium">Website<input wire:model="website" placeholder="https://" class="mt-1 w-full rounded-md border-slate-300"></label>
                <label class="text-sm font-medium">Default category<select wire:model="defaultCategoryId" class="mt-1 w-full rounded-md border-slate-300"><option value="">None</option>@foreach ($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></label>
                <label class="text-sm font-medium md:col-span-2">Notes<textarea wire:model="notes" rows="2" class="mt-1 w-full rounded-md border-slate-300"></textarea></label>
            </div>
            @include('livewire.finance.partials.validation-errors')
            <div class="mt-5 flex justify-end gap-2"><button type="button" wire:click="$set('showForm', false)" class="rounded-md border px-4 py-2 text-sm">Cancel</button><button type="button" wire:click="save" class="rounded-md bg-[#0B1F3A] px-4 py-2 text-sm font-semibold text-white">Save vendor</button></div>
        </section>
    @endif
    <section class="overflow-hidden rounded-lg border border-slate-200 bg-white">
        <table class="min-w-full divide-y divide-slate-200 text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-4 py-3 text-left">Vendor</th><th class="px-4 py-3 text-left">Contact</th><th class="px-4 py-3 text-left">Category</th><th class="px-4 py-3 text-right">Action</th></tr></thead><tbody class="divide-y divide-slate-100">
            @forelse ($vendors as $vendor)<tr><td class="px-4 py-3"><p class="font-semibold text-[#0B1F3A]">{{ $vendor->name }}</p><p class="text-xs text-slate-500">{{ $vendor->company_name }}</p></td><td class="px-4 py-3 text-slate-600">{{ $vendor->email ?: $vendor->phone ?: '—' }}</td><td class="px-4 py-3 text-slate-600">{{ $vendor->defaultCategory?->name ?: '—' }}</td><td class="px-4 py-3 text-right"><button type="button" wire:click="edit({{ $vendor->id }})" class="font-semibold text-[#0B1F3A]">Edit</button></td></tr>
            @empty<tr><td colspan="4" class="px-4 py-10 text-center text-slate-500">No vendors found.</td></tr>@endforelse
        </tbody></table>
    </section>
</div>
