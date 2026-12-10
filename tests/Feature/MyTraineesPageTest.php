<?php

namespace Tests\Feature;

use App\Livewire\Team\MyTrainees;
<<<<<<< HEAD
use App\Models\Booking;
use App\Models\BookingEventType;
use App\Models\CfmTask;
use App\Models\MentorAssignment;
use App\Models\User;
use App\Services\CfmPortal\CfmPortalDashboardService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
=======
use App\Models\User;
use Database\Seeders\CfmManagementSeeder;
use Database\Seeders\ChecklistSeeder;
use Database\Seeders\ChecklistTypeSeeder;
use Database\Seeders\CountrySeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\StateProvinceSeeder;
use Database\Seeders\TaskScenarioSeeder;
use Database\Seeders\TimezoneSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
>>>>>>> 6d44bde17890da0c59d196094a9e755232e16822
use Livewire\Livewire;
use Tests\TestCase;

class MyTraineesPageTest extends TestCase
{
    use RefreshDatabase;

<<<<<<< HEAD
    public function test_cfm_roster_is_scoped_and_can_be_filtered_sorted_and_switched_to_cards(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $cfm = User::factory()->create(['name' => 'Mentor One']);
        $cfm->assignRole('certified-field-mentor');
        $otherCfm = User::factory()->create(['name' => 'Mentor Two']);
        $otherCfm->assignRole('certified-field-mentor');
        $alpha = User::factory()->create(['name' => 'Alpha Trainee', 'mentor_id' => $cfm->id]);
        $beta = User::factory()->create(['name' => 'Beta Trainee', 'mentor_id' => $cfm->id, 'is_active' => false]);
        User::factory()->create(['name' => 'Private Trainee', 'mentor_id' => $otherCfm->id]);
        $pending = User::factory()->create(['name' => 'Pending Trainee']);
        MentorAssignment::create(['mentor_id' => $cfm->id, 'apprentice_id' => $pending->id, 'status' => 'pending']);
        MentorAssignment::create(['mentor_id' => $cfm->id, 'apprentice_id' => $alpha->id, 'status' => 'active']);
        $cfm->update(['mentor_id' => $cfm->id]);

        $this->actingAs($cfm)->get(route('team.trainees'))
            ->assertOk()->assertSee('Trainee roster')->assertSee('Alpha Trainee')
            ->assertSee('Pending Trainee')->assertDontSee('Private Trainee')
            ->assertSee(route('cfm.portal', ['trainee' => $alpha->id]), false);
        $this->assertDatabaseHas('users', ['id' => $cfm->id, 'mentor_id' => $cfm->id]);

        Livewire::actingAs($cfm)->test(MyTrainees::class)
            ->call('setSort', 'name')
            ->assertViewHas('trainees', fn (Collection $rows) => $rows->pluck('id')->all() === [$alpha->id, $beta->id])
            ->set('search', 'BETA')
            ->assertViewHas('trainees', fn (Collection $rows) => $rows->pluck('id')->all() === [$beta->id])
            ->call('clearFilters')
            ->call('setFilter', 'active')
            ->assertViewHas('trainees', fn (Collection $rows) => $rows->pluck('id')->all() === [$alpha->id])
            ->call('setFilter', 'needs_contact')
            ->call('setViewMode', 'cards')
            ->assertSet('viewMode', 'cards')
            ->assertViewHas('trainees', fn (Collection $rows) => $rows->pluck('id')->all() === [$alpha->id]);

        Livewire::actingAs($cfm)->test(MyTrainees::class)->set('cfmId', $otherCfm->id)->assertForbidden();
    }

