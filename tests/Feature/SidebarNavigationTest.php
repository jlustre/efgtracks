<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\User;
use Database\Seeders\ProspectFunnelSeeder;
use Database\Seeders\ProspectLookupSeeder;
use Database\Seeders\RolePermissionSeeder;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SidebarNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_navigation_shell_is_persistent_and_active_state_is_rendered_outside_it(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('member');
        Profile::query()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('messages.index'))->assertOk();
        $document = new DOMDocument;
        @$document->loadHTML($response->getContent());
        $xpath = new DOMXPath($document);

        $this->assertSame(1, $xpath->query('//*[@x-persist="efg-sidebar-'.$user->id.'"]')->length);
        $this->assertSame(1, $xpath->query('//*[@x-persist="efg-topbar-'.$user->id.'"]')->length);
        $this->assertSame(1, $xpath->query('//*[@id="efg-sidebar-state" and not(ancestor::*[@x-persist])]')->length);
        $this->assertSame(1, $xpath->query('//*[@id="efg-topbar-state" and not(ancestor::*[@x-persist])]')->length);
        $this->assertContains('my-workspace-my-messages', json_decode($xpath->query('//*[@id="efg-sidebar-state"]')->item(0)->getAttribute('data-active-items'), true));
    }

    public function test_topbar_keeps_the_brand_available_when_the_sidebar_is_hidden(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('member');
        Profile::query()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('dashboard'))->assertOk();
        $document = new DOMDocument;
        @$document->loadHTML($response->getContent());
        $xpath = new DOMXPath($document);

        $brand = $xpath->query('//*[@x-persist="efg-topbar-'.$user->id.'"]//*[@data-shell-brand]')->item(0);
        $this->assertNotNull($brand);
        $this->assertStringContainsString('EFGTracks', $brand->textContent);
        $this->assertStringContainsString('Experior Team Portal', $brand->textContent);
        $this->assertStringContainsString('sidebarCollapsed', $brand->getAttribute('x-show'));
        $this->assertStringContainsString('sidebarOpen', $brand->getAttribute('x-show'));
        $this->assertSame(url('/'), $brand->getAttribute('href'));
        $this->assertTrue($brand->hasAttribute('wire:navigate'));

        $sidebarBrand = $xpath->query('//*[@x-persist="efg-sidebar-'.$user->id.'"]//*[@data-sidebar-brand]')->item(0);
        $this->assertNotNull($sidebarBrand);
        $this->assertStringContainsString('Experior Team Portal', $sidebarBrand->textContent);
        $this->assertSame(url('/'), $sidebarBrand->getAttribute('href'));
        $this->assertTrue($sidebarBrand->hasAttribute('wire:navigate'));
    }

    public function test_landing_page_is_the_public_welcome_route(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('EFGTracks.com | Elite Financial Growth Leadership Platform', false);
    }

    public function test_group_selector_only_lists_accessible_groups_and_shows_the_active_group(): void
    {
        $this->seed(RolePermissionSeeder::class);
        Role::findByName('member')->revokePermissionTo('view crm funnels');

        $user = User::factory()->create();
        $user->assignRole('member');
        Profile::query()->create(['user_id' => $user->id, 'is_efg_active_associate' => true]);

        $response = $this->actingAs($user)->get(route('dashboard'))->assertOk();

        $document = new DOMDocument;
        @$document->loadHTML($response->getContent());
        $xpath = new DOMXPath($document);

        $this->assertSame(1, $xpath->query('//select[@data-sidebar-group-select]/option[@value="my-workspace" and @selected]')->length);
        $this->assertSame(0, $xpath->query('//select[@data-sidebar-group-select]/option[@value="crm-funnel-system"]')->length);
        $this->assertSame(1, $xpath->query('//*[@data-sidebar-group-panel and not(@hidden) and @data-sidebar-group="my-workspace"]')->length);
        $this->assertSame(1, $xpath->query('//*[@data-sidebar-group-panel and not(@hidden)]')->length);
        $this->assertSame(route('dashboard'), $xpath->query('//*[@data-sidebar-group-panel and @data-sidebar-group="my-workspace"]/a[1]')->item(0)->getAttribute('href'));
        $this->assertSame(route('onboarding.index'), $xpath->query('//*[@data-sidebar-group-panel and @data-sidebar-group="my-progress"]/a[1]')->item(0)->getAttribute('href'));

        $response = $this->actingAs($user)->get(route('onboarding.index'))->assertOk();
        @$document->loadHTML($response->getContent());
        $xpath = new DOMXPath($document);

        $this->assertSame(1, $xpath->query('//select[@data-sidebar-group-select]/option[@value="my-progress" and @selected]')->length);
        $this->assertSame(1, $xpath->query('//*[@data-sidebar-group-panel and not(@hidden) and @data-sidebar-group="my-progress"]')->length);
        $this->assertSame(1, $xpath->query('//*[@data-sidebar-group-panel and not(@hidden)]')->length);
    }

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
            ->assertSee('My Workspace', false)
            ->assertSee('My Dashboard', false)
            ->assertSee('My Profile', false)
            ->assertSee('My Tasks', false)
            ->assertSee('My Invites', false)
            ->assertSee('My Calendar', false)
            ->assertSee('My Appointments', false)
            ->assertSee('data-sidebar-group="my-workspace"', false)
            ->assertSee('My Messages', false)
            ->assertSee('data-sidebar-icon="home"', false)
            ->assertSee('data-sidebar-icon="user"', false)
            ->assertSee('data-sidebar-icon="chat"', false)
            ->assertDontSee('data-sidebar-icon="dot"', false)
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
            ->assertSee('My Workspace', false)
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
            ->assertSee('value="my-workspace" selected', false)
            ->assertSee('data-server-active-item="my-workspace-my-messages"', false);
    }

    public function test_sidebar_groups_are_organized_by_relevancy(): void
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
            ->assertSee('data-sidebar-group="my-workspace"', false)
            ->assertSee('data-sidebar-group="my-progress"', false)
            ->assertSee('data-sidebar-group="learning-resources"', false)
            ->assertDontSee('data-sidebar-group="performance"', false)
            ->assertSee('data-sidebar-group="prospect-management"', false)
            ->assertSee('data-sidebar-group="my-team"', false)
            ->assertSee('data-sidebar-group="communications"', false)
            ->assertSee('My Progress', false)
            ->assertSee('Learning &amp; Resources', false)
            ->assertSee('Goals &amp; Performance', false)
            ->assertSee('Production Dashboard', false)
            ->assertSee('Rank Advancement', false)
            ->assertSee('FNA Management', false)
            ->assertSee('Summary', false)
            ->assertSee('Follow-Up Center', false)
            ->assertSee('Activity Logs', false)
            ->assertSee('Recruiting Pipeline', false)
            ->assertSee('Sales Pipeline', false)
            ->assertDontSee('Pipeline Board', false)
            ->assertSee('Access Manager', false)
            ->assertSee('Analytics &amp; Goals', false)
            ->assertDontSee('data-sidebar-group="trackers"', false);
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

    public function test_checklists_hub_marks_the_checklists_sidebar_item_active(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('super-admin');

        $this->actingAs($user)
            ->get(route('admin.checklists.index'))
            ->assertOk()
            ->assertSee('data-server-active-item="admin-management-checklists"', false)
            ->assertSee('data-sidebar-icon="clipboard-check"', false)
            ->assertDontSee('data-sidebar-icon="dot"', false);

        $this->actingAs($user)
            ->get(route('admin.management.resource.index', 'checklists'))
            ->assertOk()
            ->assertSee('data-server-active-item="admin-management-checklists"', false);

        $this->actingAs($user)
            ->get(route('admin.management.resource.index', 'tasks'))
            ->assertOk()
            ->assertSee('data-server-active-item="admin-management-tasks"', false)
            ->assertDontSee('data-server-active-item="admin-management-checklists"', false);
    }
}
