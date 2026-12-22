<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBackupAndSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_open_redesigned_backup_and_settings_pages(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super-admin');

        $this->actingAs($superAdmin)
            ->get(route('admin.backups.index'))
            ->assertOk()
            ->assertSee('Backup Operations')
            ->assertSee('Admin Management')
            ->assertSee('Create backup')
            ->assertSee('Restore')
            ->assertSee('Total backups')
            ->assertSee('Recent backups')
            ->assertSee('Recent restores');

        $this->actingAs($superAdmin)
            ->get(route('admin.backups.history'))
            ->assertOk()
            ->assertSee('Backup history')
            ->assertSee('Create backup');

        $this->actingAs($superAdmin)
            ->get(route('admin.backups.restore'))
            ->assertOk()
            ->assertSee('Restore backup')
            ->assertSee('Upload backup ZIP');

        $this->actingAs($superAdmin)
            ->get(route('admin.backups.restores'))
            ->assertOk()
            ->assertSee('Restore history');

        $this->actingAs($superAdmin)
            ->get(route('admin.settings'))
            ->assertOk()
            ->assertSee('Admin Settings')
            ->assertSee('System configuration')
            ->assertSee('User Management')
            ->assertSee('Backup Operations')
            ->assertDontSee('Phase 0 Scaffold');
    }

    public function test_admin_can_open_settings_but_not_backups(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('admin.settings'))
            ->assertOk()
            ->assertSee('Admin Settings')
            ->assertSee('All Setup Tables')
            ->assertDontSee('Backup Operations');

        $this->actingAs($admin)
            ->get(route('admin.backups.index'))
            ->assertForbidden();
    }

    public function test_member_cannot_open_settings(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $member = User::factory()->create();
        $member->assignRole('member');

        $this->actingAs($member)
            ->get(route('admin.settings'))
            ->assertForbidden();
    }
}
