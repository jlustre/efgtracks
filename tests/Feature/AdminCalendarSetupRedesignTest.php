<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCalendarSetupRedesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_calendar_setup_pages_use_menu_headers_and_single_active_items(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $pages = [
            ['calendar-categories', 'Calendar Categories', 'admin-management-calendar-categories'],
            ['calendar-event-types', 'Calendar Event Types', 'admin-management-calendar-event-types'],
            ['calendar-events', 'Calendar Events', 'admin-management-calendar-events'],
        ];

        foreach ($pages as [$resource, $title, $activeItem]) {
            $this->actingAs($admin)
                ->get(route('admin.management.resource.index', $resource))
                ->assertOk()
                ->assertSee('data-page-header-group', false)
                ->assertSee('Admin Management')
                ->assertSee($title)
                ->assertSee('Add Record')
                ->assertSee('wire:navigate', false)
                ->assertSee('data-active-items="[&quot;'.$activeItem.'&quot;]"', false);

            $this->actingAs($admin)
                ->get(route('admin.management.resource.index', [$resource, 'search' => 'no-such-calendar-row']))
                ->assertOk()
                ->assertSee('No records found.');
        }
    }
}
