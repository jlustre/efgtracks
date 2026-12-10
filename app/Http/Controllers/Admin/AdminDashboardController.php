<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Backup;
use App\Models\BackupSchedule;
use App\Models\CfmMentorProfile;
use App\Models\InvitationRequest;
use App\Models\MentorAssignment;
use App\Models\User;
use App\Services\Support\SupportDashboardMetricsService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class AdminDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $view = match (true) {
            $user->hasRole('super-admin') => $this->superAdminDashboard($user),
            $user->hasRole('admin') => $this->superAdminDashboard($user),
            $user->hasRole('agency-owner') => ['admin.dashboards.agency-owner', []],
            $user->hasRole('team-leader') => ['admin.dashboards.team-leader', []],
            $user->hasRole('certified-field-mentor') => ['admin.dashboards.cfm', []],
            $user->hasRole('trainer') => ['admin.dashboards.trainer', []],
            default => abort(403),
        };

        return view($view[0], $view[1]);
    }

    /**
     * @return array{0: string, 1: array<string, mixed>}
     */
    private function superAdminDashboard(User $user): array
    {
        $userStats = [
            'total' => User::query()->count(),
            'active' => User::query()->where('is_active', true)->count(),
            'new_this_week' => User::query()->where('created_at', '>=', now()->startOfWeek())->count(),
            'new_this_month' => User::query()->where('created_at', '>=', now()->startOfMonth())->count(),
        ];

        $roleDistribution = Role::query()
            ->withCount('users')
            ->orderByDesc('users_count')
            ->get(['id', 'name'])
            ->filter(fn (Role $role) => $role->users_count > 0)
            ->values();

        $recentUsers = User::query()
            ->with('roles')
            ->latest()
            ->limit(6)
            ->get();

        $canViewSupport = $user->can('view all support tickets');
        $supportMetrics = $canViewSupport ? app(SupportDashboardMetricsService::class)->metrics() : null;

        $canViewInvitations = $user->can('view invitation requests');
        $pendingInvitations = $canViewInvitations
            ? InvitationRequest::query()->where('status', 'pending')->count()
            : null;

        $canManageCfm = $user->can('manage CFM certification');
        $cfmPending = $canManageCfm ? [
            'certifications' => CfmMentorProfile::query()->where('certification_status', 'pending_approval')->count(),
            'assignments' => MentorAssignment::query()->where('status', 'pending')->count(),
        ] : null;

        $canViewBackups = $user->hasRole('super-admin') && $user->can('view backups');
        $backupHealth = $canViewBackups ? [
            'total' => Backup::query()->count(),
            'failed' => Backup::query()->where('status', 'failed')->count(),
            'last_successful' => Backup::query()->where('status', 'completed')->latest('completed_at')->first(),
            'next_scheduled' => BackupSchedule::query()->where('is_active', true)->orderBy('next_run_at')->first(),
        ] : null;

        $toolGroups = $this->toolGroups($user);

        return ['admin.dashboards.super-admin', [
            'userStats' => $userStats,
            'roleDistribution' => $roleDistribution,
            'recentUsers' => $recentUsers,
            'supportMetrics' => $supportMetrics,
            'pendingInvitations' => $pendingInvitations,
            'cfmPending' => $cfmPending,
            'backupHealth' => $backupHealth,
            'toolGroups' => $toolGroups,
        ]];
    }

    /**
     * @return array<string, list<array{label: string, route: string, params: array, description: string}>>
     */
    private function toolGroups(User $user): array
    {
        $groups = [
            'People & Access' => [
                ['label' => 'User Management', 'route' => 'admin.users.index', 'params' => [], 'description' => 'Change role, rank, team, and status.', 'roles' => ['super-admin', 'admin', 'agency-owner']],
                ['label' => 'Roles & Permissions', 'route' => 'admin.roles.index', 'params' => [], 'description' => 'Manage role-based access.', 'permissions' => ['manage roles']],
                ['label' => 'Teams', 'route' => 'admin.management.resource.index', 'params' => ['teams'], 'description' => 'Create and edit teams.', 'roles' => ['super-admin', 'admin']],
                ['label' => 'Ranks', 'route' => 'admin.management.resource.index', 'params' => ['ranks'], 'description' => 'Rank ladder configuration.', 'roles' => ['super-admin', 'admin']],
                ['label' => 'Invitation Requests', 'route' => 'admin.invitation-requests.index', 'params' => [], 'description' => 'Review public invitation requests.', 'permissions' => ['view invitation requests']],
            ],
            'Support & CRM' => [
                ['label' => 'Support Queue', 'route' => 'admin.support.index', 'params' => [], 'description' => 'Triage and assign tickets.', 'permissions' => ['view all support tickets']],
                ['label' => 'CRM Pipelines & Stages', 'route' => 'admin.crm.pipelines', 'params' => [], 'description' => 'Configure funnel stages.', 'permissions' => ['manage crm funnels']],
            ],
            'Training & Certification' => [
                ['label' => 'Training Setup', 'route' => 'admin.training.index', 'params' => [], 'description' => 'Courses, lessons, and paths.', 'permissions' => ['manage training']],
                ['label' => 'CFM Certification', 'route' => 'admin.cfm.index', 'params' => [], 'description' => 'Mentor certification workflow.', 'permissions' => ['manage CFM certification']],
                ['label' => 'Checklists', 'route' => 'admin.checklists.index', 'params' => [], 'description' => 'Onboarding, licensing, and FAP checklists.', 'roles' => ['super-admin', 'admin', 'agency-owner', 'team-leader', 'certified-field-mentor', 'trainer']],
                ['label' => 'Profile Completion Fields', 'route' => 'admin.management.resource.index', 'params' => ['profile-completion-fields'], 'description' => 'Required profile fields.', 'roles' => ['super-admin', 'admin']],
            ],
            'Tasks' => [
                ['label' => 'Task Categories', 'route' => 'admin.management.resource.index', 'params' => ['task-categories'], 'description' => 'Organize the task library.', 'roles' => ['super-admin', 'admin']],
                ['label' => 'Tasks', 'route' => 'admin.management.resource.index', 'params' => ['tasks'], 'description' => 'Library task definitions.', 'roles' => ['super-admin', 'admin']],
                ['label' => 'Task Assignments', 'route' => 'admin.management.resource.index', 'params' => ['task-users'], 'description' => 'All assigned task records.', 'roles' => ['super-admin', 'admin']],
            ],
            'Calendar & Scheduling' => [
                ['label' => 'Calendar Categories', 'route' => 'admin.management.resource.index', 'params' => ['calendar-categories'], 'description' => 'Color-coded event categories.', 'roles' => ['super-admin', 'admin', 'agency-owner']],
                ['label' => 'Calendar Event Types', 'route' => 'admin.management.resource.index', 'params' => ['calendar-event-types'], 'description' => 'Reusable event templates.', 'roles' => ['super-admin', 'admin', 'agency-owner']],
                ['label' => 'Calendar Events', 'route' => 'admin.management.resource.index', 'params' => ['calendar-events'], 'description' => 'All scheduled events.', 'roles' => ['super-admin', 'admin', 'agency-owner']],
                ['label' => 'Booking Event Types', 'route' => 'admin.management.resource.index', 'params' => ['booking-event-types'], 'description' => 'Bookable session types.', 'roles' => ['super-admin', 'admin', 'agency-owner']],
                ['label' => 'Booking Links', 'route' => 'admin.management.resource.index', 'params' => ['booking-links'], 'description' => 'Public scheduling links.', 'roles' => ['super-admin', 'admin', 'agency-owner']],
                ['label' => 'Bookings', 'route' => 'admin.management.resource.index', 'params' => ['bookings'], 'description' => 'All booked sessions.', 'roles' => ['super-admin', 'admin', 'agency-owner']],
            ],
            'Content & Communication' => [
                ['label' => 'Email Templates', 'route' => 'admin.management.resource.index', 'params' => ['email-templates'], 'description' => 'Transactional email copy.', 'roles' => ['super-admin', 'admin']],
                ['label' => 'Email Template Tokens', 'route' => 'admin.management.resource.index', 'params' => ['email-template-tokens'], 'description' => 'Merge tokens for templates.', 'roles' => ['super-admin', 'admin']],
                ['label' => 'Daily Quote Management', 'route' => 'admin.management.resource.index', 'params' => ['daily-quotes'], 'description' => 'Rotating dashboard quotes.', 'roles' => ['super-admin', 'admin']],
            ],
            'System' => [
                ['label' => 'All Setup Tables', 'route' => 'admin.management.index', 'params' => [], 'description' => 'Every lookup table in one place.', 'roles' => ['super-admin', 'admin']],
                ['label' => 'Backup Operations', 'route' => 'admin.backups.index', 'params' => [], 'description' => 'Run and restore backups.', 'roles' => ['super-admin'], 'permissions' => ['view backups']],
                ['label' => 'Admin Settings', 'route' => 'admin.settings', 'params' => [], 'description' => 'Platform-wide configuration.', 'roles' => ['super-admin', 'admin', 'agency-owner']],
            ],
        ];

        $visible = [];

        foreach ($groups as $groupLabel => $items) {
            $filtered = array_values(array_filter($items, function (array $item) use ($user) {
                if (! \Illuminate\Support\Facades\Route::has($item['route'])) {
                    return false;
                }

                if (isset($item['roles']) && ! $user->hasAnyRole($item['roles'])) {
                    return false;
                }

                if (isset($item['permissions']) && ! $user->hasAnyPermission($item['permissions'])) {
                    return false;
                }

                return true;
            }));

            if ($filtered !== []) {
                $visible[$groupLabel] = $filtered;
            }
        }

        return $visible;
    }
}
