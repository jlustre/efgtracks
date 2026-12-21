<?php

namespace Tests\Feature;

use App\Models\Country;
use App\Models\Profile;
use App\Models\Rank;
use App\Models\User;
use App\Services\DownlineHierarchyService;
use App\Support\MemberDisplayName;
use Database\Seeders\CountrySeeder;
use Database\Seeders\DownlineManagementSeeder;
use Database\Seeders\RankSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\TaskScenarioSeeder;
use Database\Seeders\TeamSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DownlineManagementModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_main_org_chart_route_and_links_are_removed_but_branch_charts_remain(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $owner = User::factory()->create();
        $owner->assignRole('member');
        $direct = User::factory()->create(['sponsor_id' => $owner->id]);
        app(DownlineHierarchyService::class)->rebuild();

        $this->actingAs($owner)->get('/team/org-chart')->assertNotFound();

        foreach (['team.index', 'team.tree', 'team.downlines'] as $route) {
            $this->actingAs($owner)
                ->get(route($route))
                ->assertOk()
                ->assertDontSee('href="'.url('/team/org-chart').'"', false)
                ->assertDontSee('data-sidebar-item="my-team-org-chart"', false);
        }

        $this->actingAs($owner)
            ->get(route('team.member.org-chart', $direct))
            ->assertOk()
            ->assertSee('Executive Team Structure');
    }

    public function test_tree_filters_direct_recruits_by_role_status_rank_and_country(): void
    {
        $this->seed([RolePermissionSeeder::class, RankSeeder::class, CountrySeeder::class]);

        $owner = User::factory()->create(['name' => 'Root Owner']);
        $owner->assignRole('member');
        $rank = Rank::where('code', 'SM')->firstOrFail();
        $canada = Country::where('name', 'Canada')->firstOrFail();
        $active = User::factory()->create(['name' => 'Active Leader', 'sponsor_id' => $owner->id, 'rank_id' => $rank->id]);
        $active->assignRole(['member', 'team-leader']);
        Profile::query()->create(['user_id' => $active->id, 'country_id' => $canada->id]);
        $inactive = User::factory()->create(['name' => 'Inactive Leader', 'sponsor_id' => $owner->id, 'is_active' => false]);
        $inactive->assignRole('team-leader');
        $member = User::factory()->create(['name' => 'Active Member', 'sponsor_id' => $owner->id]);
        $member->assignRole('member');
        $grandchild = User::factory()->create(['name' => 'Branch Member', 'sponsor_id' => $active->id]);
        $grandchild->assignRole('member');
        app(DownlineHierarchyService::class)->rebuild();

        $this->actingAs($owner)
            ->get(route('team.tree', ['status' => 'active']))
            ->assertOk()
            ->assertViewHas('children', fn ($children) => $children->pluck('id')->all() === [$active->id, $member->id]);

        $this->actingAs($owner)
            ->get(route('team.tree', ['rank_id' => $rank->id]))
            ->assertOk()
            ->assertViewHas('children', fn ($children) => $children->pluck('id')->all() === [$active->id]);

        $this->actingAs($owner)
            ->get(route('team.tree', ['country' => 'Canada']))
            ->assertOk()
            ->assertViewHas('children', fn ($children) => $children->pluck('id')->all() === [$active->id]);

        $this->actingAs($owner)
            ->get(route('team.tree', ['role' => 'team-leader']))
            ->assertOk()
            ->assertViewHas('children', fn ($children) => $children->pluck('id')->all() === [$active->id, $inactive->id]);

        $this->actingAs($owner)
            ->get(route('team.tree', ['role' => 'team-leader', 'status' => 'active', 'rank_id' => $rank->id, 'country' => 'Canada']))
            ->assertOk()
            ->assertSee('value="team-leader" selected', false)
            ->assertSee('value="active" selected', false)
            ->assertViewHas('children', fn ($children) => $children->pluck('id')->all() === [$active->id])
            ->assertViewHas('root', fn (array $root) => $root['id'] === $owner->id)
            ->assertViewHas('branchSummary', fn (array $summary) => $summary['total_team'] === 4);

        $this->actingAs($owner)
            ->get(route('team.tree', ['role' => 'team-leader', 'status' => 'inactive']))
            ->assertOk()
            ->assertViewHas('children', fn ($children) => $children->pluck('id')->all() === [$inactive->id]);

        $this->actingAs($owner)
            ->get(route('team.member.tree', ['user' => $active->id, 'role' => 'member', 'status' => 'active']))
            ->assertOk()
            ->assertViewHas('children', fn ($children) => $children->pluck('id')->all() === [$grandchild->id]);

        $this->actingAs($owner)
            ->get(route('team.tree', ['role' => 'trainer']))
            ->assertOk()
            ->assertSee('No direct recruits match the selected filters.')
            ->assertViewHas('children', fn ($children) => $children->isEmpty());
    }

    public function test_branch_summary_cards_are_shown_on_the_tree_for_the_current_root(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $owner = User::factory()->create();
        $owner->assignRole('member');
        $direct = User::factory()->create(['sponsor_id' => $owner->id]);
        $indirect = User::factory()->create([
            'sponsor_id' => $direct->id,
            'is_active' => false,
            'joined_at' => now()->subMonthNoOverflow(),
        ]);
        User::factory()->create();
        Profile::query()->create(['user_id' => $direct->id, 'license_number' => 'TEST-123']);
        app(DownlineHierarchyService::class)->rebuild();

        $this->actingAs($owner)
            ->get(route('team.tree'))
            ->assertOk()
            ->assertSeeInOrder(['Total Members', 'Direct Recruits', 'Active Members', 'Licensed', 'New This Month', 'Training Avg'])
            ->assertViewHas('branchSummary', fn (array $summary) => $summary['total_team'] === 2
                && $summary['direct_recruits'] === 1
                && $summary['active_associates'] === 1
                && $summary['licensed_associates'] === 1
                && $summary['new_this_month'] === 1
                && $summary['training_average'] == 0);

        $this->actingAs($owner)
            ->get(route('team.member.tree', $direct))
            ->assertOk()
            ->assertViewHas('branchSummary', fn (array $summary) => $summary['total_team'] === 1
                && $summary['direct_recruits'] === 1
                && $summary['active_associates'] === 0
                && $summary['licensed_associates'] === 0
                && $summary['new_this_month'] === 0);

        $this->actingAs($owner)
            ->get(route('team.member.tree', $indirect))
            ->assertOk()
            ->assertViewHas('branchSummary', fn (array $summary) => $summary['total_team'] === 0
                && $summary['training_average'] === 0);

        $this->actingAs($owner)
            ->get(route('team.member.org-chart', $direct))
            ->assertOk()
            ->assertDontSee('Across this branch');
    }

    public function test_downline_dashboard_member_search_filters_visible_team_members(): void
    {
        $this->seed([
            RankSeeder::class,
            RolePermissionSeeder::class,
            TeamSeeder::class,
            DownlineManagementSeeder::class,
        ]);

        $owner = User::where('email', 'downline-owner@efgtrack.com')->firstOrFail();
        $member = User::where('sponsor_id', $owner->id)->firstOrFail();

        $this->actingAs($owner)
            ->get(route('team.index', ['search' => $member->name]))
            ->assertOk()
            ->assertSee($member->name)
            ->assertSee('matching members', false);

        $this->actingAs($owner)
            ->get(route('team.index', ['search' => 'no-such-member-xyz']))
            ->assertOk()
            ->assertSee('No members match your search or filters', false);
    }

    public function test_downline_pages_render_for_visible_team_members(): void
    {
        $this->seed([
            RankSeeder::class,
            RolePermissionSeeder::class,
            TeamSeeder::class,
            DownlineManagementSeeder::class,
        ]);

        $owner = User::where('email', 'downline-owner@efgtrack.com')->firstOrFail();
        $member = User::where('sponsor_id', $owner->id)->firstOrFail();

        $this->actingAs($owner)
            ->get(route('team.index'))
            ->assertOk()
            ->assertSee('efg-page-loading', false)
            ->assertSee('efg-go-to-top', false)
            ->assertSee('efg-go-to-top__icon', false)
            ->assertSee('Team Command Center')
            ->assertSee('Rank Distribution')
            ->assertSee('Visible Team Members', false)
            ->assertSee('Search name, email, phone', false)
            ->assertSee('Reset Filters', false)
            ->assertSee('View Profile', false);

        $this->actingAs($owner)
            ->get(route('team.member.profile', $member))
            ->assertOk()
            ->assertSee('Team Member Profile', false)
            ->assertSee('Profile Details', false)
            ->assertSee('Onboarding', false)
            ->assertSee($member->name, false)
            ->assertDontSee('Generate Invite Link', false)
            ->assertDontSee('Save Profile', false);

        $this->actingAs($owner)
            ->get(route('team.tree'))
            ->assertOk()
            ->assertSee('Sponsor Tree')
            ->assertSee('genealogyTreePan', false)
            ->assertSee('searchUrl', false)
            ->assertSee('memberSearch', false)
            ->assertSee('Search your hierarchy (min. 3 characters)', false)
            ->assertDontSee('Zoom Out', false)
            ->assertDontSee('Zoom In', false)
            ->assertSee('Zoom in', false)
            ->assertSee('Zoom out', false)
            ->assertSee($member->name);

        $this->actingAs($owner)
            ->get(route('team.hierarchy'))
            ->assertOk()
            ->assertSee('Sponsor Hierarchy', false)
            ->assertSee('downlineHierarchyTable', false)
            ->assertSee('memberSearch', false)
            ->assertSee('searchMembers', false)
            ->assertSee('Search your full hierarchy', false)
            ->assertDontSee('Apply Filters', false)
            ->assertDontSee('All Ranks', false)
            ->assertSee('Expand All', false)
            ->assertSee('>Team<', false)
            ->assertSee('total_downline', false)
            ->assertSee('profileModalOpen', false)
            ->assertSee('View Full Member Profile', false)
            ->assertSee('production_formatted', false)
            ->assertSee('>Production<', false)
            ->assertSee($owner->name, false)
            ->assertSee($member->name, false);

        $directLeader = User::where('sponsor_id', $owner->id)->firstOrFail();

        $siblingLeader = User::where('sponsor_id', $owner->id)
            ->where('id', '!=', $directLeader->id)
            ->first();

        $this->actingAs($owner)
            ->get(route('team.member.hierarchy', $directLeader))
            ->assertOk()
            ->assertSee('Branch rooted at', false)
            ->assertSee($directLeader->name, false)
            ->assertSee('Make this member the topmost', false)
            ->assertSee('Make direct upline the topmost', false)
            ->assertSee(route('team.hierarchy'), false);

        if ($siblingLeader) {
            $this->actingAs($owner)
                ->get(route('team.member.hierarchy', $directLeader))
                ->assertSee(MemberDisplayName::for($siblingLeader), false);
        }

        $this->actingAs($owner)
            ->get(route('team.member.org-chart', $owner))
            ->assertOk()
            ->assertSee('Executive Team Structure')
            ->assertSee('Expand All', false)
            ->assertSee('Collapse All', false)
            ->assertSee('Clear filters', false)
            ->assertSee('Search by name, email, rank, role, country', false)
            ->assertSee('orgChartBoard', false)
            ->assertSee('View Profile', false)
            ->assertSee('profileModalOpen', false)
            ->assertSee($member->name, false);

        $this->actingAs($owner)
            ->get(route('team.downlines', ['search' => $member->name]))
            ->assertOk()
            ->assertSee('All Downlines')
            ->assertSee($member->name);

        $this->actingAs($owner)
            ->get(route('team.member', $member))
            ->assertOk()
            ->assertSee('Member Profile')
            ->assertSee($member->name);
    }

    public function test_hierarchy_arrow_visibility(): void
    {
        $this->seed([
            RankSeeder::class,
            RolePermissionSeeder::class,
            TeamSeeder::class,
            DownlineManagementSeeder::class,
        ]);

        $owner = User::where('email', 'downline-owner@efgtrack.com')->firstOrFail();
        $directLeader = User::where('sponsor_id', $owner->id)->firstOrFail();
        $deeperMember = User::where('sponsor_id', $directLeader->id)->firstOrFail();

        $ownRows = collect($this->actingAs($owner)->get(route('team.hierarchy'))->assertOk()->viewData('rows'))->keyBy('id');

        $this->assertNull($ownRows[$owner->id]['upline_hierarchy_url']);
        $this->assertNull($ownRows[$directLeader->id]['upline_hierarchy_url']);
        $this->assertSame(route('team.member.hierarchy', $directLeader), $ownRows[$directLeader->id]['make_top_url']);
        $this->assertNull($ownRows[$deeperMember->id]['upline_hierarchy_url']);
        $this->assertSame(route('team.member.hierarchy', $deeperMember), $ownRows[$deeperMember->id]['make_top_url']);

        $branchRows = collect($this->actingAs($owner)
            ->get(route('team.member.hierarchy', $directLeader))
            ->assertOk()
            ->viewData('rows'))->keyBy('id');

        $this->assertSame(route('team.hierarchy'), $branchRows[$directLeader->id]['upline_hierarchy_url']);
        $this->assertNull($branchRows[$directLeader->id]['make_top_url']);
        $this->assertNull($branchRows[$deeperMember->id]['upline_hierarchy_url']);

        $nestedBranchRows = collect($this->actingAs($owner)
            ->get(route('team.member.hierarchy', $deeperMember))
            ->assertOk()
            ->viewData('rows'))->keyBy('id');

        $this->assertSame(
            route('team.member.hierarchy', $directLeader),
            $nestedBranchRows[$deeperMember->id]['upline_hierarchy_url']
        );
        $this->assertNull($nestedBranchRows[$deeperMember->id]['make_top_url']);
    }

    public function test_hierarchy_down_arrow_returns_to_logged_in_user_when_they_are_direct_upline(): void
    {
        $this->seed([
            RankSeeder::class,
            RolePermissionSeeder::class,
            TeamSeeder::class,
            TaskScenarioSeeder::class,
        ]);

        app(DownlineHierarchyService::class)->rebuild();

        $arielle = User::where('email', 'agency-owner@efgtrack.com')->firstOrFail();
        $aaron = User::where('email', 'aaron.us@example.com')->firstOrFail();

        $this->assertSame($arielle->id, $aaron->sponsor_id);

        $branchRows = collect($this->actingAs($arielle)
            ->get(route('team.member.hierarchy', $aaron))
            ->assertOk()
            ->viewData('rows'))->keyBy('id');

        $this->assertSame(route('team.hierarchy'), $branchRows[$aaron->id]['upline_hierarchy_url']);

        $ownRows = collect($this->actingAs($arielle)
            ->get(route('team.hierarchy'))
            ->assertOk()
            ->viewData('rows'))->keyBy('id');

        $this->assertNull($ownRows[$arielle->id]['upline_hierarchy_url']);
        $this->assertTrue($ownRows->has($aaron->id));
    }

    public function test_hierarchy_member_summary_includes_production_metric(): void
    {
        $this->seed([
            RankSeeder::class,
            RolePermissionSeeder::class,
            TeamSeeder::class,
            DownlineManagementSeeder::class,
        ]);

        $owner = User::where('email', 'downline-owner@efgtrack.com')->firstOrFail();

        $rows = collect($this->actingAs($owner)->get(route('team.hierarchy'))->assertOk()->viewData('rows'));

        $ownerRow = $rows->firstWhere('id', $owner->id);

        $this->assertIsArray($ownerRow['profile']['metrics']);
        $this->assertArrayHasKey('production', $ownerRow['profile']['metrics']);
        $this->assertArrayHasKey('production_formatted', $ownerRow['profile']['metrics']);
        $this->assertSame(
            '$'.number_format($ownerRow['profile']['metrics']['production']),
            $ownerRow['profile']['metrics']['production_formatted']
        );
    }

    public function test_genealogy_tree_search_members_can_become_tree_root(): void
    {
        $this->seed([
            RankSeeder::class,
            RolePermissionSeeder::class,
            TeamSeeder::class,
            DownlineManagementSeeder::class,
        ]);

        $owner = User::where('email', 'downline-owner@efgtrack.com')->firstOrFail();
        $directLeader = User::where('sponsor_id', $owner->id)->firstOrFail();

        $ownerSearchTerm = strtok($owner->name, ' ') ?: substr($owner->name, 0, 3);
        $leaderSearchTerm = strtok($directLeader->name, ' ') ?: substr($directLeader->name, 0, 3);

        $ownerMatch = collect(
            $this->actingAs($owner)
                ->getJson(route('team.tree.search', ['q' => $ownerSearchTerm]))
                ->assertOk()
                ->json('members')
        )->firstWhere('id', $owner->id);

        $leaderMatch = collect(
            $this->actingAs($owner)
                ->getJson(route('team.tree.search', ['q' => $leaderSearchTerm]))
                ->assertOk()
                ->json('members')
        )->firstWhere('id', $directLeader->id);

        $this->assertNotNull($ownerMatch);
        $this->assertNotNull($leaderMatch);

        $this->assertSame(route('team.tree'), $ownerMatch['tree_top_url']);
        $this->assertSame(route('team.member.tree', $directLeader), $leaderMatch['tree_top_url']);

        $this->actingAs($owner)
            ->get(route('team.member.tree', $directLeader))
            ->assertOk()
            ->assertSee($directLeader->name)
            ->assertSee(MemberDisplayName::for($directLeader), false);
    }

    public function test_unrelated_member_cannot_view_another_branch_member(): void
    {
        $this->seed([
            RankSeeder::class,
            RolePermissionSeeder::class,
            TeamSeeder::class,
            DownlineManagementSeeder::class,
        ]);

        $target = User::where('email', 'avery.stone@efgtrack.com')->firstOrFail();
        $outsider = User::factory()->create(['name' => 'Outside Member']);
        $outsider->assignRole('member');

        app(DownlineHierarchyService::class)->rebuild();

        $this->actingAs($outsider)
            ->get(route('team.member', $target))
            ->assertForbidden();

        $this->actingAs($outsider)
            ->get(route('team.member.profile', $target))
            ->assertForbidden();
    }

    public function test_tree_upline_button_stops_at_logged_in_user_boundary(): void
    {
        $this->seed([
            RankSeeder::class,
            RolePermissionSeeder::class,
            TeamSeeder::class,
            DownlineManagementSeeder::class,
        ]);

        $owner = User::where('email', 'downline-owner@efgtrack.com')->firstOrFail();
        $directLeader = User::where('sponsor_id', $owner->id)->firstOrFail();
        $deeperMember = User::where('sponsor_id', $directLeader->id)->firstOrFail();

        $this->actingAs($owner)
            ->get(route('team.member.tree', $directLeader))
            ->assertOk()
            ->assertSee($deeperMember->name)
            ->assertDontSee('Go up one upline')
            ->assertSee('Show direct upline')
            ->assertSee('href="'.route('team.member.tree', $owner).'"', false);

        $this->actingAs($owner)
            ->get(route('team.tree'))
            ->assertOk()
            ->assertDontSee('Show direct upline')
            ->assertDontSee('Go up one upline')
            ->assertSee('Make this member the top card');
    }

    public function test_my_directs_page_lists_only_direct_recruits_with_search_filter_and_pagination(): void
    {
        $this->seed([
            RankSeeder::class,
            RolePermissionSeeder::class,
            TeamSeeder::class,
            DownlineManagementSeeder::class,
        ]);

        $owner = User::where('email', 'downline-owner@efgtrack.com')->firstOrFail();
        $owner->forceFill(['email_verified_at' => now()])->save();
        $direct = User::where('sponsor_id', $owner->id)->firstOrFail();
        $indirect = User::where('sponsor_id', $direct->id)->firstOrFail();

        $this->actingAs($owner)
            ->get(route('team.directs'))
            ->assertOk()
            ->assertSee('My Directs', false)
            ->assertSee('Search &amp; Filter', false)
            ->assertSee('Total Directs', false)
            ->assertSee('View profile details', false)
            ->assertSee($direct->name, false)
            ->assertDontSee($indirect->name, false);

        $this->actingAs($owner)
            ->get(route('team.directs', ['search' => $direct->name]))
            ->assertOk()
            ->assertSee($direct->name, false);

        $this->actingAs($owner)
            ->get(route('team.directs', ['search' => 'no-such-direct-xyz']))
            ->assertOk()
            ->assertSee('No direct members found', false);

        $this->actingAs($owner)
            ->get(route('team.directs'))
            ->assertOk()
            ->assertSee(route('team.member.profile', $direct), false);
    }

    public function test_all_downlines_page_shows_stat_cards(): void
    {
        $this->seed([
            RankSeeder::class,
            RolePermissionSeeder::class,
            TeamSeeder::class,
            DownlineManagementSeeder::class,
        ]);

        $owner = User::where('email', 'downline-owner@efgtrack.com')->firstOrFail();
        $owner->forceFill(['email_verified_at' => now()])->save();
        $direct = User::where('sponsor_id', $owner->id)->firstOrFail();

        $this->actingAs($owner)
            ->get(route('team.downlines'))
            ->assertOk()
            ->assertSee('All Downlines', false)
            ->assertSee('Total Downlines', false)
            ->assertSee('Active', false)
            ->assertSee('Licensed', false)
            ->assertSee('CFM Assigned', false)
            ->assertSee('New This Month', false)
            ->assertSee('Building Teams', false)
            ->assertSee($direct->name, false);
    }

    public function test_downline_export_requires_export_permission(): void
    {
        $this->seed([
            RankSeeder::class,
            RolePermissionSeeder::class,
            TeamSeeder::class,
            DownlineManagementSeeder::class,
        ]);

        $owner = User::where('email', 'downline-owner@efgtrack.com')->firstOrFail();

        $this->actingAs($owner)
            ->get(route('team.export'))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $member = User::where('email', 'genealogy.leaf.dana.01@efgtrack.com')->firstOrFail();

        $this->actingAs($member)
            ->get(route('team.export'))
            ->assertForbidden();
    }
}
