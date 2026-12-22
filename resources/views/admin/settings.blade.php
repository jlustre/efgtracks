<x-app-layout>
    @php
        $user = auth()->user();
    @endphp

    <div class="mx-auto max-w-7xl space-y-6">
        <x-admin-page-header
            title="Admin Settings"
            description="Review agency-level portal settings and open the administrative tools that control access, content, and system operations."
        />

        <div class="overflow-hidden rounded-lg border border-slate-200 bg-gradient-to-br from-white via-slate-50 to-[#F8F3E7] shadow-sm">
            <div class="grid gap-3 p-4 sm:grid-cols-2 xl:grid-cols-4">
                <x-tracker-stat-card label="Active users" :value="number_format($summary['active_users'])" subtitle="Portal accounts in use" theme="navy" />
                <x-tracker-stat-card label="Active teams" :value="number_format($summary['active_teams'])" subtitle="Teams currently active" theme="gold" />
                <x-tracker-stat-card label="Timezone" :value="$summary['timezone']" subtitle="Application timezone" theme="cyan" />
                <x-tracker-stat-card label="Locale" :value="$summary['locale']" subtitle="Default language" theme="emerald" />
            </div>
        </div>

        <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-4 py-3">
                <h2 class="text-sm font-semibold text-[#0B1F3A]">System configuration</h2>
                <p class="mt-1 text-xs text-slate-600">These values come from the application environment and are shown for review.</p>
            </div>
            <dl class="grid gap-4 p-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($system as $label => $value)
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</dt>
                        <dd class="mt-1 break-all text-sm font-semibold text-[#0B1F3A]">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @if ($user->hasAnyRole(['super-admin', 'admin', 'agency-owner']))
                @include('admin.dashboards.partials.destination-card', [
                    'href' => route('admin.users.index'),
                    'title' => 'User Management',
                    'description' => 'Change member role, rank, team, sponsor, status, and lifecycle access.',
                ])
            @endif
            @if ($user->can('manage roles'))
                @include('admin.dashboards.partials.destination-card', [
                    'href' => route('admin.roles.index'),
                    'title' => 'Roles & Permissions',
                    'description' => 'Review each portal role and choose the permissions it can use.',
                ])
            @endif
            @if ($user->hasAnyRole(['super-admin', 'admin']))
                @include('admin.dashboards.partials.destination-card', [
                    'href' => route('admin.management.index'),
                    'title' => 'All Setup Tables',
                    'description' => 'Open the operations tables for onboarding, licensing, events, and recognition.',
                ])
                @include('admin.dashboards.partials.destination-card', [
                    'href' => route('admin.management.resource.index', 'email-templates'),
                    'title' => 'Email Templates',
                    'description' => 'Edit transactional email copy, subjects, and activation status.',
                ])
                @include('admin.dashboards.partials.destination-card', [
                    'href' => route('admin.management.resource.index', 'daily-quotes'),
                    'title' => 'Daily Quote Management',
                    'description' => 'Maintain the quotes shown across the member portal.',
                ])
            @endif
            @if ($user->can('manage training'))
                @include('admin.dashboards.partials.destination-card', [
                    'href' => route('admin.training.index'),
                    'title' => 'Training Setup',
                    'description' => 'Build courses, lessons, and learning paths for the academy.',
                ])
            @endif
            @if ($user->can('manage CFM certification'))
                @include('admin.dashboards.partials.destination-card', [
                    'href' => route('admin.cfm.index'),
                    'title' => 'CFM Certification',
                    'description' => 'Review mentor readiness and the certification workflow.',
                ])
            @endif
            @include('admin.dashboards.partials.destination-card', [
                'href' => route('admin.checklists.index'),
                'title' => 'Checklists',
                'description' => 'Manage onboarding, licensing, FAP, CFM, and mentoring checklists.',
            ])
            @if ($user->hasRole('super-admin') && $user->can('view backups'))
                @include('admin.dashboards.partials.destination-card', [
                    'href' => route('admin.backups.index'),
                    'title' => 'Backup Operations',
                    'description' => 'Create, review, and restore platform backups.',
                ])
            @endif
        </div>
    </div>
</x-app-layout>
