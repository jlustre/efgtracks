<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardRedesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_uses_the_menu_header_and_keeps_its_destination_cards(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('super-admin');

        $this->actingAs($admin)
            ->get(route('admin.index'))
            ->assertOk()
            ->assertSee('data-page-header-group', false)
            ->assertSee('Admin Management')
            ->assertSee('Admin Dashboard')
            ->assertDontSee('Super Admin Control Center')
            ->assertSee('User Management')
            ->assertSee('Roles & Permissions')
            ->assertSee('Ranks & Teams')
            ->assertSee('Email Templates')
            ->assertSee(route('admin.management.index'), false)
            ->assertSee(route('admin.users.index'), false)
            ->assertSee(route('admin.roles.index'), false)
            ->assertSee(route('admin.ranks.index'), false)
            ->assertSee(route('admin.management.resource.index', 'email-templates'), false)
            ->assertSee('wire:navigate', false)
            ->assertSee('data-active-items="[&quot;admin-management-admin-dashboard&quot;]"', false);
    }
}
