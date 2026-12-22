<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6">
        @include('admin.dashboards.partials.page-header', [
            'title' => 'Certified Field Mentor Workspace',
            'description' => 'Mentor-focused workspace for assigned apprentices, notes, sessions, and Field Apprenticeship Program progress.',
        ])

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @include('admin.dashboards.partials.destination-card', [
                'href' => route('apprenticeship.index'),
                'title' => 'Apprentice Roster',
                'description' => 'View apprentices assigned to you.',
            ])
            @include('admin.dashboards.partials.destination-card', [
                'href' => route('training.index'),
                'title' => 'Mentor Training',
                'description' => 'Review training connected to apprenticeship.',
            ])
            @include('admin.dashboards.partials.destination-card', [
                'href' => route('resources.index'),
                'title' => 'Mentor Resources',
                'description' => 'Access field support materials.',
            ])
        </div>
    </div>
</x-app-layout>
