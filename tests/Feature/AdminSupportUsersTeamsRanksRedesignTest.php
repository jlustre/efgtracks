<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminSupportUsersTeamsRanksRedesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_support_users_teams_and_ranks_use_menu_headers_and_single_active_items(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('super-admin');

        $this->actingAs($admin)
            ->get(route('admin.support.index'))
            ->assertOk()
            ->assertSee('data-page-header-group', false)
            ->assertSee('Admin Management')
            ->assertSee('Support Queue')
            ->assertDontSee('Support operations')
            ->assertSee('Enhancement wishlist board')
            ->assertSee('No tickets match these filters.')
            ->assertSee('wire:navigate', false)
            ->assertSee('data-active-items="[&quot;admin-management-support-queue&quot;]"', false);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('data-page-header-group', false)
            ->assertSee('User Management')
            ->assertSee('Add User')
            ->assertSee('wire:navigate', false)
            ->assertSee('data-active-items="[&quot;admin-management-user-management&quot;]"', false);

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['search' => 'no-such-user']))
            ->assertOk()
            ->assertSee('No users match these filters.');

        $this->actingAs($admin)
            ->get(route('admin.management.resource.index', 'teams'))
            ->assertOk()
            ->assertSee('data-page-header-group', false)
            ->assertSee('Teams')
            ->assertSee('Add Record')
            ->assertSee('wire:navigate', false)
            ->assertSee('data-active-items="[&quot;admin-management-teams&quot;]"', false);

        $this->actingAs($admin)
            ->get(route('admin.management.resource.index', ['teams', 'search' => 'no-such-team']))
            ->assertOk()
            ->assertSee('No records found.');

        DB::table('ranks')->insert([
            'code' => 'FA',
            'name' => 'Field Associate',
            'sort_order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.management.resource.index', 'ranks'))
            ->assertOk()
            ->assertSee('data-page-header-group', false)
            ->assertSee('Ranks')
            ->assertSee('Add Record')
            ->assertSee('Field Associate')
            ->assertSee('x-on:click.prevent="viewOpen = true"', false)
            ->assertSee('if (event.defaultPrevented)', false)
            ->assertSee('data-active-items="[&quot;admin-management-ranks&quot;]"', false);

        $this->actingAs($admin)
            ->get(route('admin.management.resource.index', ['ranks', 'search' => 'no-such-rank']))
            ->assertOk()
            ->assertSee('No records found.');

        $this->actingAs($admin)
            ->get(route('admin.management.resource.index', ['ranks', 'embedded' => 1]))
            ->assertOk()
            ->assertDontSee('data-page-header', false);
    }
}
