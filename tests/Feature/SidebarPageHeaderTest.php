<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\SidebarNavigation;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidebarPageHeaderTest extends TestCase
{
    use RefreshDatabase;

    public function test_sidebar_landing_pages_use_the_menu_group_and_menu_item_as_the_header(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('super-admin');

        $checked = 0;

        foreach (SidebarNavigation::groups() as $group) {
            foreach ($group['items'] as $item) {
                $response = $this->actingAs($user)->get(route($item['route'], $item['params'] ?? []));

                if (! in_array($response->status(), [200], true)) {
                    continue;
                }

                $html = $response->getContent();
                $headerGroup = $this->headerText($html, 'data-page-header-group');
                $headerTitle = $this->headerText($html, 'data-page-header-title');

                $this->assertSame($group['label'], $headerGroup, $item['label'].' header group was '.$headerGroup);
                $this->assertSame($item['label'], $headerTitle, $item['label'].' header title was '.$headerTitle);

                $checked++;
            }
        }

        $this->assertGreaterThan(40, $checked);
    }

    private function headerText(string $html, string $attribute): string
    {
        if (! preg_match('/'.$attribute.'[^>]*>(.*?)<\//s', $html, $matches)) {
            return '';
        }

        return trim(html_entity_decode(strip_tags($matches[1]), ENT_QUOTES | ENT_HTML5));
    }
}
