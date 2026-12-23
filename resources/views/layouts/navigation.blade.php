@php
    $childLinkClass = fn (bool $active) => 'efg-sidebar-child-link flex items-center gap-2 rounded-md px-3 py-2 text-sm font-medium transition '.($active
        ? 'bg-white text-[#0B1F3A]'
        : 'text-slate-300 hover:bg-white/10 hover:text-white');

    $sidebarIcon = function (string $label): string {
        return match ($label) {
            'My Dashboard', 'Admin Dashboard' => 'home',
            'My Profile' => 'user',
            'My Tasks', 'Tasks' => 'check',
            'My Invites' => 'user-plus',
            'My Daily Activities' => 'clipboard',
            'My Messages' => 'chat',
            'My Calendar', 'Calendar Events', 'Bookings', 'Appointments', 'Events' => 'calendar',
            'My Appointments', 'Mentor Scheduling' => 'clock',
            'Overview', 'CRM Dashboard', 'Summary', 'Analytics & Goals', 'CFM Effectiveness', 'Production Dashboard', 'Reports & Analytics' => 'chart',
            'All Expenses' => 'receipt',
            'Transactions & Reconciliation' => 'arrows',
            'Receipts & Documents', 'Documents', 'FNA Management' => 'document',
            'Vendors' => 'building',
            'Payment Accounts' => 'card',
            'Expense Categories', 'Calendar Event Types', 'Booking Event Types', 'Task Categories' => 'tag',
            'Mileage Tracker' => 'map',
            'Recurring Expenses' => 'refresh',
            'Bills & Payments', 'Income & Profitability' => 'banknotes',
            'Reimbursements' => 'undo',
            'Tax Center' => 'calculator',
            'Budgets' => 'wallet',
            'Settings', 'Admin Settings' => 'cog',
            'My Onboarding' => 'flag',
            'Field Apprenticeship', 'CFM Training', 'Training Center', 'Training Setup', 'CFM Portal' => 'academic',
            'Licensing Tracker', 'Profile Completion Fields' => 'id',
            'Compliance & Renewals' => 'shield',
            'Assessments' => 'clipboard-check',
            'Rank Advancement', 'Ranks' => 'arrow-up',
            'Goals & Performance' => 'target',
            'Library Home' => 'library',
            'Videos' => 'play',
            'Recorded Webinars' => 'video',
            'Links', 'Booking Links' => 'link',
            'Consultant Tracker', 'My Directs', 'Teams' => 'user-group',
            'Leads & Prospects', 'Sales Funnel', 'Recruiting Funnel', 'Onboarding Funnel', 'FAP Funnel', 'Licensing Funnel', 'Compliance Pipeline', 'Contracting Pipeline', 'CRM Pipelines & Stages', 'Sales Pipeline', 'Recruiting Pipeline' => 'funnel',
            'Pipelines & Stages' => 'squares',
            'Prospects', 'All Downlines', 'User Management', 'My Trainees' => 'users',
            'Follow-Up Center' => 'phone',
            'Activity Logs' => 'list',
            'Access Manager', 'Roles & Permissions' => 'key',
            'AI Coach' => 'sparkles',
            'Import Prospects' => 'upload',
            'Downline Dashboard' => 'users',
            'Genealogy Tree' => 'share',
            'Hierarchy Table', 'All Setup Tables' => 'table',
            'CFM Management' => 'briefcase',
            'Notifications' => 'bell',
            'Help & Support' => 'lifebuoy',
            'Communication Hub', 'Leadership Desk' => 'megaphone',
            'Campaigns' => 'envelope',
            'Recognition', 'CFM Certification' => 'star',
            'Support Queue' => 'inbox',
            'Task Assignments', 'Checklists' => 'clipboard-check',
            'Calendar Categories' => 'folder',
            'Email Templates' => 'envelope',
            'Email Template Tokens' => 'code',
            'Daily Quote Management' => 'chat',
            'Backup Operations' => 'archive',
            default => 'dot',
        };
    };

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
        if (isset($item['active_resources'])
            && request()->routeIs('admin.management.*')
            && in_array(request()->route('resource'), $item['active_resources'], true)) {
            return true;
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

    $groups = [
        [
            'label' => 'My Workspace',
            'active' => ['dashboard', 'profile.*', 'tasks.*', 'invites.*', 'daily-activities.*', 'messages.*', 'calendar.*', 'bookings.my', 'bookings.calendar'],
            'items' => [
                ['label' => 'My Dashboard', 'route' => 'dashboard'],
                ['label' => 'My Profile', 'route' => 'profile.edit', 'active' => ['profile.*']],
                ['label' => 'My Tasks', 'route' => 'tasks.index', 'active' => ['tasks.*']],
                [
                    'label' => 'My Invites',
                    'route' => 'invites.index',
                    'roles' => ['member', 'agency-owner', 'team-leader', 'certified-field-mentor'],
                    'active' => ['invites.*'],
                ],
                ['label' => 'My Daily Activities', 'route' => 'daily-activities.index', 'active' => ['daily-activities.*']],
                ['label' => 'My Messages', 'route' => 'messages.index', 'permissions' => ['view conversations'], 'active' => ['messages.*']],
                ['label' => 'My Calendar', 'route' => 'calendar.index', 'active' => ['calendar.*']],
                ['label' => 'My Appointments', 'route' => 'bookings.my', 'permissions' => ['view own bookings'], 'active' => ['bookings.my', 'bookings.calendar', 'bookings.dashboard', 'bookings.availability', 'bookings.event-types', 'bookings.links', 'bookings.requests', 'bookings.settings']],
            ],
        ],
        [
            'label' => 'Business Finance',
            'active' => ['finance.*'],
            'items' => [
                ['label' => 'Overview', 'route' => 'finance.dashboard', 'permissions' => ['finance.dashboard.view'], 'active' => ['finance.dashboard'], 'full_reload' => true],
                ['label' => 'All Expenses', 'route' => 'finance.expenses.index', 'permissions' => ['finance.expenses.view'], 'active' => ['finance.expenses.*'], 'full_reload' => true],
                ['label' => 'Transactions & Reconciliation', 'route' => 'finance.transactions.index', 'permissions' => ['finance.transactions.import'], 'active' => ['finance.transactions.*'], 'full_reload' => true],
                ['label' => 'Receipts & Documents', 'route' => 'finance.receipts.index', 'permissions' => ['finance.receipts.manage'], 'active' => ['finance.receipts.*'], 'full_reload' => true],
                ['label' => 'Vendors', 'route' => 'finance.vendors.index', 'permissions' => ['finance.expenses.view'], 'active' => ['finance.vendors.*'], 'full_reload' => true],
                ['label' => 'Payment Accounts', 'route' => 'finance.accounts.index', 'permissions' => ['finance.accounts.manage'], 'active' => ['finance.accounts.*'], 'full_reload' => true],
                ['label' => 'Expense Categories', 'route' => 'finance.categories.index', 'permissions' => ['finance.settings.manage'], 'active' => ['finance.categories.*'], 'full_reload' => true],
                ['label' => 'Mileage Tracker', 'route' => 'finance.mileage.index', 'permissions' => ['finance.expenses.create'], 'active' => ['finance.mileage.*'], 'full_reload' => true],
                ['label' => 'Recurring Expenses', 'route' => 'finance.recurring.index', 'permissions' => ['finance.expenses.create'], 'active' => ['finance.recurring.*'], 'full_reload' => true],
                ['label' => 'Bills & Payments', 'route' => 'finance.bills.index', 'permissions' => ['finance.expenses.create'], 'active' => ['finance.bills.*'], 'full_reload' => true],
                ['label' => 'Reimbursements', 'route' => 'finance.reimbursements.index', 'permissions' => ['finance.expenses.view'], 'active' => ['finance.reimbursements.*'], 'full_reload' => true],
                ['label' => 'Income & Profitability', 'route' => 'finance.income.index', 'permissions' => ['finance.income.manage'], 'active' => ['finance.income.*'], 'full_reload' => true],
                ['label' => 'Tax Center', 'route' => 'finance.tax.index', 'permissions' => ['finance.tax.review'], 'active' => ['finance.tax.*'], 'full_reload' => true],
                ['label' => 'Reports & Analytics', 'route' => 'finance.reports.index', 'permissions' => ['finance.reports.view'], 'active' => ['finance.reports.*'], 'full_reload' => true],
                ['label' => 'Budgets', 'route' => 'finance.budgets.index', 'permissions' => ['finance.budgets.manage'], 'active' => ['finance.budgets.*'], 'full_reload' => true],
                ['label' => 'Settings', 'route' => 'finance.settings', 'permissions' => ['finance.settings.manage'], 'active' => ['finance.settings'], 'full_reload' => true],
            ],
        ],
        [
            'label' => 'My Progress',
            'active' => ['onboarding.*', 'apprenticeship.*', 'licensing.*', 'compliance.*', 'assessments.*', 'rank-advancement.*', 'cfm-training.*', 'goals.*', 'team.production'],
            'items' => [
                ['label' => 'My Onboarding', 'route' => 'onboarding.index', 'active' => ['onboarding.*']],
                ['label' => 'Field Apprenticeship', 'route' => 'apprenticeship.index', 'active' => ['apprenticeship.*']],
                ['label' => 'Licensing Tracker', 'route' => 'licensing.index', 'active' => ['licensing.*']],
                ['label' => 'Compliance & Renewals', 'route' => 'compliance.index', 'active' => ['compliance.*']],
                ['label' => 'Assessments', 'route' => 'assessments.index', 'active' => ['assessments.*']],
                ['label' => 'Rank Advancement', 'route' => 'rank-advancement.index', 'active' => ['rank-advancement.*']],
                ['label' => 'CFM Training', 'route' => 'cfm-training.index', 'active' => ['cfm-training.*']],
                ['label' => 'Goals & Performance', 'route' => 'goals.index', 'permissions' => ['manage goals'], 'active' => ['goals.*']],
                ['label' => 'Production Dashboard', 'route' => 'team.production', 'active' => ['team.production']],
            ],
        ],
        [
            'label' => 'Learning & Resources',
            'active' => ['training.*', 'resources.*'],
            'items' => [
                ['label' => 'Training Center', 'route' => 'training.index', 'active' => ['training.*']],
                ['label' => 'Library Home', 'route' => 'resources.index', 'active' => ['resources.index']],
                ['label' => 'Documents', 'route' => 'resources.documents', 'active' => ['resources.documents']],
                ['label' => 'Videos', 'route' => 'resources.videos', 'active' => ['resources.videos']],
                ['label' => 'Recorded Webinars', 'route' => 'resources.recorded-webinars', 'active' => ['resources.recorded-webinars']],
                ['label' => 'Links', 'route' => 'resources.links', 'active' => ['resources.links', 'resources.zoom-links']],
            ],
        ],
        [
            'label' => 'CRM Funnel System',
            'active' => ['crm.*'],
            'items' => [
                ['label' => 'CRM Dashboard', 'route' => 'crm.index', 'permissions' => ['view crm funnels'], 'active' => ['crm.index']],
                ['label' => 'Consultant Tracker', 'route' => 'crm.consultants', 'permissions' => ['view crm funnels'], 'active' => ['crm.consultants']],
                ['label' => 'Leads & Prospects', 'route' => 'crm.funnels.show', 'params' => ['lead-prospect'], 'permissions' => ['view crm funnels'], 'active' => ['crm.funnels.show'], 'active_params' => ['pipeline' => 'lead-prospect']],
                ['label' => 'Sales Funnel', 'route' => 'crm.funnels.show', 'params' => ['sales'], 'permissions' => ['view crm funnels'], 'active' => ['crm.funnels.show'], 'active_params' => ['pipeline' => 'sales']],
                ['label' => 'Recruiting Funnel', 'route' => 'crm.funnels.show', 'params' => ['recruiting'], 'permissions' => ['view crm funnels'], 'active' => ['crm.funnels.show'], 'active_params' => ['pipeline' => 'recruiting']],
                ['label' => 'Onboarding Funnel', 'route' => 'crm.funnels.show', 'params' => ['onboarding'], 'permissions' => ['view crm funnels'], 'active' => ['crm.funnels.show'], 'active_params' => ['pipeline' => 'onboarding']],
                ['label' => 'FAP Funnel', 'route' => 'crm.funnels.show', 'params' => ['fap'], 'permissions' => ['view crm funnels'], 'active' => ['crm.funnels.show'], 'active_params' => ['pipeline' => 'fap']],
                ['label' => 'Licensing Funnel', 'route' => 'crm.funnels.show', 'params' => ['licensing'], 'permissions' => ['view crm funnels'], 'active' => ['crm.funnels.show'], 'active_params' => ['pipeline' => 'licensing']],
                ['label' => 'Compliance Pipeline', 'route' => 'crm.funnels.show', 'params' => ['compliance'], 'permissions' => ['view crm funnels'], 'active' => ['crm.funnels.show'], 'active_params' => ['pipeline' => 'compliance']],
                ['label' => 'Contracting Pipeline', 'route' => 'crm.funnels.show', 'params' => ['contracting'], 'permissions' => ['view crm funnels'], 'active' => ['crm.funnels.show'], 'active_params' => ['pipeline' => 'contracting']],
                ['label' => 'Pipelines & Stages', 'route' => 'crm.pipelines.compare', 'permissions' => ['view crm funnels'], 'active' => ['crm.pipelines.compare']],
            ],
        ],
        [
            'label' => 'Prospect Management',
            'active' => ['team.prospects*', 'team.recruiting.*', 'team.fna.*'],
            'items' => [
                ['label' => 'Summary', 'route' => 'team.prospects', 'permissions' => ['manage prospects'], 'active' => ['team.prospects']],
                ['label' => 'Prospects', 'route' => 'team.prospects.screen', 'params' => ['prospects'], 'permissions' => ['manage prospects'], 'active' => ['team.prospects.screen'], 'active_params' => ['screen' => 'prospects']],
                ['label' => 'Follow-Up Center', 'route' => 'team.prospects.follow-ups', 'permissions' => ['manage prospects'], 'active' => ['team.prospects.follow-ups']],
                ['label' => 'Activity Logs', 'route' => 'team.prospects.screen', 'params' => ['activity-logs'], 'permissions' => ['manage prospects'], 'active' => ['team.prospects.screen'], 'active_params' => ['screen' => 'activity-logs']],
                ['label' => 'Recruiting Pipeline', 'route' => 'team.recruiting.index', 'permissions' => ['manage prospects'], 'active' => ['team.recruiting.*']],
                ['label' => 'Sales Pipeline', 'route' => 'team.prospects.pipeline', 'permissions' => ['manage prospects'], 'active' => ['team.prospects.pipeline']],
                ['label' => 'Appointments', 'route' => 'team.prospects.appointments', 'permissions' => ['manage prospects'], 'active' => ['team.prospects.appointments']],
                ['label' => 'FNA Management', 'route' => 'team.fna.dashboard', 'permissions' => ['manage fna records'], 'active' => ['team.fna.*']],
                ['label' => 'Access Manager', 'route' => 'team.prospects.access-manager', 'permissions' => ['manage prospects'], 'active' => ['team.prospects.access-manager']],
                ['label' => 'Analytics & Goals', 'route' => 'team.prospects.analytics', 'permissions' => ['manage prospects'], 'active' => ['team.prospects.analytics']],
                ['label' => 'AI Coach', 'route' => 'team.prospects.ai-coach', 'permissions' => ['manage prospects'], 'active' => ['team.prospects.ai-coach']],
                ['label' => 'Import Prospects', 'route' => 'team.prospects.import', 'permissions' => ['import prospects'], 'active' => ['team.prospects.import']],
            ],
        ],
        [
            'label' => 'My Team',
            'active' => ['team.index', 'team.tree', 'team.hierarchy', 'team.directs', 'team.downlines'],
            'items' => [
                ['label' => 'Downline Dashboard', 'route' => 'team.index', 'permissions' => ['view own team'], 'active' => ['team.index']],
                ['label' => 'My Directs', 'route' => 'team.directs', 'permissions' => ['view own team'], 'active' => ['team.directs']],
                ['label' => 'All Downlines', 'route' => 'team.downlines', 'permissions' => ['view team table'], 'active' => ['team.downlines']],
                ['label' => 'Genealogy Tree', 'route' => 'team.tree', 'permissions' => ['view team tree'], 'active' => ['team.tree']],
                ['label' => 'Hierarchy Table', 'route' => 'team.hierarchy', 'permissions' => ['view team tree'], 'active' => ['team.hierarchy']],
            ],
        ],
        [
            'label' => 'Mentoring & CFM',
            'active' => ['team.cfms*', 'cfm.portal*', 'cfm.effectiveness.*', 'team.trainees', 'bookings.dashboard', 'bookings.availability', 'bookings.event-types', 'bookings.links', 'bookings.requests', 'bookings.settings'],
            'items' => [
                ['label' => 'CFM Portal', 'route' => 'cfm.portal', 'access' => 'canAccessCfmPortal', 'active' => ['cfm.portal*']],
                ['label' => 'CFM Management', 'route' => 'team.cfms', 'access' => 'canAccessCfmManagement', 'active' => ['team.cfms*']],
                ['label' => 'CFM Effectiveness', 'route' => 'cfm.effectiveness.index', 'permissions' => ['view CFM effectiveness'], 'active' => ['cfm.effectiveness.*']],
                ['label' => 'My Trainees', 'route' => 'team.trainees', 'permissions' => ['view team'], 'active' => ['team.trainees']],
                ['label' => 'Mentor Scheduling', 'route' => 'bookings.dashboard', 'permissions' => ['view booking dashboard'], 'active' => ['bookings.dashboard', 'bookings.availability', 'bookings.event-types', 'bookings.links', 'bookings.requests', 'bookings.settings']],
            ],
        ],
        [
            'label' => 'Communications',
            'active' => ['support.*', 'communications.*', 'notifications.*', 'events.*'],
            'items' => [
                ['label' => 'Notifications', 'route' => 'notifications.index', 'active' => ['notifications.*']],
                ['label' => 'Help & Support', 'route' => 'support.index', 'permissions' => ['submit support ticket'], 'active' => ['support.*']],
                ['label' => 'Communication Hub', 'route' => 'communications.index', 'active' => ['communications.index']],
                ['label' => 'Leadership Desk', 'route' => 'communications.leadership', 'active' => ['communications.leadership']],
                ['label' => 'Campaigns', 'route' => 'communications.campaigns.index', 'active' => ['communications.campaigns.*']],
                ['label' => 'Recognition', 'route' => 'communications.recognition', 'active' => ['communications.recognition']],
                ['label' => 'Events', 'route' => 'events.index', 'active' => ['events.*']],
            ],
        ],
        [
            'label' => 'Admin Management',
            'active' => ['admin.*'],
            'items' => [
                ['label' => 'Admin Dashboard', 'route' => 'admin.index', 'active' => ['admin.index'], 'roles' => ['super-admin', 'admin', 'agency-owner', 'team-leader', 'certified-field-mentor', 'trainer']],
                ['label' => 'CRM Pipelines & Stages', 'route' => 'admin.crm.pipelines', 'permissions' => ['manage crm funnels'], 'active' => ['admin.crm.*']],
                ['label' => 'Support Queue', 'route' => 'admin.support.index', 'permissions' => ['view all support tickets'], 'active' => ['admin.support.*']],
                ['label' => 'User Management', 'route' => 'admin.users.index', 'active' => ['admin.users.*'], 'roles' => ['super-admin', 'admin', 'agency-owner']],
                ['label' => 'Roles & Permissions', 'route' => 'admin.roles.index', 'permissions' => ['manage roles']],
                ['label' => 'Teams', 'route' => 'admin.management.resource.index', 'params' => ['teams'], 'active_resource' => 'teams', 'roles' => ['super-admin', 'admin']],
                ['label' => 'Ranks', 'route' => 'admin.management.resource.index', 'params' => ['ranks'], 'active_resource' => 'ranks', 'roles' => ['super-admin', 'admin']],
                ['label' => 'Profile Completion Fields', 'route' => 'admin.management.resource.index', 'params' => ['profile-completion-fields'], 'active_resource' => 'profile-completion-fields', 'roles' => ['super-admin', 'admin']],
                ['label' => 'Task Categories', 'route' => 'admin.management.resource.index', 'params' => ['task-categories'], 'active_resource' => 'task-categories', 'roles' => ['super-admin', 'admin']],
                ['label' => 'Tasks', 'route' => 'admin.management.resource.index', 'params' => ['tasks'], 'active_resource' => 'tasks', 'roles' => ['super-admin', 'admin']],
                ['label' => 'Task Assignments', 'route' => 'admin.management.resource.index', 'params' => ['task-users'], 'active_resource' => 'task-users', 'roles' => ['super-admin', 'admin']],
                ['label' => 'Checklists', 'route' => 'admin.checklists.index', 'active' => ['admin.checklists.*'], 'active_resources' => ['checklist-types', 'checklist-instructions', 'checklists'], 'roles' => ['super-admin', 'admin', 'agency-owner', 'team-leader', 'certified-field-mentor', 'trainer']],
                ['label' => 'Calendar Categories', 'route' => 'admin.management.resource.index', 'params' => ['calendar-categories'], 'active_resource' => 'calendar-categories', 'roles' => ['super-admin', 'admin', 'agency-owner']],
                ['label' => 'Calendar Event Types', 'route' => 'admin.management.resource.index', 'params' => ['calendar-event-types'], 'active_resource' => 'calendar-event-types', 'roles' => ['super-admin', 'admin', 'agency-owner']],
                ['label' => 'Calendar Events', 'route' => 'admin.management.resource.index', 'params' => ['calendar-events'], 'active_resource' => 'calendar-events', 'roles' => ['super-admin', 'admin', 'agency-owner']],
                ['label' => 'Booking Event Types', 'route' => 'admin.management.resource.index', 'params' => ['booking-event-types'], 'active_resource' => 'booking-event-types', 'roles' => ['super-admin', 'admin', 'agency-owner']],
                ['label' => 'Booking Links', 'route' => 'admin.management.resource.index', 'params' => ['booking-links'], 'active_resource' => 'booking-links', 'roles' => ['super-admin', 'admin', 'agency-owner']],
                ['label' => 'Bookings', 'route' => 'admin.management.resource.index', 'params' => ['bookings'], 'active_resource' => 'bookings', 'roles' => ['super-admin', 'admin', 'agency-owner']],
                ['label' => 'Email Templates', 'route' => 'admin.management.resource.index', 'params' => ['email-templates'], 'active_resource' => 'email-templates', 'roles' => ['super-admin', 'admin']],
                ['label' => 'Email Template Tokens', 'route' => 'admin.management.resource.index', 'params' => ['email-template-tokens'], 'active_resource' => 'email-template-tokens', 'roles' => ['super-admin', 'admin']],
                ['label' => 'Daily Quote Management', 'route' => 'admin.management.resource.index', 'params' => ['daily-quotes'], 'active_resource' => 'daily-quotes', 'roles' => ['super-admin', 'admin']],
                ['label' => 'Training Setup', 'route' => 'admin.training.index', 'active' => ['admin.training.*'], 'permissions' => ['manage training']],
                ['label' => 'CFM Certification', 'route' => 'admin.cfm.index', 'permissions' => ['manage CFM certification']],
                ['label' => 'All Setup Tables', 'route' => 'admin.management.index', 'active' => ['admin.management.index'], 'roles' => ['super-admin', 'admin']],
                ['label' => 'Backup Operations', 'route' => 'admin.backups.index', 'active' => ['admin.backups.*'], 'roles' => ['super-admin'], 'permissions' => ['view backups']],
                ['label' => 'Admin Settings', 'route' => 'admin.settings', 'roles' => ['super-admin', 'admin', 'agency-owner']],
            ],
        ],
    ];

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
                    <x-sidebar-menu-icon :name="$sidebarIcon($item['label'])" />
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </div>
    @endforeach

    @auth
        <form method="POST" action="{{ route('logout') }}" class="pt-4">
            @csrf
            <button type="submit" class="flex w-full items-center gap-2 rounded-md px-3 py-2 text-left text-sm font-medium text-slate-300 transition hover:bg-white/10 hover:text-white">
                <x-sidebar-menu-icon name="logout" />
                <span>Log Out</span>
            </button>
        </form>
    @endauth
</nav>
