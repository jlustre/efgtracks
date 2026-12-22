<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminChecklistsHubTest extends TestCase
{
    use RefreshDatabase;

    public function test_checklists_hub_uses_the_menu_header_and_keeps_its_destination_cards(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('admin.checklists.index'))
            ->assertOk()
            ->assertSee('data-page-header-group', false)
            ->assertSee('Admin Management')
            ->assertSee('Checklists')
            ->assertSee('Checklist Types')
            ->assertSee('Checklist Instructions')
            ->assertSee('Checklist Items')
            ->assertSee(route('admin.management.resource.index', 'checklist-types'), false)
            ->assertSee(route('admin.management.resource.index', 'checklist-instructions'), false)
            ->assertSee(route('admin.management.resource.index', 'checklists'), false)
            ->assertSee('wire:navigate', false)
            ->assertSee('data-active-items="[&quot;admin-management-checklists&quot;]"', false);
    }
}
