<div>
    <div
        @class([
            'fixed inset-0 z-[60] flex items-center justify-center p-4',
            'hidden' => ! $show,
        ])
        role="dialog"
        aria-modal="true"
        aria-labelledby="bulk-training-modal-title"
        @if (! $show) aria-hidden="true" @endif
    >
        <div class="absolute inset-0 bg-[#0B1F3A]/60" wire:click="close"></div>

        <div class="relative z-10 flex max-h-[92vh] w-full max-w-lg flex-col overflow-hidden rounded-lg border border-[#C8A24A]/40 bg-white shadow-xl">
            <div class="border-b border-slate-200 bg-[#0B1F3A] px-6 py-4 text-white">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-[#C8A24A]">Bulk Action</p>
                        <h3 id="bulk-training-modal-title" class="mt-1 text-lg font-semibold">Invite To Training</h3>
                        <p class="mt-1 text-sm text-slate-300">Assign a course or enroll in a learning path for every selected member.</p>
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

                    <form wire:submit="invite" class="space-y-4">
                        <div class="flex gap-2 rounded-lg border border-slate-300 p-1 text-sm font-semibold">
                            <button type="button" wire:click="$set('trainingType', 'module')" @class(['flex-1 rounded-md px-3 py-1.5', 'bg-[#0B1F3A] text-white' => $trainingType === 'module', 'text-slate-600' => $trainingType !== 'module'])>Module</button>
                            <button type="button" wire:click="$set('trainingType', 'path')" @class(['flex-1 rounded-md px-3 py-1.5', 'bg-[#0B1F3A] text-white' => $trainingType === 'path', 'text-slate-600' => $trainingType !== 'path'])>Path</button>
                        </div>

                        @if ($trainingType === 'module')
                            <div>
                                <label for="bulk-training-module" class="text-sm font-semibold text-[#0B1F3A]">Training Module</label>
                                <select id="bulk-training-module" wire:model="trainingId" class="mt-1 w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-[#C8A24A] focus:ring-[#C8A24A]">
                                    <option value="">Select a module…</option>
                                    @foreach ($modules as $module)
                                        <option value="{{ $module->id }}">{{ $module->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="bulk-training-due" class="text-sm font-semibold text-[#0B1F3A]">Due date (optional)</label>
                                <input id="bulk-training-due" type="date" wire:model="dueDate" class="mt-1 w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-[#C8A24A] focus:ring-[#C8A24A]">
                            </div>
                        @else
                            <div>
                                <label for="bulk-training-path" class="text-sm font-semibold text-[#0B1F3A]">Learning Path</label>
                                <select id="bulk-training-path" wire:model="trainingId" class="mt-1 w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-[#C8A24A] focus:ring-[#C8A24A]">
                                    <option value="">Select a path…</option>
                                    @foreach ($paths as $path)
                                        <option value="{{ $path->id }}">{{ $path->name }} ({{ $path->modules_count }} courses)</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        @error('trainingId') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror

                        <button type="submit" class="w-full rounded-lg bg-[#0B1F3A] px-4 py-2 text-sm font-semibold text-white disabled:opacity-50" wire:loading.attr="disabled" wire:target="invite">
                            Invite {{ count($targets) }} member(s)
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
