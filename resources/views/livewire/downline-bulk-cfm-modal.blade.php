<div>
    <div
        @class([
            'fixed inset-0 z-[60] flex items-center justify-center p-4',
            'hidden' => ! $show,
        ])
        role="dialog"
        aria-modal="true"
        aria-labelledby="bulk-cfm-modal-title"
        @if (! $show) aria-hidden="true" @endif
    >
        <div class="absolute inset-0 bg-[#0B1F3A]/60" wire:click="close"></div>

        <div class="relative z-10 flex max-h-[92vh] w-full max-w-lg flex-col overflow-hidden rounded-lg border border-[#C8A24A]/40 bg-white shadow-xl">
            <div class="border-b border-slate-200 bg-[#0B1F3A] px-6 py-4 text-white">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-[#C8A24A]">Bulk Action</p>
                        <h3 id="bulk-cfm-modal-title" class="mt-1 text-lg font-semibold">Assign CFM</h3>
                        <p class="mt-1 text-sm text-slate-300">Assign one certified field mentor to every selected member.</p>
                    </div>
                    <button type="button" wire:click="close" class="text-2xl leading-none text-slate-300 hover:text-white">&times;</button>
                </div>
            </div>

            <div class="min-h-0 flex-1 space-y-4 overflow-y-auto p-6">
                @if ($results !== [])
                    <div class="space-y-2">
                        @foreach ($results as $result)
                            <div class="flex items-center justify-between rounded-lg border px-3 py-2 text-sm {{ $result['success'] ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-red-200 bg-red-50 text-red-700' }}">
                                <span class="font-semibold">{{ $result['name'] }}</span>
                                <span>{{ $result['message'] }}</span>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" wire:click="close" class="w-full rounded-lg bg-[#0B1F3A] px-4 py-2 text-sm font-semibold text-white">Done</button>
                @else
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Selected members ({{ count($targets) }})</p>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @forelse ($targets as $target)
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-300 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-700">
                                    {{ $target['name'] }}
                                    <button type="button" wire:click="removeTarget({{ $target['id'] }})" class="text-slate-400 hover:text-red-600">&times;</button>
                                </span>
                            @empty
                                <p class="text-sm text-slate-500">No members selected, or none are visible to you.</p>
                            @endforelse
                        </div>
                        @error('targets') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <form wire:submit="assign" class="space-y-4">
                        <div>
                            <label for="bulk-cfm-select" class="text-sm font-semibold text-[#0B1F3A]">Certified Field Mentor</label>
                            <select id="bulk-cfm-select" wire:model="cfmId" class="mt-1 w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-[#C8A24A] focus:ring-[#C8A24A]">
                                <option value="">Select a CFM…</option>
                                @foreach ($cfms as $cfm)
                                    <option value="{{ $cfm['id'] }}">{{ $cfm['name'] }} ({{ $cfm['rank'] }}) — {{ $cfm['recommendationBand'] }}</option>
                                @endforeach
                            </select>
                            @error('cfmId') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="bulk-cfm-reason" class="text-sm font-semibold text-[#0B1F3A]">Reason (optional)</label>
                            <textarea id="bulk-cfm-reason" wire:model="reason" rows="2" class="mt-1 w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-[#C8A24A] focus:ring-[#C8A24A]"></textarea>
                        </div>

                        <button type="submit" class="w-full rounded-lg bg-[#0B1F3A] px-4 py-2 text-sm font-semibold text-white disabled:opacity-50" wire:loading.attr="disabled" wire:target="assign">
                            Assign CFM to {{ count($targets) }} member(s)
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
