<x-app-layout>
    <section class="space-y-6">
        <div class="relative overflow-hidden rounded-2xl bg-[#0B1F3A] px-6 py-8 text-white shadow-lg sm:px-10">
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-[#C8A24A]/20 blur-3xl"></div>
                <div class="absolute -bottom-32 left-1/3 h-80 w-80 rounded-full bg-white/5 blur-3xl"></div>
            </div>

            <div class="relative flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="inline-flex items-center gap-2 text-sm font-semibold uppercase tracking-wide text-[#C8A24A]">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm.75-11.25a.75.75 0 0 0-1.5 0v3.69l-2.22 2.22a.75.75 0 1 0 1.06 1.06l2.47-2.47a.75.75 0 0 0 .22-.53v-4Z" clip-rule="evenodd" />
                        </svg>
                        My Progress
                    </p>
                    <h1 class="mt-3 text-3xl font-bold tracking-tight">Progress Dashboard</h1>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-300">
                        Every tracker in one place — onboarding, licensing, apprenticeship, compliance, assessments, rank advancement, CFM training, and goals.
                    </p>
                </div>
            </div>

            <div class="relative mt-8 grid gap-4 border-t border-white/10 pt-6 sm:grid-cols-3">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-white/10 text-[#C8A24A]">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-2xl font-bold leading-none">{{ $overallPercent }}%</p>
                        <p class="mt-1 text-xs font-medium uppercase tracking-wide text-slate-300">Overall Completion</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-white/10 text-[#C8A24A]">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M10 2a.75.75 0 0 1 .75.75v.258a33.186 33.186 0 0 1 6.668.83.75.75 0 0 1-.336 1.461 31.28 31.28 0 0 0-1.103-.232l1.702 7.545a.75.75 0 0 1-.387.832A4.981 4.981 0 0 1 15 14c-.825 0-1.606-.2-2.294-.556a.75.75 0 0 1-.387-.832l1.77-7.849a31.743 31.743 0 0 0-3.339-.254v11.39c1.722.1 3.407.388 5.018.843a.75.75 0 0 1-.414 1.442 32.908 32.908 0 0 0-9.698 0 .75.75 0 0 1-.414-1.442 32.933 32.933 0 0 1 5.018-.843V4.509c-1.129.026-2.243.112-3.34.254l1.771 7.849a.75.75 0 0 1-.387.832A4.98 4.98 0 0 1 5 14a4.98 4.98 0 0 1-2.294-.556.75.75 0 0 1-.387-.832L4.02 5.067c-.37.07-.738.148-1.103.232a.75.75 0 0 1-.336-1.462 33.184 33.184 0 0 1 6.668-.829V2.75A.75.75 0 0 1 10 2Z" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-2xl font-bold leading-none">{{ $onTrackCount }} / {{ $totalTracked }}</p>
                        <p class="mt-1 text-xs font-medium uppercase tracking-wide text-slate-300">Areas On Track</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-white/10 text-[#C8A24A]">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.63-1.516 2.63H3.72c-1.345 0-2.189-1.463-1.515-2.63L8.485 2.495ZM10 6a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 10 6Zm0 8a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-2xl font-bold leading-none">{{ $needsAttention->count() }}</p>
                        <p class="mt-1 text-xs font-medium uppercase tracking-wide text-slate-300">Needs Attention</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($cards as $card)
                <a href="{{ route($card['route']) }}" wire:navigate class="block transition hover:-translate-y-0.5">
                    <x-tracker-stat-card
                        :label="$card['label']"
                        :value="$card['percent'].'%'"
                        :subtitle="$card['subtitle']"
                        :badge="$card['badge'] ?? null"
                        :theme="$card['theme']"
                        :bar="$card['percent']"
                        :bar-fill="match ($card['theme']) {
                            'red' => 'bg-red-500',
                            'emerald' => 'bg-emerald-500',
                            'violet' => 'bg-violet-500',
                            'amber' => 'bg-amber-500',
                            'cyan' => 'bg-cyan-500',
                            'navy' => 'bg-[#0B1F3A]',
                            'slate' => 'bg-slate-600',
                            default => 'bg-[#C8A24A]',
                        }"
                        class="h-full shadow-sm transition hover:shadow-lg"
                    />
                </a>
            @endforeach

            <a href="{{ route('team.production') }}" wire:navigate class="block transition hover:-translate-y-0.5">
                <x-tracker-stat-card
                    label="Production Dashboard"
                    :value="'$'.number_format($productionTotal)"
                    subtitle="Year-to-date production"
                    theme="gold"
                    class="h-full shadow-sm transition hover:shadow-lg"
                    reserve-bar-space
                />
            </a>
        </div>

        @if ($needsAttention->isNotEmpty())
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-amber-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.63-1.516 2.63H3.72c-1.345 0-2.189-1.463-1.515-2.63L8.485 2.495ZM10 6a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 10 6Zm0 8a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                    </svg>
                    <h2 class="text-lg font-semibold text-[#0B1F3A]">Recommended Next Steps</h2>
                </div>
                <p class="mt-1 text-sm text-slate-500">These areas are under 50% complete — tackle these first.</p>

                <div class="mt-4 divide-y divide-slate-100">
                    @foreach ($needsAttention->sortBy('percent') as $card)
                        <a href="{{ route($card['route']) }}" wire:navigate class="flex items-center justify-between gap-4 py-3 transition hover:bg-slate-50">
                            <div class="min-w-0">
                                <p class="font-semibold text-[#0B1F3A]">{{ $card['label'] }}</p>
                                <p class="truncate text-xs text-slate-500">{{ $card['subtitle'] }}</p>
                            </div>
                            <div class="flex shrink-0 items-center gap-3">
                                <span class="text-sm font-bold text-[#0B1F3A]">{{ $card['percent'] }}%</span>
                                <svg class="h-4 w-4 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L11.168 10 7.23 6.29a.75.75 0 1 1 1.04-1.08l4.5 4.25a.75.75 0 0 1 0 1.08l-4.5 4.25a.75.75 0 0 1-1.06-.02Z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
</x-app-layout>
