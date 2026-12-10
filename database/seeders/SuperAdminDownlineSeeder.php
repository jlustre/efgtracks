<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\Rank;
use App\Models\User;
use App\Services\DownlineHierarchyService;
use App\Support\LocationOptions;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Expands the super-admin demo account's own downline with a handful of
 * additional leaders and their direct reports, so the team/genealogy
 * pages have more than the couple of manually created accounts
 * to render when testing as super-admin@efgtrack.com.
 */
class SuperAdminDownlineSeeder extends Seeder
{
    private const ROOT_EMAIL = 'super-admin@efgtrack.com';

    /** @var list<string> */
    private const FIRST_NAMES = [
        'Marcus', 'Elena', 'Trevor', 'Paloma', 'Dante', 'Soraya', 'Miles', 'Keisha',
        'Arjun', 'Lucia', 'Owen', 'Nadia', 'Preston', 'Ivy', 'Rowan', 'Camille',
    ];

    /** @var list<string> */
    private const LAST_NAMES = [
        'Delgado', 'Whitfield', 'Okafor', 'Marsh', 'Villanueva', 'Chapman', 'Dubois',
        'Okoro', 'Fontaine', 'Harlow', 'Mercer', 'Abiodun', 'Castellano', 'Hartwell',
    ];

    private int $randomSeed = 9001;

    private int $memberSequence = 0;

    /** @var list<User> */
    private array $createdUsers = [];

    public function run(): void
    {
        $root = User::where('email', self::ROOT_EMAIL)->first();

        if (! $root) {
            $this->command?->warn('SuperAdminDownlineSeeder skipped: '.self::ROOT_EMAIL.' not found.');

            return;
        }

        $rankIds = Rank::query()->pluck('id', 'code')->all();

        $leaders = [
            $this->seedUser('team.north@efgtrack.com', 'Marcus Delgado', 'SM', 'team-leader', $root, $rankIds, 18),
            $this->seedUser('team.south@efgtrack.com', 'Elena Whitfield', 'SFA', 'certified-field-mentor', $root, $rankIds, 15),
            $this->seedUser('team.east@efgtrack.com', 'Trevor Okafor', 'SFA', 'trainer', $root, $rankIds, 12),
        ];

        foreach ($leaders as $leader) {
            $directCount = $this->randomInt(2, 4);

            for ($i = 1; $i <= $directCount; $i++) {
                $this->seedUser(
                    email: $this->nextEmail('team'),
                    name: $this->randomName(),
                    rankCode: $i % 3 === 0 ? 'SFA' : 'FA',
                    role: 'member',
                    sponsor: $leader,
                    rankIds: $rankIds,
                    joinedMonthsAgo: $this->randomInt(2, 14),
                );
            }
        }

        $this->seedProfiles();

        app(DownlineHierarchyService::class)->rebuild();
    }

    private function seedUser(
        string $email,
        string $name,
        string $rankCode,
        string $role,
        User $sponsor,
        array $rankIds,
        int $joinedMonthsAgo,
    ): User {
        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make('Password123'),
                'rank_id' => $rankIds[$rankCode] ?? $rankIds['FA'],
                'team_id' => $sponsor->team_id,
                'sponsor_id' => $sponsor->id,
                'mentor_id' => $sponsor->id,
                'is_active' => true,
                'joined_at' => now()->subMonths($joinedMonthsAgo),
                'last_login_at' => now()->subDays(max(1, $joinedMonthsAgo % 14)),
            ],
        );

        if (! $user->hasRole($role)) {
            $user->assignRole($role);
        }

        $this->createdUsers[] = $user;

        return $user;
    }

    private function seedProfiles(): void
    {
        $countries = [
            ['Canada', 'Calgary', 'Canada Mountain Time'],
            ['United States', 'Austin', 'CST'],
            ['Philippines', 'Manila', 'Philippines Time'],
        ];

        foreach ($this->createdUsers as $index => $user) {
            [$countryName, $city, $timezoneCode] = $countries[$index % count($countries)];

            Profile::updateOrCreate(
                ['user_id' => $user->id],
                LocationOptions::profileAttributesForStorage([
                    'phone' => '555-02'.str_pad((string) ($index % 100), 2, '0', STR_PAD_LEFT),
                    'city' => $city,
                    'country_id' => LocationOptions::resolveCountryId($countryName),
                    'timezone_id' => LocationOptions::resolveTimezoneId($timezoneCode),
                    'license_number' => $index % 3 === 0 ? 'LIC-'.$user->id.'-EFG' : null,
                    'efg_associate_id' => 'EFG-'.$user->id,
                    'is_efg_active_associate' => true,
                    'recruited_at' => $user->joined_at,
                ])
            );
        }
    }

    private function randomInt(int $min, int $max): int
    {
        if ($min >= $max) {
            return $min;
        }

        $this->randomSeed = (1103515245 * $this->randomSeed + 12345) & 0x7fffffff;

        return $min + ($this->randomSeed % ($max - $min + 1));
    }

    private function randomName(): string
    {
        $first = self::FIRST_NAMES[$this->randomInt(0, count(self::FIRST_NAMES) - 1)];
        $last = self::LAST_NAMES[$this->randomInt(0, count(self::LAST_NAMES) - 1)];

        return "{$first} {$last}";
    }

    private function nextEmail(string $branch): string
    {
        $this->memberSequence++;

        return sprintf('superadmin.%s.%03d@efgtrack.com', $branch, $this->memberSequence);
    }
}
