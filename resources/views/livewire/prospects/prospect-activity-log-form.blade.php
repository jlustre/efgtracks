<div @class([
    'rounded-lg border border-[#C8A24A]/40 bg-[#FFF9EA]/50 p-4' => ! $embedded,
])>
    @unless ($embedded)
        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
            <div>
                <p class="text-xs font-bold uppercase tracking-wide text-[#8A6A1F]">{{ ($isEditing ?? false) ? 'Edit Activity' : 'New Activity' }}</p>
                <p class="text-sm font-semibold text-[#0B1F3A]">{{ $activityTypeLabel }}</p>
            </div>
            <button type="button" wire:click="cancel" class="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                Cancel
            </button>
        </div>
    @endunless

    <div class="mb-4 flex flex-wrap gap-2">
        @foreach ($quickActivityTypes as $type => $label)
            <button
                type="button"
                wire:key="activity-log-quick-{{ $type }}"
                wire:click="setQuickActivity('{{ $type }}')"
                @class([
                    'rounded-full border px-3 py-1 text-xs font-semibold transition',
                    'border-[#C8A24A] bg-[#FFF4CF] text-[#0B1F3A]' => ($state['activity_type'] ?? '') === $type,
                    'border-slate-200 bg-white text-slate-600 hover:border-[#C8A24A]' => ($state['activity_type'] ?? '') !== $type,
                ])
            >
                {{ $label }}
            </button>
        @endforeach
    </div>

    <form wire:submit="save" class="grid gap-3 md:grid-cols-2">
        @foreach ($resolvedFields as $field)
            @php
                $colSpan = (int) ($field['col_span'] ?? 1);
                $fieldKey = $field['key'];
            @endphp

            <label @class(['block', 'md:col-span-2' => $colSpan >= 2])>
                <span class="text-xs font-bold uppercase tracking-wide text-slate-500">
                    {{ $field['label'] }}
                    @if ($field['required'] ?? false)
                        <span class="text-red-600">*</span>
                    @endif
                </span>

                @switch($field['type'])
                    @case('select')
                        <select
                            wire:model{{ ($field['live'] ?? false) ? '.live' : '' }}="state.{{ $fieldKey }}"
                            class="mt-1 h-9 w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-[#C8A24A] focus:ring-[#C8A24A]"
                        >
                            @if (($field['options_key'] ?? null) === 'pipeline_stages')
                                <option value="">{{ $field['placeholder'] ?? 'Select option' }}</option>
                            @endif
                            @foreach ($field['options'] as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        @break

                    @case('textarea')
                        <textarea
                            wire:model="state.{{ $fieldKey }}"
                            rows="{{ $field['rows'] ?? 3 }}"
                            placeholder="{{ $field['placeholder'] ?? '' }}"
                            class="mt-1 w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-[#C8A24A] focus:ring-[#C8A24A]"
                        ></textarea>
                        @break

                    @case('datetime')
                        <input
                            wire:model="state.{{ $fieldKey }}"
                            type="datetime-local"
                            class="mt-1 h-9 w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-[#C8A24A] focus:ring-[#C8A24A]"
                        >
                        @break

                    @case('number')
                        <input
                            wire:model="state.{{ $fieldKey }}"
                            type="number"
                            min="{{ $field['min'] ?? 1 }}"
                            max="{{ $field['max'] ?? 600 }}"
                            placeholder="{{ $field['placeholder'] ?? '' }}"
                            class="mt-1 h-9 w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-[#C8A24A] focus:ring-[#C8A24A]"
                        >
                        @break

                    @default
                        <input
                            wire:model="state.{{ $fieldKey }}"
                            type="text"
                            placeholder="{{ $field['placeholder'] ?? '' }}"
                            @if (! empty($field['suggestions']))
                                list="activity-outcome-suggestions"
                            @endif
                            class="mt-1 h-9 w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-[#C8A24A] focus:ring-[#C8A24A]"
                        >
                        @if (! empty($field['suggestions']))
                            <datalist id="activity-outcome-suggestions">
                                @foreach ($field['suggestions'] as $suggestion)
                                    <option value="{{ $suggestion }}"></option>
                                @endforeach
                            </datalist>
                        @endif
                @endswitch

                @if (! empty($field['help']))
                    <p class="mt-1 text-[11px] text-slate-500">{{ $field['help'] }}</p>
                @endif

                @error('state.'.$fieldKey) <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </label>
        @endforeach

        <div class="flex flex-wrap justify-end gap-2 md:col-span-2">
            <button type="button" wire:click="cancel" class="rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                Cancel
            </button>
            <button type="submit" wire:loading.attr="disabled" wire:target="save" class="rounded-md bg-[#0B1F3A] px-3 py-2 text-xs font-semibold text-white hover:bg-[#12345B] disabled:opacity-60">
                <span wire:loading.remove wire:target="save">{{ ($isEditing ?? false) ? 'Update activity' : 'Save activity' }}</span>
                <span wire:loading wire:target="save">Saving...</span>
            </button>
        </div>
    </form>
</div>
