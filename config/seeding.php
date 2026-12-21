<?php

use Database\Seeders\BookingSchedulingSeeder;
use Database\Seeders\CalendarModuleSeeder;
use Database\Seeders\CfmEffectivenessSeeder;
use Database\Seeders\CfmManagementSeeder;
use Database\Seeders\ChecklistInstructionSeeder;
use Database\Seeders\ChecklistSeeder;
use Database\Seeders\ChecklistTypeSeeder;
use Database\Seeders\ComplianceLifecycleSeeder;
use Database\Seeders\CountrySeeder;
use Database\Seeders\CrmDemoSeeder;
use Database\Seeders\CrmFunnelSeeder;
use Database\Seeders\DailyQuoteSeeder;
use Database\Seeders\DownlineManagementSeeder;
use Database\Seeders\EmailTemplateSeeder;
use Database\Seeders\EmailTemplateTokenSeeder;
use Database\Seeders\FinanceCategorySeeder;
use Database\Seeders\GoalBadgeSeeder;
use Database\Seeders\GoalCategorySeeder;
use Database\Seeders\GoalTemplateSeeder;
use Database\Seeders\MessagingModuleSeeder;
use Database\Seeders\NotificationConfigSeeder;
use Database\Seeders\NotificationsSeeder;
use Database\Seeders\ProfileCompletionFieldSeeder;
use Database\Seeders\ProspectDemoSeeder;
use Database\Seeders\ProspectFunnelSeeder;
use Database\Seeders\ProspectLookupSeeder;
use Database\Seeders\PublicHolidayCalendarSeeder;
use Database\Seeders\RankRequirementSeeder;
use Database\Seeders\RankSeeder;
use Database\Seeders\RecognitionBadgeSeeder;
use Database\Seeders\ResourceDocumentSeeder;
use Database\Seeders\ResourceVideoSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\StateProvinceSeeder;
use Database\Seeders\SupportModuleSeeder;
use Database\Seeders\SystemTaskAssignorSeeder;
use Database\Seeders\TaskCategorySeeder;
use Database\Seeders\TaskManagementSeeder;
use Database\Seeders\TaskScenarioSeeder;
use Database\Seeders\TaskSeeder;
use Database\Seeders\TeamSeeder;
use Database\Seeders\TimezoneSeeder;
use Database\Seeders\TrainingAcademySeeder;
use Database\Seeders\UserCalendarPreferenceSeeder;
use Database\Seeders\UsersSeeder;

return [

    /*
    |--------------------------------------------------------------------------
    | Transactional seeding default
    |--------------------------------------------------------------------------
    |
    | When true, DatabaseSeeder runs transactional (demo/fixture) seeders after
    | structural seeders. Override per run with --seed-transactional or
    | --no-seed-transactional on migrate:fresh, migrate:refresh, or db:seed.
    |
    */

    'run_transactional' => env('SEED_TRANSACTIONAL', false),

    /*
    |--------------------------------------------------------------------------
    | Structural seeders
    |--------------------------------------------------------------------------
    |
    | Reference data, roles, templates, and configuration required in every
    | environment (including production after migrate --seed).
    |
    */

    'structural' => [
        RankSeeder::class,
        RankRequirementSeeder::class,
        RolePermissionSeeder::class,
        FinanceCategorySeeder::class,
        EmailTemplateSeeder::class,
        EmailTemplateTokenSeeder::class,
        CountrySeeder::class,
        StateProvinceSeeder::class,
        TimezoneSeeder::class,
        TeamSeeder::class,
        ChecklistTypeSeeder::class,
        ChecklistInstructionSeeder::class,
        ChecklistSeeder::class,
        ProspectLookupSeeder::class,
        ProspectFunnelSeeder::class,
        CrmFunnelSeeder::class,
        UsersSeeder::class,
        SystemTaskAssignorSeeder::class,
        PublicHolidayCalendarSeeder::class,
        ProfileCompletionFieldSeeder::class,
        GoalCategorySeeder::class,
        TaskCategorySeeder::class,
        TaskSeeder::class,
        GoalTemplateSeeder::class,
        GoalBadgeSeeder::class,
        CfmEffectivenessSeeder::class,
        ComplianceLifecycleSeeder::class,
        SupportModuleSeeder::class,
        NotificationConfigSeeder::class,
        RecognitionBadgeSeeder::class,
        ResourceDocumentSeeder::class,
        ResourceVideoSeeder::class,
        TrainingAcademySeeder::class,
        DailyQuoteSeeder::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Transactional seeders
    |--------------------------------------------------------------------------
    |
    | Demo users, sample records, and module fixtures for local/staging only.
    |
    */

    'transactional' => [
        TaskScenarioSeeder::class,
        TaskManagementSeeder::class,
        DownlineManagementSeeder::class,
        CfmManagementSeeder::class,
        ProspectDemoSeeder::class,
        CrmDemoSeeder::class,
        CalendarModuleSeeder::class,
        MessagingModuleSeeder::class,
        UserCalendarPreferenceSeeder::class,
        BookingSchedulingSeeder::class,
        NotificationsSeeder::class,
        // Database\Seeders\CommunicationHubDemoSeeder::class,
    ],

];
