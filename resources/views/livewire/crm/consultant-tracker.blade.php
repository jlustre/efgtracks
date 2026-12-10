@php
    $indicatorClasses = [
        'gray' => 'bg-slate-100 text-slate-600',
        'blue' => 'bg-sky-100 text-sky-800',
        'yellow' => 'bg-amber-100 text-amber-800',
        'orange' => 'bg-orange-100 text-orange-800',
        'green' => 'bg-emerald-100 text-emerald-800',
        'red' => 'bg-red-100 text-red-800',
    ];

    $indicatorDotClasses = [
        'gray' => 'bg-slate-400',
        'blue' => 'bg-sky-500',
        'yellow' => 'bg-amber-500',
        'orange' => 'bg-orange-500',
        'green' => 'bg-emerald-500',
        'red' => 'bg-red-500',
    ];

    $initials = fn (string $name) => strtoupper(collect(explode(' ', trim($name)))->map(fn ($part) => $part[0] ?? '')->take(2)->implode(''));
@endphp

<div class="space-y-6">
<<<<<<< HEAD
    <section class="relative overflow-hidden rounded-2xl bg-[#0B1F3A] px-6 py-8 text-white shadow-lg sm:px-10">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-[#C8A24A]/20 blur-3xl"></div>
            <div class="absolute -bottom-32 left-1/3 h-80 w-80 rounded-full bg-white/5 blur-3xl"></div>
        </div>

        <div class="relative flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="inline-flex items-center gap-2 text-sm font-semibold uppercase tracking-wide text-[#C8A24A]">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M10 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm-6 9a6 6 0 1 1 12 0 1 1 0 0 1-1 1H5a1 1 0 0 1-1-1Z" />
                    </svg>
                    CRM Funnel System
                </p>
                <h1 class="mt-3 text-3xl font-bold tracking-tight">Consultant Pipeline Tracker</h1>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-300">
=======
    <section class="gw-page-hero rounded-lg border border-gw-primary bg-gw-primary px-6 py-6 text-white shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-gw-accent">CRM Funnel System</p>
                <h1 class="mt-2 text-2xl font-semibold text-white">Consultant Pipeline Tracker</h1>
                <p class="mt-2 max-w-3xl text-sm leading-6 text-slate-200">
>>>>>>> 6d44bde17890da0c59d196094a9e755232e16822
                    Select a member consultant to see where they are on every independent pipeline at once.
                </p>
            </div>
            <a
                href="{{ route('crm.index') }}"
                wire:navigate
                class="inline-flex items-center gap-2 self-start rounded-lg border border-white/15 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white backdrop-blur transition hover:border-white/30 hover:bg-white/20"
            >
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M17 10a.75.75 0 0 1-.75.75H6.612l4.158 3.96a.75.75 0 1 1-1.04 1.08l-5.5-5.25a.75.75 0 0 1 0-1.08l5.5-5.25a.75.75 0 1 1 1.04 1.08L6.612 9.25H16.25A.75.75 0 0 1 17 10Z" clip-rule="evenodd" />
                </svg>
                Back to CRM Dashboard
            </a>
        </div>
    </section>

    <div class="grid gap-6 xl:grid-cols-[320px_minmax(0,1fr)]">
        <aside class="h-fit rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <label for="crm-member-search" class="mb-2 block text-[11px] font-semibold uppercase tracking-wide text-slate-500">
                Select member consultant
            </label>
            <div class="relative">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.45 4.39l3.08 3.08a.75.75 0 1 1-1.06 1.06l-3.08-3.08A7 7 0 0 1 2 9Z" clip-rule="evenodd" />
                </svg>
                <input
                    id="crm-member-search"
                    type="search"
                    wire:model.live.debounce.300ms="q"
                    placeholder="Search name or email…"
                    class="w-full rounded-lg border-slate-300 pl-9 text-sm focus:border-[#C8A24A] focus:ring-[#C8A24A]"
                >
            </div>

            <div class="mt-3 max-h-[32rem] space-y-1.5 overflow-y-auto pr-1">
                @forelse ($members as $member)
                    @php $selected = $memberId === $member->id; @endphp
                    <button
                        type="button"
                        wire:click="selectMember({{ $member->id }})"
                        @class([
<<<<<<< HEAD
                            'flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left transition',
                            'border border-[#C8A24A] bg-[#FFF9EA] shadow-sm' => $selected,
                            'border border-transparent hover:border-slate-200 hover:bg-slate-50' => ! $selected,
                        ])
                    >
                        <span
                            @class([
                                'flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full text-xs font-bold',
                                'bg-[#C8A24A] text-[#0B1F3A]' => $selected,
                                'bg-slate-100 text-slate-500' => ! $selected,
                            ])
                        >
                            {{ $initials($member->name) }}
                        </span>
                        <span class="min-w-0">
                            <p class="truncate text-sm font-semibold text-[#0B1F3A]">{{ $member->name }}</p>
                            <p class="truncate text-[11px] text-slate-500">{{ $member->email }}</p>
                        </span>
=======
                            'w-full rounded-md px-3 py-2 text-left transition',
                            'bg-gw-accent-soft border border-gw-accent' => $memberId === $member->id,
                            'hover:bg-slate-50 border border-transparent' => $memberId !== $member->id,
                        ])
                    >
                        <p class="text-sm font-semibold text-gw-primary">{{ $member->name }}</p>
                        <p class="text-[11px] text-slate-500">{{ $member->email }}</p>
