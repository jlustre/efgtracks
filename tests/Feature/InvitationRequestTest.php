<?php

namespace Tests\Feature;

use App\Models\InvitationRequest;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class InvitationRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_migration_grants_permissions_to_existing_administrative_roles(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = Role::findByName('admin');
        $admin->revokePermissionTo(['view invitation requests', 'manage invitation requests']);

        $migration = require database_path('migrations/2026_11_06_100000_create_invitation_requests_table.php');
        $migration->down();
        $migration->up();

        $this->assertTrue($admin->fresh()->hasPermissionTo('view invitation requests'));
        $this->assertTrue($admin->fresh()->hasPermissionTo('manage invitation requests'));
        $this->assertFalse(Role::findByName('member')->hasPermissionTo('view invitation requests'));
    }

    public function test_guest_can_submit_a_request_and_required_fields_are_validated(): void
    {
        $this->withoutVite();
        $this->get(route('invitation-requests.create'))->assertOk()->assertSee('Request an Invitation');
        $this->post(route('invitation-requests.store'), [])->assertSessionHasErrors(['full_name', 'email', 'interest_reason']);

        $this->post(route('invitation-requests.store'), [
            'full_name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'interest_reason' => 'I want to learn more.',
            'sponsor_name' => 'A sponsor',
        ])->assertRedirect(route('invitation-requests.create'))
            ->assertSessionHas('status', 'invitation-request-submitted');

        $this->assertDatabaseHas('invitation_requests', [
            'email' => 'jane@example.com',
            'status' => 'pending',
            'sponsor_name' => 'A sponsor',
        ]);
    }

    public function test_admin_can_review_and_delete_a_request_but_member_cannot(): void
    {
        $this->withoutVite();
        $this->seed(RolePermissionSeeder::class);
        $request = InvitationRequest::create([
            'full_name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'interest_reason' => 'Interested in the portal.',
            'status' => 'pending',
        ]);
        $member = User::factory()->create();
        $member->assignRole('member');
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($member)->get(route('admin.invitation-requests.index'))->assertForbidden();
        $this->actingAs($member)->patch(route('admin.invitation-requests.update-status', $request), ['status' => 'approved'])->assertForbidden();
        $this->actingAs($member)->delete(route('admin.invitation-requests.destroy', $request))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.invitation-requests.index'))->assertOk()->assertSee('Jane Doe');
        $this->actingAs($admin)->get(route('admin.invitation-requests.index', ['search' => 'not-present']))->assertOk()->assertDontSee('Jane Doe');
        $this->actingAs($admin)->get(route('admin.invitation-requests.show', $request))->assertOk()->assertSee('Interested in the portal.');
        $this->actingAs($admin)->patch(route('admin.invitation-requests.update-status', $request), ['status' => 'invalid'])->assertSessionHasErrors('status');
        $this->actingAs($admin)->patch(route('admin.invitation-requests.update-status', $request), [
            'status' => 'approved',
            'admin_notes' => 'Contact the sponsor.',
        ])->assertRedirect(route('admin.invitation-requests.show', $request));
        $this->assertDatabaseHas('invitation_requests', [
            'id' => $request->id,
            'status' => 'approved',
            'reviewed_by' => $admin->id,
            'admin_notes' => 'Contact the sponsor.',
        ]);
        $this->actingAs($admin)->delete(route('admin.invitation-requests.destroy', $request))->assertRedirect(route('admin.invitation-requests.index'));
        $this->assertSoftDeleted($request);
    }
}
