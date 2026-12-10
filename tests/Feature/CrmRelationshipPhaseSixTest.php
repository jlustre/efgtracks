<?php

namespace Tests\Feature;

use App\Livewire\Prospects\ProspectOpportunityManager;
use App\Models\Contact;
use App\Models\ContactReferral;
use App\Models\Prospect;
use App\Models\ProspectAppointment;
use App\Models\RecruitingOpportunity;
use App\Models\SalesOpportunity;
use App\Models\User;
use App\Services\Prospects\CrmRelationshipExpansionService;
use App\Services\Prospects\ProspectCalendarBridge;
use App\Services\Prospects\ProspectFunnelService;
use App\Services\Prospects\ProspectOpportunityService;
use Database\Seeders\CalendarModuleSeeder;
use Database\Seeders\ProspectFunnelSeeder;
use Database\Seeders\ProspectLookupSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class CrmRelationshipPhaseSixTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RolePermissionSeeder::class,
            ProspectLookupSeeder::class,
            ProspectFunnelSeeder::class,
            CalendarModuleSeeder::class,
        ]);

        $this->owner = User::factory()->create();
        $this->owner->assignRole('member');
    }

    public function test_prospect_can_sync_to_contact_and_dual_opportunities_idempotently(): void
    {
        $prospect = $this->prospect('both');

        $payload = app(CrmRelationshipExpansionService::class)->syncProspect($prospect);
        $secondPayload = app(CrmRelationshipExpansionService::class)->syncProspect($prospect->fresh());

        $this->assertInstanceOf(Contact::class, $payload['contact']);
        $this->assertInstanceOf(SalesOpportunity::class, $payload['sales_opportunity']);
        $this->assertInstanceOf(RecruitingOpportunity::class, $payload['recruiting_opportunity']);
        $this->assertSame($payload['contact']->id, $secondPayload['contact']->id);
        $this->assertSame($payload['sales_opportunity']->id, $secondPayload['sales_opportunity']->id);
        $this->assertSame($payload['recruiting_opportunity']->id, $secondPayload['recruiting_opportunity']->id);

        $prospect->refresh();

        $this->assertSame($payload['contact']->id, $prospect->contact_id);
        $this->assertSame($payload['sales_opportunity']->id, $prospect->sales_opportunity_id);
        $this->assertSame($payload['recruiting_opportunity']->id, $prospect->recruiting_opportunity_id);
        $this->assertDatabaseHas('contacts', [
            'id' => $prospect->contact_id,
            'source_prospect_id' => $prospect->id,
            'email' => 'phase.six@example.com',
        ]);
    }

    public function test_referrals_are_formal_records_between_contacts_and_prospects(): void
    {
        $service = app(CrmRelationshipExpansionService::class);
        $referrer = $this->prospect('insurance', 'Referral', 'Partner');
        $referred = $this->prospect('recruiting', 'Referred', 'Candidate');

        $service->syncProspect($referrer);
        $service->syncProspect($referred);

        $referral = $service->referralFromProspects(
            referred: $referred->fresh(),
            referrer: $referrer->fresh(),
            sourceLabel: 'Client referral',
            notes: 'Introduced after a policy review.',
        );

        $this->assertInstanceOf(ContactReferral::class, $referral);
        $this->assertSame($referrer->id, $referral->referrer_prospect_id);
        $this->assertSame($referred->id, $referral->referred_prospect_id);
        $this->assertSame('recruiting', $referral->referral_type);
        $this->assertSame('Client referral', $referral->source_label);
    }

    public function test_calendar_events_link_to_contact_and_opportunity_when_synced(): void
    {
        $prospect = $this->prospect('insurance');
        app(CrmRelationshipExpansionService::class)->syncProspect($prospect);

        $appointment = ProspectAppointment::create([
            'prospect_id' => $prospect->id,
            'owner_id' => $this->owner->id,
            'scheduled_at' => now()->addDay()->setTime(10, 0),
            'timezone' => 'America/Vancouver',
            'purpose' => 'Phase 6 opportunity meeting',
            'status' => 'scheduled',
        ]);

        $event = app(ProspectCalendarBridge::class)->pushAppointment($appointment);

        $this->assertSame($prospect->id, $event->related_prospect_id);
        $this->assertSame($prospect->fresh()->contact_id, $event->related_contact_id);
        $this->assertSame($prospect->fresh()->sales_opportunity_id, $event->related_sales_opportunity_id);
        $this->assertNull($event->related_recruiting_opportunity_id);
    }

    public function test_prospect_updates_preserve_forecasts_and_only_win_the_matching_opportunity(): void
    {
        $service = app(ProspectFunnelService::class);
        $prospect = $service->createProspect($this->owner, [
            'funnel_type' => 'both',
            'first_name' => 'Jordan',
            'last_name' => 'Reed',
            'email' => 'jordan@example.com',
            'interest_level' => 'warm',
            'status' => 'active',
        ]);
        $this->assertNotNull($prospect->contact_id);
        $this->assertNotNull($prospect->sales_opportunity_id);
        $this->assertNotNull($prospect->recruiting_opportunity_id);

        $prospect->salesOpportunity->update(['probability' => 81, 'estimated_value' => 25000]);
        $prospect = $service->updateProspect($prospect, $this->owner, [
            'email' => 'updated@example.com',
            'interest_level' => 'hot',
            'converted_to' => 'pending',
        ]);
        $this->assertSame('updated@example.com', $prospect->contact->email);
        $this->assertSame(81, (int) $prospect->salesOpportunity->probability);
        $this->assertSame('25000.00', $prospect->salesOpportunity->estimated_value);
        $this->assertSame('open', $prospect->salesOpportunity->status);
        $this->assertSame('open', $prospect->recruitingOpportunity->status);

        $prospect = $service->updateProspect($prospect, $this->owner, [
            'converted_to' => 'client',
            'conversion_at' => now(),
        ]);
        $this->assertSame('won', $prospect->salesOpportunity->status);
        $this->assertSame('open', $prospect->recruitingOpportunity->status);
        $this->assertNotNull($prospect->salesOpportunity->closed_at);
        $this->assertNull($prospect->recruitingOpportunity->closed_at);

        $prospect = $service->updateProspect($prospect, $this->owner, [
            'converted_to' => null,
            'pipeline_stage_id' => DB::table('pipeline_stages')->where('slug', 'closed-lost')->value('id'),
        ]);
        $this->assertSame('lost', $prospect->salesOpportunity->status);
        $this->assertSame('lost', $prospect->recruitingOpportunity->status);
        $this->assertNotNull($prospect->recruitingOpportunity->closed_at);
    }

    public function test_legacy_prospect_forecasts_can_be_saved_and_validated(): void
    {
        $prospect = $this->prospect('both');
        $this->assertNull($prospect->contact_id);

        Livewire::actingAs($this->owner)
            ->test(ProspectOpportunityManager::class, ['prospect' => $prospect])
            ->assertSee('Sales opportunity')
            ->assertSee('Recruiting opportunity')
            ->set('salesProbability', '101')
            ->call('save')
            ->assertHasErrors(['sales_probability'])
            ->set('estimatedValue', '125000')
            ->set('salesProbability', '60')
            ->set('recruitingProbability', '70')
            ->set('expectedCloseAt', '2027-01-15')
            ->set('expectedStartAt', '2027-02-15')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Opportunity forecast saved.')
            ->assertSee('75,000.00');

        $prospect->refresh();
        $this->assertNotNull($prospect->contact_id);
        $this->assertSame('125000.00', $prospect->salesOpportunity->estimated_value);
        $this->assertSame(60, (int) $prospect->salesOpportunity->probability);
        $this->assertSame(70, (int) $prospect->recruitingOpportunity->probability);

        app(ProspectOpportunityService::class)->saveForecast($prospect, $this->owner, ['lost_reason' => 'Not now']);
        $this->assertSame('125000.00', $prospect->salesOpportunity->fresh()->estimated_value);
        $this->assertSame('2027-02-15', $prospect->recruitingOpportunity->fresh()->expected_start_at->toDateString());
    }

    public function test_another_member_cannot_manage_forecasts(): void
    {
        $prospect = $this->prospect('insurance');
        $other = User::factory()->create();
        $other->assignRole('member');

        Livewire::actingAs($other)
            ->test(ProspectOpportunityManager::class, ['prospect' => $prospect])
            ->assertForbidden();
    }

    public function test_legacy_forecast_displays_the_default_probability_after_saving(): void
    {
        $prospect = $this->prospect('insurance');

        Livewire::actingAs($this->owner)
            ->test(ProspectOpportunityManager::class, ['prospect' => $prospect])
            ->set('estimatedValue', '1000')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('salesProbability', '75')
            ->assertSee('750.00');
    }

    public function test_pipeline_catalog_seeding_preserves_existing_custom_funnel_stages(): void
    {
        $funnelId = DB::table('prospect_funnels')->where('key', 'insurance')->value('id');
        DB::table('prospect_funnel_stages')->insert([
            'prospect_funnel_id' => $funnelId,
            'name' => 'Custom legacy stage',
            'slug' => 'custom-legacy-stage',
            'sort_order' => 999,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('prospect_funnel_stages')->where('prospect_funnel_id', $funnelId)->where('slug', 'qualified-sales-prospect')
            ->update(['name' => 'Customized stage', 'auto_task_template' => '{"title":"Custom task"}']);

        $this->seed(ProspectFunnelSeeder::class);

        $this->assertDatabaseHas('prospect_funnel_stages', [
            'prospect_funnel_id' => $funnelId,
            'slug' => 'custom-legacy-stage',
        ]);
        $this->assertDatabaseHas('prospect_funnel_stages', [
            'prospect_funnel_id' => $funnelId,
            'slug' => 'qualified-sales-prospect',
            'name' => 'Customized stage',
            'auto_task_template' => '{"title":"Custom task"}',
        ]);
        $this->assertDatabaseHas('pipeline_stages', ['slug' => 'registration-link-sent']);
    }

    private function prospect(string $funnelType, string $firstName = 'Phase', string $lastName = 'Six'): Prospect
    {
        $funnelKey = $funnelType === 'recruiting' ? 'recruiting' : 'insurance';

        return Prospect::create([
            'owner_id' => $this->owner->id,
            'prospect_source_id' => DB::table('prospect_sources')->where('name', 'Referral')->value('id'),
            'prospect_funnel_id' => DB::table('prospect_funnels')->where('key', $funnelKey)->value('id'),
            'pipeline_stage_id' => DB::table('pipeline_stages')->where('slug', 'new-lead')->value('id'),
            'funnel_type' => $funnelType,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => strtolower($firstName).'.'.strtolower($lastName).'@example.com',
            'phone' => '555-0100',
            'city' => 'Vancouver',
            'country' => 'Canada',
            'interest_level' => 'hot',
            'priority' => 'high',
            'referral_source_name' => 'Referral Partner',
            'status' => 'active',
        ]);
    }
}
