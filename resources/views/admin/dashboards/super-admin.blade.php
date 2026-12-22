<x-app-layout>
    @php
        $user = auth()->user();
        $groups = [
            [
                'title' => 'People and access',
                'cards' => [
                    [
                        'title' => 'User Management',
                        'description' => 'Change roles, rank, team, status, and sponsorship details.',
                        'href' => route('admin.users.index'),
                        'show' => $user->hasAnyRole(['super-admin', 'admin', 'agency-owner']),
                    ],
                    [
                        'title' => 'Roles & Permissions',
                        'description' => 'Manage role-based access across the portal.',
                        'href' => route('admin.roles.index'),
                        'show' => $user->can('manage roles'),
                    ],
                    [
                        'title' => 'Ranks',
                        'description' => 'Adjust rank paths, codes, and advancement order.',
                        'href' => route('admin.management.resource.index', 'ranks'),
                        'show' => $user->hasAnyRole(['super-admin', 'admin']),
                    ],
                    [
                        'title' => 'Teams',
                        'description' => 'Review team placement, leaders, and active status.',
                        'href' => route('admin.management.resource.index', 'teams'),
                        'show' => $user->hasAnyRole(['super-admin', 'admin']),
                    ],
                ],
            ],
            [
                'title' => 'Operations',
                'cards' => [
                    [
                        'title' => 'Support Queue',
                        'description' => 'Monitor ticket queues, SLA risk, and the enhancement wishlist.',
                        'href' => route('admin.support.index'),
                        'show' => $user->can('view all support tickets'),
                    ],
                    [
                        'title' => 'Checklists',
                        'description' => 'Manage onboarding, licensing, FAP, CFM, and mentoring checklists.',
                        'href' => route('admin.checklists.index'),
                        'show' => $user->hasAnyRole(['super-admin', 'admin', 'agency-owner', 'team-leader', 'certified-field-mentor', 'trainer']),
                    ],
                    [
                        'title' => 'CRM Pipelines & Stages',
                        'description' => 'Configure prospect and recruiting funnel stages.',
                        'href' => route('admin.crm.pipelines'),
                        'show' => $user->can('manage crm funnels'),
                    ],
                    [
                        'title' => 'Training Setup',
                        'description' => 'Build courses, lessons, and learning paths for the academy.',
                        'href' => route('admin.training.index'),
                        'show' => $user->can('manage training'),
                    ],
                    [
                        'title' => 'CFM Certification',
                        'description' => 'Review mentor readiness and the certification workflow.',
                        'href' => route('admin.cfm.index'),
                        'show' => $user->can('manage CFM certification'),
                    ],
                ],
            ],
            [
                'title' => 'Content and setup',
                'cards' => [
                    [
                        'title' => 'All Setup Tables',
                        'description' => 'Open the operations tables for onboarding, licensing, events, and recognition.',
                        'href' => route('admin.management.index'),
                        'show' => $user->hasAnyRole(['super-admin', 'admin']),
                    ],
                    [
                        'title' => 'Email Templates',
                        'description' => 'Edit transactional email copy, subjects, and activation status.',
                        'href' => route('admin.management.resource.index', 'email-templates'),
                        'show' => $user->hasAnyRole(['super-admin', 'admin']),
                    ],
                    [
                        'title' => 'Daily Quote Management',
                        'description' => 'Maintain the quotes shown across the member portal.',
                        'href' => route('admin.management.resource.index', 'daily-quotes'),
                        'show' => $user->hasAnyRole(['super-admin', 'admin']),
                    ],
                    [
                        'title' => 'Calendar Events',
                        'description' => 'Manage scheduled events, categories, and event types.',
                        'href' => route('admin.management.resource.index', 'calendar-events'),
                        'show' => $user->hasAnyRole(['super-admin', 'admin', 'agency-owner']),
                    ],
                ],
            ],
            [
                'title' => 'System',
                'cards' => [
                    [
                        'title' => 'Backup Operations',
                        'description' => 'Create, review, and restore platform backups.',
                        'href' => route('admin.backups.index'),
                        'show' => $user->hasRole('super-admin') && $user->can('view backups'),
                    ],
                    [
                        'title' => 'Admin Settings',
                        'description' => 'Open administrative settings for the portal.',
                        'href' => route('admin.settings'),
                        'show' => $user->hasAnyRole(['super-admin', 'admin', 'agency-owner']),
                    ],
                ],
            ],
        ];
    @endphp

    <div class="mx-auto max-w-7xl space-y-6">
        @include('admin.dashboards.partials.page-header', [
            'title' => 'Super Admin Control Center',
            'description' => 'Full platform oversight for users, roles, ranks, teams, training, CFM certification, and system settings.',
            'actions' => '<a href="'.e(route('admin.users.create')).'" class="inline-flex items-center justify-center rounded-md border border-[#C8A24A] bg-[#C8A24A] px-4 py-2 text-sm font-semibold text-[#0B1F3A] transition hover:bg-[#D8B75F]">Add User</a>'
                .'<a href="'.e(route('admin.management.index')).'" class="inline-flex items-center justify-center rounded-md border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/15">All Setup Tables</a>',
        ])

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

        @foreach ($groups as $group)
            @php($cards = collect($group['cards'])->where('show', true))
            @if ($cards->isNotEmpty())
                <section class="space-y-3">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-[#0B1F3A]">{{ $group['title'] }}</h2>
                    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($cards as $card)
                            @include('admin.dashboards.partials.destination-card', $card)
                        @endforeach
                    </div>
                </section>
            @endif
        @endforeach
    </div>
</x-app-layout>
