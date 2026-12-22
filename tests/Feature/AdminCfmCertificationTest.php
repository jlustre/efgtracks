<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\ChecklistTypeSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCfmCertificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_cfm_certification_page(): void
    {
        $this->seed([
            RolePermissionSeeder::class,
            ChecklistTypeSeeder::class,
        ]);

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $cfm = User::factory()->create(['name' => 'Ready Mentor']);
        $cfm->assignRole('certified-field-mentor');

        $this->actingAs($admin)
            ->get(route('admin.cfm.index'))
            ->assertOk()
            ->assertSee('CFM Certification')
            ->assertSee('Certified CFMs')
            ->assertSee('Pending requests')
            ->assertSee('Certification requests')
            ->assertSee('Certified Field Mentors')
            ->assertSee('Ready Mentor')
            ->assertSee('CFM Management')
            ->assertDontSee('Phase 0 Scaffold');
    }

    public function test_member_cannot_open_cfm_certification_page(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $member = User::factory()->create();
        $member->assignRole('member');

        $this->actingAs($member)
            ->get(route('admin.cfm.index'))
            ->assertForbidden();
    }
}