>>>>>>> 6d44bde17890da0c59d196094a9e755232e16822
                    </button>
                @empty
                    <div class="px-2 py-10 text-center">
                        <svg class="mx-auto h-8 w-8 text-slate-300" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.45 4.39l3.08 3.08a.75.75 0 1 1-1.06 1.06l-3.08-3.08A7 7 0 0 1 2 9Z" clip-rule="evenodd" />
                        </svg>
                        <p class="mt-2 text-xs text-slate-500">No visible members found.</p>
                    </div>
                @endforelse
            </div>
        </aside>

        <section class="space-y-4">
            @if ($overview)
                <div class="flex flex-col gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-4">
                        <span class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-full bg-[#0B1F3A] text-lg font-bold text-[#C8A24A]">
                            {{ $initials($overview['member']->name) }}
                        </span>
                        <div>
<<<<<<< HEAD
                            <h2 class="text-xl font-semibold text-[#0B1F3A]">{{ $overview['member']->name }}</h2>
                            <p class="mt-0.5 text-sm text-slate-500">{{ $overview['member']->email }}</p>
=======
                            <h2 class="text-xl font-semibold text-gw-primary">{{ $overview['member']->name }}</h2>
                            <p class="mt-1 text-sm text-slate-600">{{ $overview['member']->email }}</p>
                        </div>
                        <div class="flex gap-2 text-xs font-semibold">
                            <span class="rounded-full bg-sky-100 px-3 py-1 text-sky-800">{{ $overview['active_count'] }} active</span>
                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-emerald-800">{{ $overview['completed_count'] }} completed</span>
>>>>>>> 6d44bde17890da0c59d196094a9e755232e16822
                        </div>
                    </div>
                    <div class="flex gap-2 text-xs font-semibold">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-sky-100 px-3 py-1.5 text-sky-800">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path d="M10 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm-6 9a6 6 0 1 1 12 0 1 1 0 0 1-1 1H5a1 1 0 0 1-1-1Z" />
                            </svg>
                            {{ $overview['active_count'] }} active
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-3 py-1.5 text-emerald-800">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                            </svg>
                            {{ $overview['completed_count'] }} completed
                        </span>
                    </div>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    @foreach ($overview['pipelines'] as $row)
                        @php
                            $stages = $pipelineStages->get($row['key'])?->stages ?? collect();
                            $color = $row['color'] ?: '#0B1F3A';
                        @endphp
                        <div class="relative overflow-hidden rounded-xl border border-slate-200 bg-white p-4 pt-5 shadow-sm transition hover:shadow-md" wire:key="pipeline-card-{{ $row['key'] }}">
                            <span class="absolute inset-x-0 top-0 h-1.5" style="background: {{ $color }}"></span>

                            <div class="flex items-start justify-between gap-3">
                                <div>
<<<<<<< HEAD
                                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">{{ $row['short_name'] }}</p>
                                    <h3 class="mt-1 text-base font-semibold text-[#0B1F3A]">{{ $row['name'] }}</h3>
=======
                                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">{{ $row['short_name'] }}</p>
                                    <h3 class="mt-1 text-base font-semibold text-gw-primary">{{ $row['name'] }}</h3>
>>>>>>> 6d44bde17890da0c59d196094a9e755232e16822
                                </div>
                                <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $indicatorClasses[$row['indicator']] ?? $indicatorClasses['gray'] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $indicatorDotClasses[$row['indicator']] ?? $indicatorDotClasses['gray'] }}"></span>
                                    {{ $row['enrolled'] ? str($row['state'])->replace('_', ' ')->title() : 'Not Started' }}
                                </span>
                            </div>

                            <p class="mt-3 text-sm font-medium text-slate-700">
                                {{ $row['stage'] ?: 'Not enrolled in this pipeline' }}
                            </p>

                            <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-2 rounded-full transition-all" style="width: {{ $row['progress_percent'] }}%; background: {{ $color }}"></div>
                            </div>
                            <div class="mt-2 flex items-center justify-between text-[11px] text-slate-500">
                                <span class="font-semibold" style="color: {{ $color }}">{{ $row['progress_percent'] }}% complete</span>
                                <span class="inline-flex items-center gap-1">
                                    <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path d="M10 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm-6 9a6 6 0 1 1 12 0 1 1 0 0 1-1 1H5a1 1 0 0 1-1-1Z" />
                                    </svg>
                                    {{ $row['owner'] ?: 'Unassigned' }}
                                </span>
                            </div>

                            @if ($row['enrolled'] && $row['next_action'])
                                <p class="mt-3 rounded-lg bg-slate-50 px-3 py-2 text-xs leading-5 text-slate-600">
                                    <span class="font-semibold text-slate-700">Next:</span> {{ $row['next_action'] }}
                                </p>
                            @endif

                            @can('manage crm funnels')
                                <div class="mt-4 space-y-2">
                                    @if (! $row['enrolled'])
                                        <button
                                            type="button"
                                            wire:click="enroll('{{ $row['key'] }}')"
