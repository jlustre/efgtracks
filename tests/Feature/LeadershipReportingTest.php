<?php

namespace Tests\Feature;

use App\Livewire\Reports\LeadershipReports;
use App\Models\Checklist;
use App\Models\ChecklistProgress;
use App\Models\ChecklistType;
use App\Models\MentorAssignment;
use App\Models\User;
use App\Services\LeadershipReportService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class LeadershipReportingTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_and_export_are_scoped_filtered_and_permission_checked(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $leader = User::factory()->create(['name' => 'Team Leader']);
        $leader->assignRole('team-leader');
        $member = User::factory()->create(['name' => '=Formula Member', 'is_active' => false, 'sponsor_id' => $leader->id]);
        $outsider = User::factory()->create(['name' => 'Private Outsider']);
        $this->connect($leader, $member);

        $this->actingAs($leader)->get(route('reports.leadership'))
            ->assertOk()->assertSee('Leadership Reports')->assertSee('=Formula Member')->assertDontSee('Private Outsider');
        Livewire::actingAs($leader)->test(LeadershipReports::class)
            ->set('status', 'inactive')
            ->assertViewHas('report', fn (array $report) => count($report['member_rows']) === 1 && $report['member_rows'][0]['name'] === '=Formula Member')
            ->set('status', 'active')
            ->assertViewHas('report', fn (array $report) => count($report['member_rows']) === 1 && $report['member_rows'][0]['name'] === 'Team Leader');

        $csv = $this->actingAs($leader)->get(route('reports.leadership.download', ['period' => 'monthly', 'status' => 'inactive']))
            ->assertOk()->streamedContent();
        $this->assertStringContainsString("'=Formula Member", $csv);
        $this->assertStringNotContainsString('Private Outsider', $csv);
        $this->assertStringNotContainsString('Team Leader', $csv);

        $this->actingAs($outsider)->get(route('reports.leadership'))->assertForbidden();
        $this->actingAs($outsider)->get(route('reports.leadership.download', ['period' => 'monthly']))->assertForbidden();
        Livewire::actingAs($outsider)->test(LeadershipReports::class)->assertForbidden();

        $viewer = User::factory()->create();
        $viewer->removeRole('member');
        $viewer->givePermissionTo('view leadership reports');
        $direct = User::factory()->create(['name' => 'Visible Direct', 'sponsor_id' => $viewer->id]);
        $grandchild = User::factory()->create(['name' => 'Hidden Grandchild', 'sponsor_id' => $direct->id]);
        $this->connect($viewer, $direct);
        $this->connect($direct, $grandchild);
        DB::table('user_hierarchy_paths')->insert(['ancestor_id' => $viewer->id, 'descendant_id' => $grandchild->id, 'depth' => 2, 'created_at' => now(), 'updated_at' => now()]);
        $this->actingAs($viewer)->get(route('reports.leadership'))->assertOk()->assertSee('Visible Direct')->assertDontSee('Hidden Grandchild');
        $this->actingAs($viewer)->get(route('reports.leadership.download', ['period' => 'monthly']))->assertForbidden();
    }

    public function test_progress_uses_active_steps_and_period_counts_without_leaking_outsiders(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $this->travelTo(now()->startOfMonth()->addDays(10)->setTime(12, 0));
        $leader = User::factory()->create(['name' => 'Leader']);
        $leader->assignRole('team-leader');
        $member = User::factory()->create(['name' => 'Visible Member', 'joined_at' => now()->subMonth(), 'sponsor_id' => $leader->id]);
        $outsider = User::factory()->create(['name' => 'Outside Member']);
        $this->connect($leader, $member);

        $type = ChecklistType::create(['code' => 'onboarding', 'name' => 'Onboarding']);
        $first = Checklist::create(['checklist_type_id' => $type->id, 'title' => 'One']);
        $second = Checklist::create(['checklist_type_id' => $type->id, 'title' => 'Two']);
        $inactive = Checklist::create(['checklist_type_id' => $type->id, 'title' => 'Inactive', 'is_active' => false]);
        $assignment = MentorAssignment::create(['mentor_id' => $leader->id, 'apprentice_id' => $member->id, 'status' => 'active']);
        MentorAssignment::create(['mentor_id' => $leader->id, 'apprentice_id' => $outsider->id, 'status' => 'active']);
        ChecklistProgress::create(['user_id' => $member->id, 'checklist_id' => $first->id, 'status' => 'completed']);
        ChecklistProgress::create(['user_id' => $member->id, 'checklist_id' => $inactive->id, 'status' => 'completed']);
        ChecklistProgress::create(['user_id' => $member->id, 'checklist_id' => $second->id, 'mentor_assignment_id' => $assignment->id, 'status' => 'completed']);

        $category = DB::table('training_categories')->insertGetId(['name' => 'Training', 'slug' => 'training']);
        $module = DB::table('training_modules')->insertGetId(['training_category_id' => $category, 'title' => 'Course', 'slug' => 'course']);
        $lesson = DB::table('training_lessons')->insertGetId(['training_module_id' => $module, 'title' => 'Lesson']);
        $oldLesson = DB::table('training_lessons')->insertGetId(['training_module_id' => $module, 'title' => 'Old lesson']);
        DB::table('training_progress')->insert([
            ['user_id' => $member->id, 'training_lesson_id' => $lesson, 'status' => 'completed', 'completed_at' => now()],
            ['user_id' => $member->id, 'training_lesson_id' => $oldLesson, 'status' => 'completed', 'completed_at' => now()->subMonth()],
            ['user_id' => $outsider->id, 'training_lesson_id' => $lesson, 'status' => 'completed', 'completed_at' => now()],
        ]);
        $assessment = DB::table('assessments')->insertGetId(['title' => 'Assessment']);
        DB::table('assessment_attempts')->insert([
            ['user_id' => $member->id, 'assessment_id' => $assessment, 'passed' => true, 'completed_at' => now()],
            ['user_id' => $member->id, 'assessment_id' => $assessment, 'passed' => false, 'completed_at' => now()],
        ]);
        $rank = DB::table('ranks')->insertGetId(['code' => 'FA', 'name' => 'Field Associate']);
        $requirementOne = DB::table('rank_requirements')->insertGetId(['rank_id' => $rank, 'title' => 'First']);
        $requirementTwo = DB::table('rank_requirements')->insertGetId(['rank_id' => $rank, 'title' => 'Second']);
        DB::table('user_rank_progress')->insert([
            ['user_id' => $member->id, 'rank_requirement_id' => $requirementOne, 'status' => 'completed'],
            ['user_id' => $member->id, 'rank_requirement_id' => $requirementTwo, 'status' => 'not_started'],
        ]);

        $report = app(LeadershipReportService::class)->build($leader);
        $row = collect($report['member_rows'])->firstWhere('name', 'Visible Member');
        $leaderRow = collect($report['member_rows'])->firstWhere('name', 'Leader');
        $this->assertSame(50, $row['onboarding']);
        $this->assertSame(1, $row['lessons_completed']);
        $this->assertSame(1, $row['assessments_passed']);
        $this->assertSame(50, $row['rank_progress']);
        $this->assertSame(1, $leaderRow['active_apprentices']);
        $this->assertSame(1, $report['summary']['active_apprenticeships']);
        $this->assertSame(25, $report['summary']['onboarding_average']);
        $this->assertSame(1, $report['summary']['lessons_completed']);
    }

    public function test_report_pagination_resets_when_filters_change(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $leader = User::factory()->create(['name' => 'Leader']);
        $leader->assignRole('team-leader');
        foreach (range(1, 25) as $index) {
            $member = User::factory()->create(['name' => sprintf('Member %02d', $index)]);
            $this->connect($leader, $member);
        }

        Livewire::actingAs($leader)->test(LeadershipReports::class)
            ->assertViewHas('report', fn (array $report) => $report['pagination']['total'] === 26 && count($report['member_rows']) === 25)
            ->call('goToNextPage')
            ->assertSet('page', 2)
            ->assertViewHas('report', fn (array $report) => count($report['member_rows']) === 1)
            ->set('status', 'inactive')
            ->assertSet('page', 1)
            ->assertViewHas('report', fn (array $report) => $report['pagination']['total'] === 0);
    }

    public function test_existing_roles_receive_report_permission_when_migrated(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $leader = Role::findByName('team-leader');
        $leader->revokePermissionTo('view leadership reports');
        $migration = require database_path('migrations\\2026_11_06_100100_add_leadership_report_permission.php');
        $migration->up();
        $this->assertTrue($leader->fresh()->hasPermissionTo('view leadership reports'));
        $this->assertFalse(Role::findByName('member')->hasPermissionTo('view leadership reports'));
    }

    private function connect(User $leader, User $member): void
    {
        DB::table('user_hierarchy_paths')->insert([
            ['ancestor_id' => $leader->id, 'descendant_id' => $member->id, 'depth' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['ancestor_id' => $member->id, 'descendant_id' => $member->id, 'depth' => 0, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
