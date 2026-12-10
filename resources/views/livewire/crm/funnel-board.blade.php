@php
    $color = $pipeline->color ?: '#0B1F3A';
    $initials = fn (?string $name) => $name ? strtoupper(collect(explode(' ', trim($name)))->map(fn ($part) => $part[0] ?? '')->take(2)->implode('')) : '?';

    $totalActive = collect($columns)->sum(fn ($column) => $column['participations']->count());
    $attentionCount = collect($columns)->flatMap(fn ($column) => $column['participations'])->where('status', 'attention')->count();

    $statusBadge = function ($participation) {
        if ($participation->state === 'paused') {
            return ['label' => 'Paused', 'classes' => 'bg-orange-100 text-orange-800', 'dot' => 'bg-orange-500'];
        }

        if ($participation->status === 'attention') {
            return ['label' => 'Needs Attention', 'classes' => 'bg-amber-100 text-amber-800', 'dot' => 'bg-amber-500'];
        }

        return ['label' => 'On Track', 'classes' => 'bg-sky-100 text-sky-800', 'dot' => 'bg-sky-500'];
    };
@endphp

<div class="space-y-6">
<<<<<<< HEAD
    <section class="relative overflow-hidden rounded-2xl bg-[#0B1F3A] px-6 py-8 text-white shadow-lg sm:px-10">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full blur-3xl" style="background: {{ $color }}33"></div>
            <div class="absolute -bottom-32 left-1/3 h-80 w-80 rounded-full bg-white/5 blur-3xl"></div>
        </div>

        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <a href="{{ route('crm.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#C8A24A] transition hover:text-[#d9b35f]">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M17 10a.75.75 0 0 1-.75.75H6.612l4.158 3.96a.75.75 0 1 1-1.04 1.08l-5.5-5.25a.75.75 0 0 1 0-1.08l5.5-5.25a.75.75 0 1 1 1.04 1.08L6.612 9.25H16.25A.75.75 0 0 1 17 10Z" clip-rule="evenodd" />
                    </svg>
                    CRM Funnels
                </a>
                <h1 class="mt-3 flex items-center gap-3 text-3xl font-bold tracking-tight">
                    <span class="h-3 w-3 flex-shrink-0 rounded-full" style="background: {{ $color }}"></span>
                    {{ $pipeline->name }}
                </h1>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-300">{{ $pipeline->description }}</p>
            </div>
            <a
                href="{{ route('crm.consultants') }}"
                wire:navigate
                class="inline-flex items-center gap-2 self-start rounded-lg bg-[#C8A24A] px-4 py-2.5 text-sm font-semibold text-[#0B1F3A] shadow-sm transition hover:bg-[#d9b35f]"
            >
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path d="M10 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm-6 9a6 6 0 1 1 12 0 1 1 0 0 1-1 1H5a1 1 0 0 1-1-1Z" />
                </svg>
=======
    <section class="gw-page-hero overflow-hidden rounded-lg border border-gw-primary bg-gw-primary px-6 py-6 text-white shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <a href="{{ route('crm.index') }}" wire:navigate class="text-sm font-semibold text-gw-accent hover:underline">← CRM Funnels</a>
                <p class="mt-2 text-sm font-semibold uppercase tracking-wide text-gw-accent">CRM Funnel System</p>
                <h1 class="mt-2 text-2xl font-semibold text-white">{{ $pipeline->name }}</h1>
                <p class="mt-2 max-w-3xl text-sm leading-6 text-slate-200">{{ $pipeline->description }}</p>
            </div>
            <a href="{{ route('crm.consultants') }}" wire:navigate class="rounded-md border border-gw-accent bg-gw-accent px-4 py-2 text-sm font-semibold text-gw-primary hover:bg-gw-accent-hover">
