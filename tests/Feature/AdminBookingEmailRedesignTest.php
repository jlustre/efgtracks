<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBookingEmailRedesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_and_email_pages_use_menu_headers_and_single_active_items(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $pages = [
            ['booking-event-types', 'Booking Event Types', 'admin-management-booking-event-types', false],
            ['booking-links', 'Booking Links', 'admin-management-booking-links', false],
            ['bookings', 'Bookings', 'admin-management-bookings', false],
            ['email-templates', 'Email Templates', 'admin-management-email-templates', true],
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
                $response->assertDontSee('Update Seeder')
                    ->assertSee('No records found.');
            }

            $this->actingAs($admin)
                ->get(route('admin.management.resource.index', [$resource, 'search' => 'no-such-booking-row']))
                ->assertOk()
                ->assertSee('No records found.');
        }
    }
}
