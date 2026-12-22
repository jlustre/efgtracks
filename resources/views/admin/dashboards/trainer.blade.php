<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6">
        @include('admin.dashboards.partials.page-header', [
            'title' => 'Trainer Workspace',
            'description' => 'Training and assessment workspace for modules, lessons, assessments, and learning progress.',
        ])

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @include('admin.dashboards.partials.destination-card', [
                'href' => route('admin.training.index'),
                'title' => 'Training Manager',
                'description' => 'Create and organize training modules.',
            ])
            @include('admin.dashboards.partials.destination-card', [
                'href' => route('assessments.index'),
                'title' => 'Assessments',
                'description' => 'Review testing and evaluation flow.',
            ])
            @include('admin.dashboards.partials.destination-card', [
                'href' => route('resources.index'),
                'title' => 'Training Resources',
                'description' => 'Manage supporting resource material.',
            ])
        </div>
    </div>
</x-app-layout>
