<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminRolePermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_review_and_update_role_permissions(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super-admin');

        $this->actingAs($superAdmin)
            ->get(route('admin.roles.index', ['role' => 'member']))
            ->assertOk()
            ->assertSee('Roles & Permissions')
            ->assertSee('Member')
            ->assertSee('Save permissions');

        $this->actingAs($superAdmin)
            ->put(route('admin.roles.update', Role::findByName('member')), [
                'permissions' => ['view dashboard', 'view calendar'],
            ])
            ->assertRedirect(route('admin.roles.index', ['role' => 'member']));

        $memberRole = Role::findByName('member');

        $this->assertTrue($memberRole->hasPermissionTo('view dashboard'));
        $this->assertTrue($memberRole->hasPermissionTo('view calendar'));
        $this->assertFalse($memberRole->hasPermissionTo('manage users'));
    }

    public function test_super_admin_role_permissions_stay_locked(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super-admin');

        $this->actingAs($superAdmin)
            ->get(route('admin.roles.index'))
            ->assertOk()
            ->assertSee('Locked')
            ->assertDontSee('Save permissions');

        $this->actingAs($superAdmin)
            ->put(route('admin.roles.update', Role::findByName('super-admin')), [
                'permissions' => ['view dashboard'],
            ])
            ->assertForbidden();
    }

    public function test_admin_cannot_open_roles_and_permissions(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('admin.roles.index'))
            ->assertForbidden();
    }
}
