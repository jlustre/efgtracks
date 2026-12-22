<div class="space-y-6">
    <x-page-header>
        <x-slot:actions>
            <button type="button" wire:click="openCreate" class="rounded-md bg-[#C8A24A] px-4 py-2 text-sm font-semibold text-[#0B1F3A]">Add category</button>
        </x-slot:actions>
    </x-page-header>
    @if ($showForm)
        <section class="rounded-lg border border-slate-200 bg-white p-5"><h2 class="font-semibold text-[#0B1F3A]">{{ $editingId ? 'Edit category' : 'Add category' }}</h2><div class="mt-4 grid gap-4 md:grid-cols-2">
            <label class="text-sm font-medium">Name<input wire:model="name" class="mt-1 w-full rounded-md border-slate-300"></label>
            <label class="text-sm font-medium">Tax reporting code<input wire:model="taxCode" class="mt-1 w-full rounded-md border-slate-300"></label>
            <label class="text-sm font-medium">Default business-use %<input type="number" step="1" wire:model="businessUsePercent" class="mt-1 w-full rounded-md border-slate-300"></label>
            <label class="text-sm font-medium md:col-span-2">Description<textarea wire:model="description" rows="2" class="mt-1 w-full rounded-md border-slate-300"></textarea></label>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" wire:model="receiptRequired" class="rounded border-slate-300"> Receipt required</label>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" wire:model="isActive" class="rounded border-slate-300"> Active</label>
        </div>@include('livewire.finance.partials.validation-errors')<div class="mt-5 flex justify-end gap-2"><button type="button" wire:click="$set('showForm', false)" class="rounded-md border px-4 py-2 text-sm">Cancel</button><button type="button" wire:click="save" class="rounded-md bg-[#0B1F3A] px-4 py-2 text-sm font-semibold text-white">Save category</button></div></section>
    @endif
    <section class="grid gap-3 md:grid-cols-2 xl:grid-cols-3">@forelse ($categories as $category)<article class="rounded-lg border border-slate-200 bg-white p-4"><div class="flex justify-between gap-3"><div><h2 class="font-semibold text-[#0B1F3A]">{{ $category->name }}</h2><p class="mt-1 text-xs text-slate-500">{{ $category->business_profile_id ? 'Custom category' : 'Recommended category' }} · {{ $category->default_business_use_percent }}% business use</p></div><span class="text-xs {{ $category->is_active ? 'text-emerald-600' : 'text-slate-400' }}">{{ $category->is_active ? 'Active' : 'Inactive' }}</span></div><button type="button" wire:click="edit({{ $category->id }})" class="mt-3 text-sm font-semibold text-[#0B1F3A]">Configure</button></article>@empty<p class="col-span-full py-10 text-center text-slate-500">No categories found.</p>@endforelse</section>
</div>
