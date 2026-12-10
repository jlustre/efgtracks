<div class="space-y-6">
<<<<<<< HEAD
    <section class="relative overflow-hidden rounded-2xl bg-[#0B1F3A] px-6 py-10 text-white shadow-lg sm:px-10">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-[#C8A24A]/20 blur-3xl"></div>
            <div class="absolute -bottom-32 left-1/3 h-80 w-80 rounded-full bg-white/5 blur-3xl"></div>
        </div>

        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="inline-flex items-center gap-2 text-sm font-semibold uppercase tracking-wide text-[#C8A24A]">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M3 3a1 1 0 0 1 1-1h12a1 1 0 0 1 .8 1.6l-4.8 6.4V16a1 1 0 0 1-.45.83l-3 2A1 1 0 0 1 7 18v-8L2.2 3.6A1 1 0 0 1 3 3Z" />
                    </svg>
                    CRM Funnel System
                </p>
                <h1 class="mt-3 text-3xl font-bold tracking-tight">Multi-Pipeline Dashboard</h1>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-300">
=======
    <section class="gw-page-hero overflow-hidden rounded-lg border border-gw-primary bg-gw-primary px-6 py-6 text-white shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-gw-accent">CRM Funnel System</p>
                <h1 class="mt-2 text-2xl font-semibold text-white">Multi-Pipeline Dashboard</h1>
                <p class="mt-2 max-w-3xl text-sm leading-6 text-slate-200">
>>>>>>> 6d44bde17890da0c59d196094a9e755232e16822
                    Each funnel is independent. A member can be active in several pipelines at the same time without one replacing another.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a
                    href="{{ route('crm.consultants') }}"
                    wire:navigate
                    class="inline-flex items-center gap-2 rounded-lg border border-white/15 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white backdrop-blur transition hover:border-white/30 hover:bg-white/20"
                >
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M10 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm-6 9a6 6 0 1 1 12 0 1 1 0 0 1-1 1H5a1 1 0 0 1-1-1Z" />
                    </svg>
                    Consultant Tracker
                </a>
                @can('manage crm funnels')
<<<<<<< HEAD
                    <a
                        href="{{ route('admin.crm.pipelines') }}"
                        wire:navigate
                        class="inline-flex items-center gap-2 rounded-lg bg-[#C8A24A] px-4 py-2.5 text-sm font-semibold text-[#0B1F3A] shadow-sm transition hover:bg-[#d9b35f]"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.53 1.53 0 0 1-2.28.95c-1.37-.84-2.95.74-2.11 2.11.53.86.02 1.98-.95 2.28-1.56.38-1.56 2.6 0 2.98a1.53 1.53 0 0 1 .95 2.28c-.84 1.37.74 2.95 2.11 2.11a1.53 1.53 0 0 1 2.28.95c.38 1.56 2.6 1.56 2.98 0a1.53 1.53 0 0 1 2.28-.95c1.37.84 2.95-.74 2.11-2.11a1.53 1.53 0 0 1 .95-2.28c1.56-.38 1.56-2.6 0-2.98a1.53 1.53 0 0 1-.95-2.28c.84-1.37-.74-2.95-2.11-2.11a1.53 1.53 0 0 1-2.28-.95ZM10 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" clip-rule="evenodd" />
                        </svg>
=======
                    <a href="{{ route('admin.crm.pipelines') }}" class="rounded-md border border-gw-accent bg-gw-accent px-4 py-2 text-sm font-semibold text-gw-primary">
>>>>>>> 6d44bde17890da0c59d196094a9e755232e16822
                        Manage Pipelines
                    </a>
                @endcan
            </div>
        </div>

        <div class="relative mt-8 grid gap-4 border-t border-white/10 pt-6 sm:grid-cols-3">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-white/10 text-[#C8A24A]">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M3 3a1 1 0 0 1 1-1h12a1 1 0 0 1 .8 1.6l-4.8 6.4V16a1 1 0 0 1-.45.83l-3 2A1 1 0 0 1 7 18v-8L2.2 3.6A1 1 0 0 1 3 3Z" />
                    </svg>
                </span>
                <div>
                    <p class="text-2xl font-bold leading-none">{{ $pipelines->count() }}</p>
                    <p class="mt-1 text-xs font-medium uppercase tracking-wide text-slate-300">Active Pipelines</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-white/10 text-[#C8A24A]">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M10 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm-6 9a6 6 0 1 1 12 0 1 1 0 0 1-1 1H5a1 1 0 0 1-1-1Z" />
                    </svg>
                </span>
                <div>
                    <p class="text-2xl font-bold leading-none">{{ number_format($pipelines->sum('active_count')) }}</p>
                    <p class="mt-1 text-xs font-medium uppercase tracking-wide text-slate-300">Active Participants</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-white/10 text-[#C8A24A]">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M4.25 2A2.25 2.25 0 0 0 2 4.25v11.5A2.25 2.25 0 0 0 4.25 18h11.5A2.25 2.25 0 0 0 18 15.75V4.25A2.25 2.25 0 0 0 15.75 2h-11.5ZM5 6.75A.75.75 0 0 1 5.75 6h8.5a.75.75 0 0 1 0 1.5h-8.5A.75.75 0 0 1 5 6.75Zm0 3.5a.75.75 0 0 1 .75-.75h8.5a.75.75 0 0 1 0 1.5h-8.5a.75.75 0 0 1-.75-.75Zm0 3.5a.75.75 0 0 1 .75-.75h4.5a.75.75 0 0 1 0 1.5h-4.5a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                    </svg>
                </span>
                <div>
                    <p class="text-2xl font-bold leading-none">{{ number_format($pipelines->sum('stage_count')) }}</p>
                    <p class="mt-1 text-xs font-medium uppercase tracking-wide text-slate-300">Total Stages</p>
                </div>
            </div>
        </div>
    </section>

    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
        @foreach ($pipelines as $row)
            @php $color = $row['pipeline']->color ?: '#0B1F3A'; @endphp
            <a
                href="{{ route('crm.funnels.show', $row['pipeline']->key) }}"
<<<<<<< HEAD
                wire:navigate
                class="group relative flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-xl"
            >
                <span class="absolute inset-x-0 top-0 h-1.5" style="background: {{ $color }}"></span>

                <div class="flex flex-1 flex-col p-5 pt-6">
                    <div class="flex items-start justify-between gap-3">
                        <span
                            class="flex h-11 w-11 items-center justify-center rounded-lg text-sm font-bold uppercase"
                            style="background: {{ $color }}1A; color: {{ $color }}"
                        >
                            {{ substr($row['pipeline']->short_name ?: $row['pipeline']->name, 0, 2) }}
                        </span>
                        <svg class="h-5 w-5 flex-shrink-0 text-slate-300 transition group-hover:translate-x-1 group-hover:text-[#C8A24A]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                        </svg>
                    </div>

                    <p class="mt-4 text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                        {{ $row['pipeline']->short_name ?: $row['pipeline']->name }}
                    </p>
                    <h2 class="mt-1 text-lg font-semibold text-[#0B1F3A]">{{ $row['pipeline']->name }}</h2>
                    <p class="mt-2 line-clamp-2 flex-1 text-xs leading-5 text-slate-500">
                        {{ $row['pipeline']->description }}
                    </p>

                    <div class="mt-4 flex items-center gap-2 border-t border-slate-100 pt-4 text-xs font-semibold">
                        <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-1 text-slate-500">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M4.25 2A2.25 2.25 0 0 0 2 4.25v11.5A2.25 2.25 0 0 0 4.25 18h11.5A2.25 2.25 0 0 0 18 15.75V4.25A2.25 2.25 0 0 0 15.75 2h-11.5ZM5 6.75A.75.75 0 0 1 5.75 6h8.5a.75.75 0 0 1 0 1.5h-8.5A.75.75 0 0 1 5 6.75Z" clip-rule="evenodd" />
                            </svg>
                            {{ $row['stage_count'] }} stages
                        </span>
                        <span
                            class="ml-auto inline-flex items-center gap-1 rounded-full px-2.5 py-1"
                            style="background: {{ $color }}1A; color: {{ $color }}"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path d="M10 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm-6 9a6 6 0 1 1 12 0 1 1 0 0 1-1 1H5a1 1 0 0 1-1-1Z" />
                            </svg>
                            {{ number_format($row['active_count']) }} active
                        </span>
                    </div>
=======
                class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm transition hover:border-gw-accent"
            >
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">
                            {{ $row['pipeline']->short_name ?: $row['pipeline']->name }}
                        </p>
                        <h2 class="mt-1 text-lg font-semibold text-gw-primary">{{ $row['pipeline']->name }}</h2>
                    </div>
                    <span class="h-3 w-3 rounded-full" style="background: {{ $row['pipeline']->color }}"></span>
                </div>
                <p class="mt-3 text-xs leading-5 text-slate-600">{{ $row['pipeline']->description }}</p>
                <div class="mt-4 flex items-center justify-between text-xs font-semibold text-slate-500">
                    <span>{{ $row['stage_count'] }} stages</span>
                    <span class="text-gw-primary">{{ number_format($row['active_count']) }} active</span>
>>>>>>> 6d44bde17890da0c59d196094a9e755232e16822
                </div>
            </a>
        @endforeach
    </div>
</div>
