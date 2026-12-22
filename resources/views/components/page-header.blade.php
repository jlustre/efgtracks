@props([
    'eyebrow' => null,
    'title' => null,
    'description' => null,
])

@php
    $sidebarHeader = \App\Support\SidebarNavigation::current();
    $resolvedEyebrow = $sidebarHeader['group'] ?? $eyebrow;
    $resolvedTitle = ($sidebarHeader['landing'] ?? false)
        ? $sidebarHeader['item']
        : ($title ?: ($sidebarHeader['item'] ?? null));
@endphp

<section
    data-page-header
    class="overflow-hidden rounded-xl border border-[#C8A24A]/30 bg-gradient-to-br from-[#0B1F3A] via-[#132F55] to-[#0B1F3A] px-6 py-6 text-white shadow-lg"
    style="background-color: #0B1F3A;"
>
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            @if (filled($resolvedEyebrow))
                <p data-page-header-group class="text-sm font-semibold uppercase tracking-wide text-[#C8A24A]">{{ $resolvedEyebrow }}</p>
            @endif
            @if (filled($resolvedTitle))
                <h1 data-page-header-title class="mt-2 text-2xl font-semibold text-white">{{ $resolvedTitle }}</h1>
            @endif
            @if (filled($description))
                <p class="mt-2 max-w-3xl text-sm leading-6 text-slate-200">{{ $description }}</p>
            @endif
        </div>

        @isset($actions)
            <div class="flex flex-wrap gap-2">
                {{ $actions }}
            </div>
        @endisset
    </div>
</section>
