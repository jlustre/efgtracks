<x-app-layout>
    <section class="space-y-6">
<<<<<<< HEAD
        <div class="relative overflow-hidden rounded-2xl bg-[#0B1F3A] px-6 py-8 text-white shadow-lg sm:px-10">
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-[#C8A24A]/20 blur-3xl"></div>
                <div class="absolute -bottom-32 left-1/3 h-80 w-80 rounded-full bg-white/5 blur-3xl"></div>
            </div>

            <div class="relative flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="inline-flex items-center gap-2 text-sm font-semibold uppercase tracking-wide text-[#C8A24A]">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 0 0-4.5 4.5V9H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2h-.5V5.5A4.5 4.5 0 0 0 10 1Zm3 8V5.5a3 3 0 1 0-6 0V9h6Z" clip-rule="evenodd" />
                        </svg>
                        Admin Management
                    </p>
                    <h1 class="mt-3 text-3xl font-bold tracking-tight">Control Center</h1>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-300">
                        Full platform oversight for users, roles, ranks, teams, training, CFM certification, and system settings.
                    </p>
                </div>
            </div>

            <div class="relative mt-8 grid gap-4 border-t border-white/10 pt-6 sm:grid-cols-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-white/10 text-[#C8A24A]">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M10 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm-7 9a7 7 0 1 1 14 0H3Z" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-2xl font-bold leading-none">{{ number_format($userStats['total']) }}</p>
                        <p class="mt-1 text-xs font-medium uppercase tracking-wide text-slate-300">Total Users</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-white/10 text-[#C8A24A]">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-2xl font-bold leading-none">{{ number_format($userStats['active']) }}</p>
                        <p class="mt-1 text-xs font-medium uppercase tracking-wide text-slate-300">Active Users</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-white/10 text-[#C8A24A]">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M10 2a.75.75 0 0 1 .75.75v.258a33.186 33.186 0 0 1 6.668.83.75.75 0 0 1-.336 1.461 31.28 31.28 0 0 0-1.103-.232l1.702 7.545a.75.75 0 0 1-.387.832A4.981 4.981 0 0 1 15 14c-.825 0-1.606-.2-2.294-.556a.75.75 0 0 1-.387-.832l1.77-7.849a31.743 31.743 0 0 0-3.339-.254v11.39c1.722.1 3.407.388 5.018.843a.75.75 0 0 1-.414 1.442 32.908 32.908 0 0 0-9.698 0 .75.75 0 0 1-.414-1.442 32.933 32.933 0 0 1 5.018-.843V4.509c-1.129.026-2.243.112-3.34.254l1.771 7.849a.75.75 0 0 1-.387.832A4.98 4.98 0 0 1 5 14a4.98 4.98 0 0 1-2.294-.556.75.75 0 0 1-.387-.832L4.02 5.067c-.37.07-.738.148-1.103.232a.75.75 0 0 1-.336-1.462 33.184 33.184 0 0 1 6.668-.829V2.75A.75.75 0 0 1 10 2Z" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-2xl font-bold leading-none">{{ number_format($userStats['new_this_week']) }}</p>
                        <p class="mt-1 text-xs font-medium uppercase tracking-wide text-slate-300">New This Week</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-white/10 text-[#C8A24A]">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.75 2a.75.75 0 0 1 .75.75V4h7V2.75a.75.75 0 0 1 1.5 0V4h.25A2.75 2.75 0 0 1 18 6.75v8.5A2.75 2.75 0 0 1 15.25 18H4.75A2.75 2.75 0 0 1 2 15.25v-8.5A2.75 2.75 0 0 1 4.75 4H5V2.75A.75.75 0 0 1 5.75 2Zm-1 7.5v5.75c0 .69.56 1.25 1.25 1.25h10.5c.69 0 1.25-.56 1.25-1.25V9.5h-13Z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-2xl font-bold leading-none">{{ number_format($userStats['new_this_month']) }}</p>
                        <p class="mt-1 text-xs font-medium uppercase tracking-wide text-slate-300">New This Month</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @if ($supportMetrics)
                <a href="{{ route('admin.support.index') }}" wire:navigate class="block transition hover:-translate-y-0.5">
                    <x-tracker-stat-card
                        label="Open Support Tickets"
                        :value="$supportMetrics['open_tickets'] ?? 0"
                        :subtitle="($supportMetrics['urgent_breaches'] ?? 0) . ' urgent breach(es) · ' . ($supportMetrics['at_risk'] ?? 0) . ' at risk'"
                        :badge="($supportMetrics['urgent_breaches'] ?? 0) > 0 ? 'Needs attention' : null"
                        theme="red"
                        class="h-full shadow-sm transition hover:shadow-lg"
                        reserve-bar-space
                    />
                </a>
            @endif

            @if (! is_null($pendingInvitations))
                <a href="{{ route('admin.invitation-requests.index') }}" wire:navigate class="block transition hover:-translate-y-0.5">
                    <x-tracker-stat-card
                        label="Pending Invitation Requests"
                        :value="$pendingInvitations"
                        subtitle="Awaiting review"
                        theme="amber"
                        class="h-full shadow-sm transition hover:shadow-lg"
                        reserve-bar-space
                    />
                </a>
            @endif

            @if ($cfmPending)
                <a href="{{ route('admin.cfm.index') }}" wire:navigate class="block transition hover:-translate-y-0.5">
                    <x-tracker-stat-card
                        label="Pending CFM Certifications"
                        :value="$cfmPending['certifications']"
                        :subtitle="$cfmPending['assignments'] . ' mentor assignment(s) pending'"
                        theme="violet"
                        class="h-full shadow-sm transition hover:shadow-lg"
                        reserve-bar-space
                    />
                </a>
            @endif

            @if ($backupHealth)
                <a href="{{ route('admin.backups.index') }}" wire:navigate class="block transition hover:-translate-y-0.5">
                    <x-tracker-stat-card
                        label="Backup Health"
                        :value="$backupHealth['total']"
                        :subtitle="$backupHealth['failed'] > 0 ? $backupHealth['failed'] . ' failed backup(s)' : ($backupHealth['last_successful'] ? 'Last success ' . $backupHealth['last_successful']->completed_at?->diffForHumans() : 'No successful backups yet')"
                        :badge="$backupHealth['failed'] > 0 ? 'Action needed' : 'Healthy'"
                        :theme="$backupHealth['failed'] > 0 ? 'red' : 'emerald'"
                        class="h-full shadow-sm transition hover:shadow-lg"
                        reserve-bar-space
                    />
                </a>
            @endif
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-[#0B1F3A]">Recently Registered Members</h2>
                    <a href="{{ route('admin.users.index') }}" wire:navigate class="text-sm font-semibold text-[#C8A24A] hover:underline">View all</a>
                </div>

                <div class="mt-4 divide-y divide-slate-100">
                    @forelse ($recentUsers as $recentUser)
                        <div class="flex items-center justify-between gap-4 py-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <x-user-avatar :user="$recentUser" size="sm" class="shrink-0" />
                                <div class="min-w-0">
                                    <p class="truncate font-semibold text-[#0B1F3A]">{{ $recentUser->name }}</p>
                                    <p class="truncate text-xs text-slate-500">{{ $recentUser->email }}</p>
                                </div>
                            </div>
                            <div class="flex shrink-0 flex-col items-end gap-1">
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600">
                                    {{ $recentUser->roles->pluck('name')->first() ?? 'No role' }}
                                </span>
                                <span class="text-xs text-slate-400">{{ $recentUser->created_at?->diffForHumans() }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="py-6 text-center text-sm text-slate-500">No members registered yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-semibold text-[#0B1F3A]">Role Distribution</h2>

                <div class="mt-4 space-y-3">
                    @forelse ($roleDistribution as $role)
                        <div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="font-medium text-slate-700">{{ \Illuminate\Support\Str::headline($role->name) }}</span>
                                <span class="font-semibold text-[#0B1F3A]">{{ $role->users_count }}</span>
                            </div>
                            <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-[#C8A24A]" style="width: {{ $userStats['total'] > 0 ? min(100, round($role->users_count / $userStats['total'] * 100)) : 0 }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No roles assigned yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="space-y-5">
            @foreach ($toolGroups as $groupLabel => $items)
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-[#C8A24A]">{{ $groupLabel }}</h2>
                    <div class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($items as $item)
                            <a href="{{ route($item['route'], $item['params']) }}" wire:navigate class="group rounded-lg border border-slate-200 p-4 transition hover:border-[#C8A24A] hover:shadow-sm">
                                <div class="flex items-center justify-between text-sm font-semibold text-[#0B1F3A]">
                                    {{ $item['label'] }}
                                    <svg class="h-4 w-4 text-slate-300 transition group-hover:text-[#C8A24A]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L11.168 10 7.23 6.29a.75.75 0 1 1 1.04-1.08l4.5 4.25a.75.75 0 0 1 0 1.08l-4.5 4.25a.75.75 0 0 1-1.06-.02Z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <p class="mt-1.5 text-xs leading-5 text-slate-500">{{ $item['description'] }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
=======
        <x-admin.page-hero
            eyebrow="Admin Management"
            title="Super Admin Control Center"
            description="Full platform oversight for users, roles, ranks, teams, training, CFM certification, and system settings."
        />

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <x-admin.nav-tile
                :href="route('admin.management.index')"
                title="Admin Management"
                description="CRUD access for ranks, teams, onboarding, licensing, content, events, badges, and templates."
                icon="grid"
            />
            <x-admin.nav-tile
                :href="route('admin.users.index')"
                title="User Management"
                description="Change roles, rank, team, status, and sponsorship details."
                icon="users"
            />
            <x-admin.nav-tile
                :href="route('admin.roles.index')"
                title="Roles & Permissions"
                description="Manage role-based access across the portal."
                icon="shield"
            />
            <x-admin.nav-tile
                :href="route('admin.ranks.index')"
                title="Ranks & Teams"
                description="Adjust FA defaults, rank paths, and team placement."
                icon="rank"
            />
            <x-admin.nav-tile
                :href="route('admin.management.resource.index', 'email-templates')"
                title="Email Templates"
                description="Edit transactional email copy, subjects, and activation status."
                icon="mail"
            />
>>>>>>> 6d44bde17890da0c59d196094a9e755232e16822
        </div>
    </section>
</x-app-layout>