>>>>>>> 6d44bde17890da0c59d196094a9e755232e16822
                Open Consultant Tracker
            </a>
        </div>

        <div class="relative mt-8 grid gap-4 border-t border-white/10 pt-6 sm:grid-cols-3">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-white/10 text-[#C8A24A]">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M10 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm-6 9a6 6 0 1 1 12 0 1 1 0 0 1-1 1H5a1 1 0 0 1-1-1Z" />
                    </svg>
                </span>
                <div>
                    <p class="text-2xl font-bold leading-none">{{ number_format($totalActive) }}</p>
                    <p class="mt-1 text-xs font-medium uppercase tracking-wide text-slate-300">In Motion</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-white/10 text-[#C8A24A]">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M4.25 2A2.25 2.25 0 0 0 2 4.25v11.5A2.25 2.25 0 0 0 4.25 18h11.5A2.25 2.25 0 0 0 18 15.75V4.25A2.25 2.25 0 0 0 15.75 2h-11.5ZM5 6.75A.75.75 0 0 1 5.75 6h8.5a.75.75 0 0 1 0 1.5h-8.5A.75.75 0 0 1 5 6.75Z" clip-rule="evenodd" />
                    </svg>
                </span>
                <div>
                    <p class="text-2xl font-bold leading-none">{{ count($columns) }}</p>
                    <p class="mt-1 text-xs font-medium uppercase tracking-wide text-slate-300">Stages</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-white/10 text-[#C8A24A]">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.63-1.516 2.63H3.72c-1.345 0-2.189-1.463-1.515-2.63L8.485 2.495ZM10 6a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 10 6Zm0 8a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                    </svg>
                </span>
                <div>
                    <p class="text-2xl font-bold leading-none">{{ number_format($attentionCount) }}</p>
                    <p class="mt-1 text-xs font-medium uppercase tracking-wide text-slate-300">Needs Attention</p>
                </div>
            </div>
        </div>
    </section>

    <div class="flex gap-5 overflow-x-auto pb-4">
        @foreach ($columns as $column)
            <div class="flex w-80 shrink-0 flex-col overflow-hidden rounded-xl border border-slate-200 bg-slate-50 shadow-sm">
                <div class="relative border-b border-slate-200 bg-white px-4 py-3">
                    <span class="absolute inset-x-0 top-0 h-1" style="background: {{ $color }}"></span>
                    <div class="flex items-center justify-between gap-2">
<<<<<<< HEAD
                        <p class="text-sm font-semibold text-[#0B1F3A]">{{ $column['stage']->name }}</p>
                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold" style="background: {{ $color }}1A; color: {{ $color }}">
=======
                        <p class="text-sm font-semibold text-gw-primary">{{ $column['stage']->name }}</p>
                        <span class="rounded-full bg-white px-2 py-0.5 text-[11px] font-semibold text-slate-600">
>>>>>>> 6d44bde17890da0c59d196094a9e755232e16822
                            {{ $column['participations']->count() }}
                        </span>
                    </div>
                </div>
                <div class="min-h-[6rem] flex-1 space-y-2.5 p-3">
                    @forelse ($column['participations'] as $participation)
<<<<<<< HEAD
                        @php $badge = $statusBadge($participation); @endphp
                        <div class="rounded-lg border border-slate-200 bg-white p-3 shadow-sm transition hover:shadow-md" wire:key="participation-{{ $participation->id }}">
                            <div class="flex items-start gap-2.5">
                                <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-slate-100 text-[10px] font-bold text-slate-500">
                                    {{ $initials($participation->user?->name) }}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-[#0B1F3A]">{{ $participation->user?->name }}</p>
                                    <p class="truncate text-[11px] text-slate-500">{{ $participation->user?->email }}</p>
                                </div>
                            </div>

                            <span class="mt-2.5 inline-flex items-center gap-1.5 rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $badge['classes'] }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $badge['dot'] }}"></span>
                                {{ $badge['label'] }}
                            </span>

                            <div class="mt-2.5 h-1.5 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-1.5 rounded-full" style="width: {{ $participation->progress_percent }}%; background: {{ $color }}"></div>
                            </div>
                            <div class="mt-1.5 flex items-center justify-between text-[11px] text-slate-500">
                                <span class="font-semibold" style="color: {{ $color }}">{{ $participation->progress_percent }}%</span>
                                @if ($participation->owner)
                                    <span class="inline-flex items-center gap-1 truncate">
                                        <svg class="h-3 w-3 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path d="M10 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm-6 9a6 6 0 1 1 12 0 1 1 0 0 1-1 1H5a1 1 0 0 1-1-1Z" />
                                        </svg>
                                        <span class="truncate">{{ $participation->owner->name }}</span>
                                    </span>
                                @endif
                            </div>

                            @if ($participation->next_action)
                                <p class="mt-2 truncate rounded-md bg-slate-50 px-2 py-1 text-[11px] leading-4 text-slate-600">
                                    <span class="font-semibold text-slate-700">Next:</span> {{ $participation->next_action }}
                                </p>
                            @endif

=======
                        <div class="rounded-md border border-slate-200 bg-white p-3 shadow-sm">
                            <p class="text-sm font-semibold text-gw-primary">{{ $participation->user?->name }}</p>
                            <p class="mt-1 text-[11px] text-slate-500">{{ $participation->user?->email }}</p>
                            <p class="mt-2 text-[11px] text-slate-500">
                                Status: {{ str($participation->status)->title() }}
                                · {{ $participation->progress_percent }}%
                            </p>
>>>>>>> 6d44bde17890da0c59d196094a9e755232e16822
                            @can('manage crm funnels')
                                <div class="mt-2.5">
                                    <select
                                        class="w-full rounded-md border-slate-300 text-xs focus:border-[#C8A24A] focus:ring-[#C8A24A]"
                                        wire:change="moveParticipation({{ $participation->id }}, $event.target.value)"
                                    >
                                        @foreach ($columns as $option)
                                            <option value="{{ $option['stage']->id }}" @selected($option['stage']->id === $participation->crm_pipeline_stage_id)>
                                                {{ $option['stage']->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endcan
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center px-2 py-10 text-center">
                            <svg class="h-6 w-6 text-slate-300" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M4.25 2A2.25 2.25 0 0 0 2 4.25v11.5A2.25 2.25 0 0 0 4.25 18h11.5A2.25 2.25 0 0 0 18 15.75V4.25A2.25 2.25 0 0 0 15.75 2h-11.5ZM5 6.75A.75.75 0 0 1 5.75 6h8.5a.75.75 0 0 1 0 1.5h-8.5A.75.75 0 0 1 5 6.75Z" clip-rule="evenodd" />
                            </svg>
                            <p class="mt-2 text-xs text-slate-400">No active members in this stage</p>
                        </div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</div>
