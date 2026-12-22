@php
    $childLinkClass = fn (bool $active) => 'efg-sidebar-child-link flex items-center rounded-md px-3 py-2 text-sm font-medium transition '.($active
        ? 'bg-white text-[#0B1F3A]'
        : 'text-slate-300 hover:bg-white/10 hover:text-white');

    $activeIsStrict = function (array $item): bool {
        $patterns = $item['active'] ?? [$item['route']];

        foreach ((array) $patterns as $pattern) {
            if (str_contains($pattern, '*')) {
                return false;
            }
        }

        return true;
    };

    $canSee = function (array $item): bool {
        if (! Route::has($item['route'])) {
            return false;
        }

        if (! auth()->check()) {
            return ! isset($item['roles']) && ! isset($item['permissions']);
        }

        if (isset($item['roles']) && ! auth()->user()->hasAnyRole($item['roles'])) {
            return false;
        }

        if (isset($item['permissions']) && ! auth()->user()->hasAnyPermission($item['permissions'])) {
            return false;
        }

        if (isset($item['access']) && ! auth()->user()->{$item['access']}()) {
            return false;
        }

        return true;
    };

    $isActive = function (array $item): bool {
        if (isset($item['active_resources'])) {
            return request()->routeIs('admin.management.*') && in_array(request()->route('resource'), $item['active_resources'], true);
        }

        if (isset($item['active_resource'])) {
            return request()->routeIs('admin.management.*') && request()->route('resource') === $item['active_resource'];
        }

        $patterns = $item['active'] ?? [$item['route']];

        foreach ((array) $patterns as $pattern) {
            if (request()->routeIs($pattern)) {
                foreach (($item['active_params'] ?? []) as $key => $value) {
                    $actual = request()->route($key);

                    if ($actual === null) {
                        $actual = request()->query($key);
                    }

                    if ((string) $actual !== (string) $value) {
                        return false;
                    }
                }

                foreach (($item['active_query'] ?? []) as $key => $value) {
                    if ((string) request()->query($key, '') !== (string) $value) {
                        return false;
                    }
                }

                foreach (($item['missing_query'] ?? []) as $key) {
                    if (filled(request()->query($key))) {
                        return false;
                    }
                }

                return true;
            }
        }

        return false;
    };

    $user = auth()->user()?->loadMissing('profile');

    $groups = \App\Support\SidebarNavigation::groups();

    $visibleGroups = collect($groups)->map(function ($group) use ($canSee) {
        $group['items'] = collect($group['items'])->filter(fn ($item) => $canSee($item))->values();

        return $group;
    })->filter(fn ($group) => $group['items']->isNotEmpty())->values();

    $activeGroup = $visibleGroups->first(fn ($group) => $group['items']->contains(fn ($item) => $isActive($item)))
        ?? $visibleGroups->first(fn ($group) => collect($group['active'] ?? [])->contains(fn ($pattern) => request()->routeIs($pattern)))
        ?? $visibleGroups->first();
    $activeGroupKey = $activeGroup ? (string) str($activeGroup['label'])->slug() : null;
    $activeGroupKeys = $visibleGroups->filter(fn ($group) => collect($group['active'] ?? [])->contains(fn ($pattern) => request()->routeIs($pattern))
        || $group['items']->contains(fn ($item) => $isActive($item)))
        ->map(fn ($group) => (string) str($group['label'])->slug())->values();
    $activeItemKeys = $visibleGroups->flatMap(fn ($group) => $group['items']
        ->filter(fn ($item) => $isActive($item))
        ->map(fn ($item) => str($group['label'])->slug().'-'.str($item['label'])->slug()))->values();
@endphp

@push('shell-state')
    <div id="efg-sidebar-state" hidden
        data-active-group="{{ $activeGroupKey }}"
        data-active-groups="{{ $activeGroupKeys->toJson() }}"
        data-active-items="{{ $activeItemKeys->toJson() }}"
        data-menu-signature="{{ hash('sha256', $visibleGroups->toJson()) }}"
    ></div>
@endpush

<nav
    id="efg-sidebar-navigation"
    class="space-y-2 px-3 py-5"
    data-server-active-group="{{ $activeGroupKey }}"
>
    <style>
        .efg-sidebar-group-panel[hidden] { display: none; }
    </style>

    <label for="sidebar-group-select" class="block px-1 text-xs font-bold uppercase tracking-wide text-slate-300">Menu group</label>
    <select
        id="sidebar-group-select"
        data-sidebar-group-select
        class="w-full rounded-md border-[#C8A24A] bg-[#FFF2CC] text-sm font-semibold text-[#0B1F3A] shadow-sm focus:border-[#C8A24A] focus:ring-[#C8A24A]"
    >
        @foreach ($visibleGroups as $group)
            @php $groupKey = (string) str($group['label'])->slug(); @endphp
            <option value="{{ $groupKey }}" @selected($groupKey === $activeGroupKey)>{{ $group['label'] }}</option>
        @endforeach
    </select>

    @foreach ($visibleGroups as $group)
        @php
            $visibleItems = $group['items'];
            $groupActive = collect($group['active'] ?? [])->contains(fn ($pattern) => request()->routeIs($pattern))
                || $visibleItems->contains(fn ($item) => $isActive($item));
            $groupKey = (string) str($group['label'])->slug();
            $groupId = 'sidebar-group-'.$groupKey;
        @endphp

        <div
            id="{{ $groupId }}-panel"
            class="efg-sidebar-group-panel mt-1 space-y-1 border-l border-white/10 pl-3"
            data-sidebar-group-panel
            data-sidebar-group="{{ $groupKey }}"
            data-group-active="{{ $groupActive ? 'true' : 'false' }}"
            @if ($groupKey !== $activeGroupKey) hidden @endif
        >
            @foreach ($visibleItems as $item)
                @php
                    $itemKey = $groupKey.'-'.str($item['label'])->slug();
                @endphp

                <a
                    href="{{ route($item['route'], $item['params'] ?? []) }}"
                    @if (($item['full_reload'] ?? false) !== true) wire:navigate @endif
                    class="{{ $childLinkClass($isActive($item)) }}"
                    data-sidebar-link
                    data-sidebar-group="{{ $groupKey }}"
                    data-sidebar-item="{{ $itemKey }}"
                    data-active-strict="{{ $activeIsStrict($item) ? 'true' : 'false' }}"
                    @if ($isActive($item)) data-server-active-item="{{ $itemKey }}" @endif
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>
    @endforeach

    @auth
        <form method="POST" action="{{ route('logout') }}" class="pt-4">
            @csrf
            <button type="submit" class="w-full rounded-md px-3 py-2 text-left text-sm font-medium text-slate-300 transition hover:bg-white/10 hover:text-white">
                Log Out
            </button>
        </form>
    @endauth
</nav>
