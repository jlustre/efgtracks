@props(['title', 'subtitle' => null])

@php
    $tabs = [
        ['label' => 'Dashboard', 'route' => 'bookings.dashboard', 'permission' => 'view booking dashboard'],
        ['label' => 'My Availability', 'route' => 'bookings.availability', 'permission' => 'manage own availability'],
        ['label' => 'Event Types', 'route' => 'bookings.event-types', 'permission' => 'manage own booking event types'],
        ['label' => 'Booking Links', 'route' => 'bookings.links', 'permission' => 'create booking links'],
        ['label' => 'Requests', 'route' => 'bookings.requests', 'permission' => 'approve booking requests'],
        ['label' => 'My Appointments', 'route' => 'bookings.my', 'permission' => 'view own bookings'],
        ['label' => 'Session Calendar', 'route' => 'bookings.calendar', 'permission' => 'view own bookings'],
        ['label' => 'Settings', 'route' => 'bookings.settings', 'permission' => 'manage booking settings'],
    ];
@endphp

<div class="space-y-5">
    <section class="rounded-xl border border-[#516070] bg-gradient-to-r from-[#07101F] via-[#0B1F3A] to-[#111827] p-5 text-white shadow-sm">
        <p data-page-header-group class="text-sm font-semibold uppercase tracking-wide text-[#C8A24A]">{{ \App\Support\SidebarNavigation::current()['group'] ?? 'Mentoring & CFM' }}</p>
        <div class="mt-2 flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h1 data-page-header-title class="text-2xl font-semibold">{{ (\App\Support\SidebarNavigation::current()['landing'] ?? false) ? \App\Support\SidebarNavigation::current()['item'] : $title }}</h1>
                @if ($subtitle)
                    <p class="mt-1 max-w-3xl text-sm leading-6 text-slate-200">{{ $subtitle }}</p>
                @endif
            </div>
            <a href="{{ route('calendar.index') }}" class="inline-flex items-center justify-center rounded-md border border-[#C8A24A] bg-[#FFF9EA] px-4 py-2 text-sm font-semibold text-[#0B1F3A] hover:bg-[#F7E8B8]">
                Open Calendar
            </a>
        </div>
    </section>

    <nav class="flex gap-2 overflow-x-auto rounded-lg border border-[#516070] bg-white/90 p-2 shadow-sm">
        @foreach ($tabs as $tab)
            @continue(! auth()->user()->hasPermissionTo($tab['permission']))
            <a href="{{ route($tab['route']) }}" class="whitespace-nowrap rounded-md px-3 py-2 text-sm font-semibold transition {{ request()->routeIs($tab['route']) ? 'bg-[#C8A24A] text-[#0B1F3A]' : 'text-slate-600 hover:bg-[#FFF8E5] hover:text-[#0B1F3A]' }}">
                {{ $tab['label'] }}
            </a>
        @endforeach
    </nav>

    {{ $slot }}
</div>
