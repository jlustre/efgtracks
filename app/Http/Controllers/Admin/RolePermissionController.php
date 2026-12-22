<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionController extends Controller
{
    public function index(Request $request): View
    {
        $roles = Role::query()
            ->withCount(['permissions', 'users'])
            ->orderBy('name')
            ->get();

        $selectedRole = $roles->firstWhere('name', $request->string('role')->toString())
            ?? $roles->firstWhere('name', 'super-admin')
            ?? $roles->first();

        abort_unless($selectedRole, 404);

        $selectedRole->load('permissions');

        $permissionGroups = Permission::query()
            ->orderBy('name')
            ->get()
            ->groupBy(fn (Permission $permission): string => $this->permissionGroup($permission->name));

        return view('admin.roles.index', [
            'roles' => $roles,
            'selectedRole' => $selectedRole,
            'permissionGroups' => $permissionGroups,
            'locked' => in_array($selectedRole->name, ['super-admin', 'system'], true),
            'assignedPermissionNames' => $selectedRole->permissions->pluck('name')->all(),
        ]);
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        abort_if(in_array($role->name, ['super-admin', 'system'], true), 403);

        $validated = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::exists('permissions', 'name')],
        ]);

        $role->syncPermissions($validated['permissions'] ?? []);
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('admin.roles.index', ['role' => $role->name])
            ->with('status', $role->name.' permissions updated');
    }

    private function permissionGroup(string $permission): string
    {
        $name = Str::lower($permission);

        return match (true) {
            str_starts_with($name, 'finance.') => 'Finance',
            str_contains($name, 'support') || str_contains($name, 'ticket') || str_contains($name, 'wishlist') => 'Support',
            str_contains($name, 'calendar') || str_contains($name, 'booking') || str_contains($name, 'event') || str_contains($name, 'attendee') => 'Calendar and booking',
            str_contains($name, 'message') || str_contains($name, 'conversation') || str_contains($name, 'announcement') || str_contains($name, 'broadcast') || str_contains($name, 'newsletter') || str_contains($name, 'campaign') || str_contains($name, 'communication') => 'Communications',
            str_contains($name, 'notification') || str_contains($name, 'alert') || str_contains($name, 'escalation') => 'Notifications',
            str_contains($name, 'training') || str_contains($name, 'assessment') || str_contains($name, 'resource') => 'Training and resources',
            str_contains($name, 'cfm') || str_contains($name, 'mentor') || str_contains($name, 'apprentice') => 'Mentoring and CFM',
            str_contains($name, 'prospect') || str_contains($name, 'crm') || str_contains($name, 'fna') => 'CRM and FNA',
            str_contains($name, 'team') || str_contains($name, 'downline') || str_contains($name, 'org chart') => 'Team',
            str_contains($name, 'backup') => 'Backups',
            str_contains($name, 'user') || str_contains($name, 'role') || str_contains($name, 'rank') || str_contains($name, 'licensing') || str_contains($name, 'onboarding') || str_contains($name, 'profile') => 'People and setup',
            default => 'General',
        };
    }
}
