<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6">
        @include('admin.dashboards.partials.page-header', [
            'title' => 'Agency Owner Dashboard',
            'description' => 'Agency-level controls for users, ranks, teams, licensing progress, training, mentorship, and announcements.',
        ])

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @include('admin.dashboards.partials.destination-card', [
                'href' => route('admin.users.index'),
                'title' => 'Agency Users',
                'description' => 'Change member role, rank, and team assignment.',
            ])
            @include('admin.dashboards.partials.destination-card', [
                'href' => route('admin.training.index'),
                'title' => 'Training Operations',
                'description' => 'Review training readiness and publishing queues.',
            ])
            @include('admin.dashboards.partials.destination-card', [
                'href' => route('admin.cfm.index'),
                'title' => 'CFM Certification',
                'description' => 'Monitor mentor readiness and approval workflow.',
            ])
        </div>
    </div>
</x-app-layout>
