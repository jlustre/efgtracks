@props([
    'title',
    'description' => null,
])

<section
    {{ $attributes->class('overflow-hidden rounded-xl border border-[#C8A24A]/30 px-6 py-6 text-white shadow-lg') }}
    style="background-color: #0B1F3A; background-image: linear-gradient(to bottom right, #0B1F3A, #132F55, #0B1F3A);"
>
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-[#C8A24A]">CRM Funnel System</p>
            <h1 class="mt-2 text-2xl font-semibold text-white">{{ $title }}</h1>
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
