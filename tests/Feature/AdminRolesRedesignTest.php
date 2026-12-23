<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRolesRedesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_roles_page_uses_the_menu_header_and_lists_roles_with_permissions(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super-admin');

        $this->actingAs($superAdmin)
            ->get(route('admin.roles.index'))
            ->assertOk()
            ->assertSee('data-page-header-group', false)
            ->assertSee('Admin Management')
            ->assertSee('Roles & Permissions')
            ->assertDontSee('Spatie Permission management scaffold.')
            ->assertSee('Member')
            ->assertSee('view dashboard')
            ->assertSee('wire:navigate', false)
            ->assertSee('data-active-items="[&quot;admin-management-roles-permissions&quot;]"', false);
    }

    public function test_admin_without_manage_roles_cannot_open_the_roles_page(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('admin.roles.index'))
            ->assertForbidden();
    }
}
