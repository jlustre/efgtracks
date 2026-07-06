<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\User;
use Database\Seeders\ProspectFunnelSeeder;
use Database\Seeders\ProspectLookupSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidebarNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_sees_my_dashboard_and_my_messages(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('member');

        Profile::query()->create([
            'user_id' => $user->id,
            'is_efg_active_associate' => true,
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('My Dashboard', false)
            ->assertSee('My Messages', false)
            ->assertDontSee('Pre-employment', false);
    }

    public function test_hired_member_sees_dashboard_without_pre_employment_link(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('member');

        Profile::query()->create([
            'user_id' => $user->id,
            'is_efg_active_associate' => true,
            'recruited_at' => now()->toDateString(),
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('My Dashboard', false)
            ->assertSee('My Messages', false)
            ->assertDontSee('Pre-employment', false);
    }

    public function test_messages_link_highlights_on_messages_page(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('member');

        Profile::query()->create([
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->get(route('messages.index'))
            ->assertOk()
            ->assertSee('data-server-active-item="communications-my-messages"', false);
    }

    public function test_prospect_management_is_separate_sidebar_group(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('member');

        Profile::query()->create([
            'user_id' => $user->id,
            'is_efg_active_associate' => true,
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('data-sidebar-group="prospect-management"', false)
            ->assertSee('Summary', false)
            ->assertSee('Follow-Up Center', false)
            ->assertSee('Activity Logs', false)
            ->assertSee('Recruiting Pipeline', false)
            ->assertSee('Sales Pipeline', false)
            ->assertDontSee('Pipeline Board', false)
            ->assertSee('Access Manager', false)
            ->assertSee('Analytics &amp; Goals', false);
    }

    public function test_sales_pipeline_link_highlights_on_pipeline_page(): void
    {
        $this->seed([
            RolePermissionSeeder::class,
            ProspectLookupSeeder::class,
            ProspectFunnelSeeder::class,
        ]);

        $user = User::factory()->create();
        $user->assignRole('member');

        Profile::query()->create([
            'user_id' => $user->id,
            'is_efg_active_associate' => true,
        ]);

        $this->actingAs($user)
            ->get(route('team.prospects.pipeline'))
            ->assertOk()
            ->assertSee('data-server-active-item="prospect-management-sales-pipeline"', false);
    }
}
