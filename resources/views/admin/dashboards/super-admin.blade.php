<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6">
        <x-admin-page-header
            title="Admin Dashboard"
            description="Full platform oversight for users, roles, ranks, teams, training, CFM certification, and system settings."
        />

        <div class="overflow-hidden rounded-lg border border-slate-200 bg-gradient-to-br from-white via-slate-50 to-[#F8F3E7] shadow-sm">
            <div class="grid gap-3 p-4 sm:grid-cols-2 xl:grid-cols-4">
                <x-tracker-stat-card label="Active users" :value="number_format($metrics['active_users'])" subtitle="Portal accounts in use" theme="navy" />
                <x-tracker-stat-card label="Active teams" :value="number_format($metrics['teams'])" subtitle="Teams currently active" theme="gold" />
                <x-tracker-stat-card label="Active ranks" :value="number_format($metrics['ranks'])" subtitle="Ranks on the advancement path" theme="cyan" />
                @if (! is_null($metrics['open_tickets']))
                    <x-tracker-stat-card label="Open tickets" :value="number_format($metrics['open_tickets'])" subtitle="Support queue still open" theme="amber" />
                @endif
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @include('admin.dashboards.partials.destination-card', [
                'href' => route('admin.management.index'),
                'title' => 'Admin Management',
                'description' => 'CRUD access for ranks, teams, onboarding, licensing, content, events, badges, and templates.',
            ])
            @include('admin.dashboards.partials.destination-card', [
                'href' => route('admin.users.index'),
                'title' => 'User Management',
                'description' => 'Change roles, rank, team, status, and sponsorship details.',
            ])
            @include('admin.dashboards.partials.destination-card', [
                'href' => route('admin.roles.index'),
                'title' => 'Roles & Permissions',
                'description' => 'Manage role-based access across the portal.',
            ])
            @include('admin.dashboards.partials.destination-card', [
                'href' => route('admin.ranks.index'),
                'title' => 'Ranks & Teams',
                'description' => 'Adjust FA defaults, rank paths, and team placement.',
            ])
            @include('admin.dashboards.partials.destination-card', [
                'href' => route('admin.management.resource.index', 'email-templates'),
                'title' => 'Email Templates',
                'description' => 'Edit transactional email copy, subjects, and activation status.',
            ])
        </div>
    </div>
</x-app-layout>
