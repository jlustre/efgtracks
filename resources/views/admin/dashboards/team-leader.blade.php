<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6">
        @include('admin.dashboards.partials.page-header', [
            'title' => 'Team Leader Workspace',
            'description' => 'Team visibility for onboarding, licensing, rank advancement, mentor assignment, and apprentice progress.',
        ])

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @include('admin.dashboards.partials.destination-card', [
                'href' => route('team.index'),
                'title' => 'My Team',
                'description' => 'View team hierarchy and member progress.',
            ])
            @include('admin.dashboards.partials.destination-card', [
                'href' => route('rank-advancement.index'),
                'title' => 'Rank Advancement',
                'description' => 'Review rank progress and bottlenecks.',
            ])
            @include('admin.dashboards.partials.destination-card', [
                'href' => route('apprenticeship.index'),
                'title' => 'Apprenticeship',
                'description' => 'Track CFM assignments and apprentice status.',
            ])
        </div>
    </div>
</x-app-layout>
