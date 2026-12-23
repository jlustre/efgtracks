<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TraineesPageRedesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_my_trainees_uses_the_mentoring_menu_header(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('member');
        Profile::query()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->get(route('team.trainees'))
            ->assertOk()
            ->assertSee('data-page-header', false)
            ->assertSee('Mentoring &amp; CFM', false)
            ->assertSee('My Trainees', false)
            ->assertSee('Training assignments, trainee progress, and coaching visibility scaffold.', false)
            ->assertDontSee('Phase 0 Scaffold', false)
            ->assertSee('wire:navigate', false);
    }
}
