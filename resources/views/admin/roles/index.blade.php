<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6">
        <x-admin-page-header
            title="Roles & Permissions"
            description="Review each portal role and the permissions it can use."
        />

        @if (session('status'))
            <div class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">
                {{ session('status') }}
            </div>
        @endif

        <div class="overflow-hidden rounded-lg border border-slate-200 bg-gradient-to-br from-white via-slate-50 to-[#F8F3E7] shadow-sm">
            <div class="grid gap-3 p-4 sm:grid-cols-3">
                <x-tracker-stat-card label="Roles" :value="number_format($roles->count())" subtitle="Portal access roles" theme="navy" />
                <x-tracker-stat-card label="Permissions" :value="number_format($permissionGroups->flatten()->count())" subtitle="Available access rules" theme="gold" />
                <x-tracker-stat-card label="Assigned users" :value="number_format($roles->sum('users_count'))" subtitle="Role assignments across users" theme="cyan" />
            </div>
        </div>

        @if ($roles->isEmpty())
            <div class="rounded-xl border border-slate-200 bg-white px-6 py-10 text-center text-sm text-slate-500 shadow-sm">
                No roles have been created yet.
            </div>
        @else
            <div class="grid gap-4 xl:grid-cols-[minmax(0,22rem)_minmax(0,1fr)]">
                <div class="space-y-3">
                    @foreach ($roles as $role)
                        @php
                            $rolePermissions = $role->permissions->pluck('name')->sort()->values();
                            $lockedRole = in_array($role->name, ['super-admin', 'system'], true);
                        @endphp
                        <a
                            href="{{ route('admin.roles.index', ['role' => $role->name]) }}"
                            wire:navigate
                            class="block rounded-xl border p-4 shadow-sm transition {{ $selectedRole->is($role) ? 'border-[#C8A24A] bg-[#FFF9EA]' : 'border-slate-200 bg-white hover:border-[#C8A24A]/40 hover:bg-[#FFF9EA]' }}"
                        >
                            <div class="flex items-start justify-between gap-3">
                                <h2 class="text-base font-semibold text-[#0B1F3A]">{{ str($role->name)->replace('-', ' ')->title() }}</h2>
                                @if ($lockedRole)
                                    <span class="rounded-full bg-[#0B1F3A] px-2 py-1 text-xs font-semibold text-white">Locked</span>
                                @endif
                            </div>
                            <p class="mt-1 text-sm text-slate-600">{{ $role->permissions_count }} {{ str('permission')->plural($role->permissions_count) }} · {{ $role->users_count }} {{ str('user')->plural($role->users_count) }}</p>
                            <div class="mt-3 flex flex-wrap gap-1.5">
                                @forelse ($rolePermissions->take(6) as $permissionName)
                                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-700">{{ $permissionName }}</span>
                                @empty
                                    <span class="text-xs text-slate-500">No permissions assigned.</span>
                                @endforelse
                                @if ($rolePermissions->count() > 6)
                                    <span class="rounded-full bg-[#0B1F3A]/5 px-2 py-0.5 text-[11px] font-semibold text-[#0B1F3A]">+{{ $rolePermissions->count() - 6 }} more</span>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>

                <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <h2 class="text-lg font-semibold text-[#0B1F3A]">{{ str($selectedRole->name)->replace('-', ' ')->title() }}</h2>
                            <p class="mt-1 text-sm text-slate-600">
                                @if ($locked)
                                    This role stays locked so platform access cannot be removed by accident.
                                @else
                                    Select the permissions this role should keep, then save.
                                @endif
                            </p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.roles.update', $selectedRole) }}" class="mt-5 space-y-5">
                        @csrf
                        @method('PUT')

                        @forelse ($permissionGroups as $group => $permissions)
                            <div class="rounded-lg border border-slate-200">
                                <div class="border-b border-slate-100 bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    {{ $group }}
                                </div>
                                <div class="grid gap-2 p-4 md:grid-cols-2">
                                    @foreach ($permissions as $permission)
                                        <label class="flex items-start gap-2 text-sm text-slate-700">
                                            <input
                                                type="checkbox"
                                                name="permissions[]"
                                                value="{{ $permission->name }}"
                                                class="mt-0.5 rounded border-slate-300 text-[#0B1F3A] focus:ring-[#C8A24A]"
                                                @checked(in_array($permission->name, $assignedPermissionNames, true))
                                                @disabled($locked)
                                            >
                                            <span>{{ $permission->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">No permissions have been created yet.</p>
                        @endforelse

                        @unless ($locked)
                            <div class="flex justify-end">
                                <button type="submit" class="rounded-md bg-[#0B1F3A] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#12345f]">
                                    Save permissions
                                </button>
                            </div>
                        @endunless
                    </form>
                </section>
            </div>
        @endif
    </div>
</x-app-layout>
