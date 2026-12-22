<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6">
        <x-admin-page-header
            title="Roles & Permissions"
            description="Review each portal role and choose the permissions it can use."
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

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($roles as $role)
                <a
                    href="{{ route('admin.roles.index', ['role' => $role->name]) }}"
                    class="rounded-xl border p-5 shadow-sm transition {{ $selectedRole->is($role) ? 'border-[#C8A24A] bg-[#FFF9EA]' : 'border-slate-200 bg-white hover:border-[#C8A24A]/40 hover:bg-[#FFF9EA]' }}"
                >
                    <div class="flex items-start justify-between gap-3">
                        <h2 class="text-base font-semibold text-[#0B1F3A]">{{ str($role->name)->replace('-', ' ')->title() }}</h2>
                        @if (in_array($role->name, ['super-admin', 'system'], true))
                            <span class="rounded-full bg-[#0B1F3A] px-2 py-1 text-xs font-semibold text-white">Locked</span>
                        @endif
                    </div>
                    <p class="mt-2 text-sm text-slate-600">{{ $role->permissions_count }} permissions · {{ $role->users_count }} {{ str('user')->plural($role->users_count) }}</p>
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

                @foreach ($permissionGroups as $group => $permissions)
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
                @endforeach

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
</x-app-layout>
