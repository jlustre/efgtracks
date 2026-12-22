<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTaskSetupRedesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_setup_pages_use_menu_headers_and_single_active_items(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $pages = [
            ['profile-completion-fields', 'Profile Completion Fields', 'admin-management-profile-completion-fields', false],
            ['task-categories', 'Task Categories', 'admin-management-task-categories', true],
            ['tasks', 'Tasks', 'admin-management-tasks', true],
            ['task-users', 'Task Assignments', 'admin-management-task-assignments', false],
        ];

        foreach ($pages as [$resource, $title, $activeItem, $canUpdateSeeder]) {
            $response = $this->actingAs($admin)
                ->get(route('admin.management.resource.index', $resource))
                ->assertOk()
                ->assertSee('data-page-header-group', false)
                ->assertSee('Admin Management')
                ->assertSee($title)
                ->assertSee('Add Record')
                ->assertSee('wire:navigate', false)
                ->assertSee('data-active-items="[&quot;'.$activeItem.'&quot;]"', false);

            if ($canUpdateSeeder) {
                $response->assertSee('Update Seeder');
            } else {
                $response->assertDontSee('Update Seeder');
            }

            $this->actingAs($admin)
                ->get(route('admin.management.resource.index', [$resource, 'search' => 'no-such-setup-row']))
                ->assertOk()
                ->assertSee('No records found.');
        }
    }
}