    public function test_roster_counts_only_mentor_tasks_and_next_live_booking(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $cfm = User::factory()->create();
        $cfm->assignRole('certified-field-mentor');
        $otherCfm = User::factory()->create();
        $trainee = User::factory()->create(['mentor_id' => $cfm->id]);

        foreach ([
            [$cfm->id, 'open', now()->subDay()],
            [$cfm->id, 'in_progress', now()->addDay()],
            [$cfm->id, 'completed', now()->subDay()],
            [$otherCfm->id, 'open', now()->subDay()],
        ] as [$mentorId, $status, $due]) {
            CfmTask::create(['cfm_id' => $mentorId, 'trainee_id' => $trainee->id, 'assigned_by' => $mentorId, 'title' => 'Coaching task', 'status' => $status, 'due_date' => $due]);
        }

        $event = BookingEventType::create(['owner_id' => $cfm->id, 'title' => 'Coaching session', 'slug' => 'coaching']);
        foreach ([
            [$otherCfm->id, 'confirmed', 1],
            [$cfm->id, 'declined', 2],
            [$cfm->id, 'confirmed', 3],
        ] as [$mentorId, $status, $days]) {
            Booking::create([
                'booking_event_type_id' => $event->id, 'cfm_id' => $mentorId, 'trainee_id' => $trainee->id,
                'status' => $status, 'starts_at' => now()->addDays($days), 'ends_at' => now()->addDays($days)->addHour(),
            ]);
        }

        $row = app(CfmPortalDashboardService::class)->traineesFor($cfm)->first();
        $this->assertSame(2, $row['open_tasks']);
        $this->assertSame(1, $row['overdue_tasks']);
        $this->assertSame('Coaching session', $row['next_meeting_title']);
        $this->assertSame(now()->addDays(3)->format('M j, g:ia'), $row['next_meeting_at']);
        $this->assertSame('FA', $row['rank']);

        $this->actingAs($cfm)->get(route('team.trainees'))
            ->assertOk()->assertSee('Coaching session')->assertSee('2 open')->assertSee('1 overdue');
    }

    public function test_non_cfm_retains_placeholder_and_admin_selects_a_cfm_explicitly(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $member = User::factory()->create();
        $member->assignRole('member');
        $this->actingAs($member)->get(route('team.trainees'))->assertOk()->assertSee('coaching visibility scaffold');
        Livewire::actingAs($member)->test(MyTrainees::class)->assertForbidden();

        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $this->actingAs($admin)->get(route('team.trainees'))->assertOk()->assertSee('No active CFMs are available.');
        $cfm = User::factory()->create(['name' => 'Available Mentor']);
        $cfm->assignRole('certified-field-mentor');
        User::factory()->create(['name' => 'Assigned Trainee', 'mentor_id' => $cfm->id]);

        Livewire::actingAs($admin)->test(MyTrainees::class)
            ->assertSee('Select a CFM to view their roster.')
            ->assertDontSee('Assigned Trainee')
            ->set('cfmId', $cfm->id)
            ->assertSee('Assigned Trainee')
            ->set('cfmId', '')
            ->assertSee('Select a CFM to view their roster.');

        Livewire::actingAs($admin)->test(MyTrainees::class)->set('cfmId', $member->id)->assertNotFound();
=======
    public function test_cfm_can_open_my_trainees_roster(): void
    {
        $this->seed([
            RolePermissionSeeder::class,
            CountrySeeder::class,
            StateProvinceSeeder::class,
            TimezoneSeeder::class,
            TaskScenarioSeeder::class,
            ChecklistTypeSeeder::class,
            ChecklistSeeder::class,
            CfmManagementSeeder::class,
        ]);

        $cfm = User::where('email', 'cfm@gwtrack.com')->firstOrFail();

        $this->actingAs($cfm)
            ->get(route('team.trainees'))
            ->assertOk()
            ->assertSee('My Trainees', false)
            ->assertSee('Trainee roster', false)
            ->assertSee('Coaching priorities', false)
            ->assertSee('Maya Chen', false);

        Livewire::actingAs($cfm)
            ->test(MyTrainees::class)
            ->set('statusFilter', 'at_risk')
            ->assertSet('statusFilter', 'at_risk')
            ->call('setViewMode', 'cards')
            ->assertSet('viewMode', 'cards')
            ->call('clearFilters')
            ->assertSet('statusFilter', 'all')
            ->assertSee('Maya Chen', false);
    }

    public function test_regular_member_cannot_open_my_trainees(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $member = User::factory()->create();
        $member->assignRole('member');

        $this->actingAs($member)
            ->get(route('team.trainees'))
            ->assertForbidden();
>>>>>>> 6d44bde17890da0c59d196094a9e755232e16822
    }
}
