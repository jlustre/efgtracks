<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSixPageRedesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_settings_uses_the_menu_header_and_shows_system_configuration(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('admin.settings'))
            ->assertOk()
            ->assertSee('data-page-header-group', false)
            ->assertSee('Admin Management')
            ->assertSee('Admin Settings')
            ->assertSee('System configuration')
            ->assertSee('User Management')
            ->assertDontSee('Phase 0 Scaffold')
            ->assertSee('data-active-items="[&quot;admin-management-admin-settings&quot;]"', false);
    }

    public function test_cfm_certification_page_replaces_the_scaffold_and_keeps_empty_states(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('super-admin');

        $this->actingAs($admin)
            ->get(route('admin.cfm.index'))
            ->assertOk()
            ->assertSee('Admin Management')
            ->assertSee('CFM Certification')
            ->assertSee('Certification requests')
            ->assertSee('No CFM certification requests have been submitted yet.')
            ->assertSee('Certified Field Mentors')
            ->assertDontSee('Phase 0 Scaffold')
            ->assertSee('data-active-items="[&quot;admin-management-cfm-certification&quot;]"', false);
    }

    public function test_backup_operations_page_uses_the_menu_item_title(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('super-admin');

        $this->actingAs($admin)
            ->get(route('admin.backups.index'))
            ->assertOk()
            ->assertSee('Admin Management')
            ->assertSee('Backup Operations')
            ->assertSee('Create backup')
            ->assertSee('No restores yet.')
            ->assertSee('data-active-items="[&quot;admin-management-backup-operations&quot;]"', false);

        $this->actingAs($admin)
            ->get(route('admin.backups.history'))
            ->assertOk()
            ->assertSee('Backup Operations')
            ->assertSee('No backups found.');
    }

    public function test_setup_tables_daily_quotes_and_tokens_use_menu_item_titles(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('admin.management.index'))
            ->assertOk()
            ->assertSee('Admin Management')
            ->assertSee('All Setup Tables')
            ->assertDontSee('Operations Table Management')
            ->assertSee('data-active-items="[&quot;admin-management-all-setup-tables&quot;]"', false);

        $this->actingAs($admin)
            ->get(route('admin.management.index', ['search' => 'no-such-setup-table']))
            ->assertOk()
            ->assertSee('No setup tables match your search or filters.');

        $this->actingAs($admin)
            ->get(route('admin.management.resource.index', 'daily-quotes'))
            ->assertOk()
            ->assertSee('Daily Quote Management')
            ->assertSee('Add Record')
            ->assertSee('No records found.')
            ->assertSee('data-active-items="[&quot;admin-management-daily-quote-management&quot;]"', false);

        $this->actingAs($admin)
            ->get(route('admin.management.resource.index', 'email-template-tokens'))
            ->assertOk()
            ->assertSee('Email Template Tokens')
            ->assertSee('Add Record')
            ->assertSee('data-active-items="[&quot;admin-management-email-template-tokens&quot;]"', false);
    }
}
