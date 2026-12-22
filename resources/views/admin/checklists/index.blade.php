<x-app-layout>
    @php
        $checklistCounts = [
            'types' => \Illuminate\Support\Facades\DB::table('checklist_types')->whereNull('deleted_at')->count(),
            'instructions' => \Illuminate\Support\Facades\DB::table('checklist_instructions')->whereNull('deleted_at')->count(),
            'items' => \Illuminate\Support\Facades\DB::table('checklists')->whereNull('deleted_at')->count(),
        ];
    @endphp

    <div class="mx-auto max-w-7xl space-y-6">
        <x-admin-page-header
            title="Checklists"
            description="Unified checklist administration for onboarding, licensing, FAP, CFM training, mentoring, and future checklist types."
        />

        <div class="overflow-hidden rounded-lg border border-slate-200 bg-gradient-to-br from-white via-slate-50 to-[#F8F3E7] shadow-sm">
            <div class="grid gap-3 p-4 sm:grid-cols-3">
                <x-tracker-stat-card label="Checklist types" :value="number_format($checklistCounts['types'])" subtitle="Programs and categories" theme="navy" />
                <x-tracker-stat-card label="Instructions" :value="number_format($checklistCounts['instructions'])" subtitle="Help shown during completion" theme="gold" />
                <x-tracker-stat-card label="Checklist items" :value="number_format($checklistCounts['items'])" subtitle="Steps across every program" theme="cyan" />
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @include('admin.dashboards.partials.destination-card', [
                'href' => route('admin.management.resource.index', 'checklist-types'),
                'title' => 'Checklist Types',
                'description' => 'Define checklist categories such as onboarding, FAP, CFM training, mentoring, and licensing.',
            ])
            @include('admin.dashboards.partials.destination-card', [
                'href' => route('admin.management.resource.index', 'checklist-instructions'),
                'title' => 'Checklist Instructions',
                'description' => 'Rich-text help content, manual links, and reference URLs shown while members complete each checklist.',
            ])
            @include('admin.dashboards.partials.destination-card', [
                'href' => route('admin.management.resource.index', 'checklists'),
                'title' => 'Checklist Items',
                'description' => 'Manage all checklist steps and items across onboarding, licensing, FAP, CFM training, and CFM mentoring.',
            ])
        </div>
    </div>
</x-app-layout>
