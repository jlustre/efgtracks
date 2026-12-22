<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6">
        <x-admin-page-header
            title="CFM Certification"
            description="Review mentor readiness, certification requests, and the Certified Field Mentor roster."
        />

        <div class="overflow-hidden rounded-lg border border-slate-200 bg-gradient-to-br from-white via-slate-50 to-[#F8F3E7] shadow-sm">
            <div class="grid gap-3 p-4 sm:grid-cols-2 xl:grid-cols-4">
                <x-tracker-stat-card label="Certified CFMs" :value="number_format($summary['certified'])" subtitle="Members with the CFM role" theme="navy" />
                <x-tracker-stat-card label="Pending requests" :value="number_format($summary['pending_requests'])" subtitle="Waiting for review" theme="amber" />
                <x-tracker-stat-card label="Pending confirmations" :value="number_format($summary['pending_confirmations'])" subtitle="CFM training items to review" theme="gold" />
                <x-tracker-stat-card label="Training items" :value="number_format($summary['training_items'])" subtitle="CFM certification checklist steps" theme="cyan" />
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @if (auth()->user()->canAccessCfmManagement())
                @include('admin.dashboards.partials.destination-card', [
                    'href' => route('team.cfms'),
                    'title' => 'CFM Management',
                    'description' => 'Assign mentors, review licensed jurisdictions, and manage the CFM roster.',
                ])
            @endif
            @if ($cfmTrainingTypeId)
                @include('admin.dashboards.partials.destination-card', [
                    'href' => route('admin.management.resource.index', ['checklists', 'checklist_type' => $cfmTrainingTypeId]),
                    'title' => 'CFM Training Checklist',
                    'description' => 'Manage the certification training steps members complete before requesting CFM status.',
                ])
            @endif
            @if (auth()->user()->can('manage training'))
                @include('admin.dashboards.partials.destination-card', [
                    'href' => route('admin.training.index'),
                    'title' => 'Training Setup',
                    'description' => 'Open the academy builder for CFM certification courses and learning paths.',
                ])
            @endif
            @include('admin.dashboards.partials.destination-card', [
                'href' => route('cfm-training.index'),
                'title' => 'CFM Training Tracker',
                'description' => 'Open the member CFM training tracker to review submitted checklist items.',
            ])
        </div>

        <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-4 py-3">
                <h2 class="text-sm font-semibold text-[#0B1F3A]">Certification requests</h2>
                <p class="mt-1 text-xs text-slate-600">Pending, approved, and rejected CFM certification requests.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Member</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Requested</th>
                            <th class="px-4 py-3">Reviewer</th>
                            <th class="px-4 py-3">Notes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($requests as $request)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-[#0B1F3A]">{{ $request->member_name ?: 'N/A' }}</div>
                                    <div class="mt-1 text-xs text-slate-500">{{ $request->member_email ?: 'N/A' }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-700">
                                        {{ str($request->status)->replace('_', ' ')->title() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-slate-700">
                                    {{ $request->created_at ? \Illuminate\Support\Carbon::parse($request->created_at)->format('M j, Y') : 'N/A' }}
                                </td>
                                <td class="px-4 py-3 text-slate-700">{{ $request->reviewer_name ?: '—' }}</td>
                                <td class="max-w-sm px-4 py-3 text-slate-600">
                                    <span class="line-clamp-2">{{ $request->review_notes ?: ($request->request_notes ?: '—') }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-sm text-slate-500">
                                    No CFM certification requests have been submitted yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-4 py-3">
                <h2 class="text-sm font-semibold text-[#0B1F3A]">Certified Field Mentors</h2>
                <p class="mt-1 text-xs text-slate-600">Members currently assigned the Certified Field Mentor role.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Rank</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($certifiedCfms as $cfm)
                            <tr>
                                <td class="px-4 py-3 font-semibold text-[#0B1F3A]">{{ $cfm->name }}</td>
                                <td class="px-4 py-3 text-slate-700">{{ $cfm->email }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full bg-[#0B1F3A] px-2 py-1 text-xs font-semibold text-white">{{ $cfm->rank?->code ?: 'N/A' }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full {{ $cfm->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }} px-2 py-1 text-xs font-semibold">
                                        {{ $cfm->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-10 text-center text-sm text-slate-500">
                                    No Certified Field Mentors are assigned yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