<<<<<<< HEAD
                                            class="inline-flex w-full items-center justify-center gap-1.5 rounded-lg bg-[#0B1F3A] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#132a4d]"
=======
                                            class="w-full rounded-md border border-gw-primary bg-gw-primary px-3 py-2 text-xs font-semibold text-white"
>>>>>>> 6d44bde17890da0c59d196094a9e755232e16822
                                        >
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" />
                                            </svg>
                                            Enroll in {{ $row['short_name'] }}
                                        </button>
                                    @else
                                        <label class="block text-[10px] font-semibold uppercase tracking-wide text-slate-400">Current stage</label>
                                        <select
                                            class="w-full rounded-lg border-slate-300 text-xs focus:border-[#C8A24A] focus:ring-[#C8A24A]"
                                            wire:change="moveStage('{{ $row['key'] }}', $event.target.value)"
                                        >
                                            @foreach ($stages as $stage)
                                                <option value="{{ $stage->id }}" @selected($stage->id === $row['stage_id'])>
                                                    {{ $stage->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @endif
                                </div>
                            @endcan

<<<<<<< HEAD
                            <a href="{{ route('crm.funnels.show', $row['key']) }}" wire:navigate class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-[#8A6A1F] transition hover:gap-1.5 hover:text-[#C8A24A]">
                                Open {{ $row['short_name'] }} board
                                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                                </svg>
=======
                            <a href="{{ route('crm.funnels.show', $row['key']) }}" class="mt-3 inline-flex text-xs font-semibold text-gw-accent-dark hover:underline">
                                Open {{ $row['short_name'] }} board →
>>>>>>> 6d44bde17890da0c59d196094a9e755232e16822
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
<<<<<<< HEAD
                <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 bg-white px-6 py-20 text-center shadow-sm">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-[#FFF9EA] text-[#C8A24A]">
                        <svg class="h-7 w-7" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M10 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm-6 9a6 6 0 1 1 12 0 1 1 0 0 1-1 1H5a1 1 0 0 1-1-1Z" />
                        </svg>
                    </span>
                    <p class="mt-4 text-lg font-semibold text-[#0B1F3A]">Select a member consultant</p>
                    <p class="mt-2 max-w-sm text-sm text-slate-500">Choose someone from the list on the left to view their status across every CRM funnel.</p>
=======
                <div class="rounded-lg border border-dashed border-slate-300 bg-white px-6 py-16 text-center shadow-sm">
                    <p class="text-lg font-semibold text-gw-primary">Select a member consultant</p>
                    <p class="mt-2 text-sm text-slate-600">Choose someone from the list to view their status across every CRM funnel.</p>
>>>>>>> 6d44bde17890da0c59d196094a9e755232e16822
                </div>
            @endif
        </section>
    </div>
</div>
