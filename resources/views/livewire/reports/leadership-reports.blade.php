<section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-slate-200 bg-slate-50 p-4">
        <div class="flex flex-wrap items-end gap-3">
            <label class="text-xs font-semibold text-slate-600">Period
                <select wire:model.live="period" class="mt-1 block rounded-md border-slate-300 text-sm">
                    <option value="monthly">Month to date</option><option value="quarterly">Quarter to date</option><option value="annual">Year to date</option>
                </select>
            </label>
            <label class="text-xs font-semibold text-slate-600">Team
                <select wire:model.live="teamId" class="mt-1 block rounded-md border-slate-300 text-sm">
                    <option value="">All visible teams</option>
                    @foreach ($report['filter_options']['teams'] as $team) <option value="{{ $team['id'] }}">{{ $team['name'] }}</option> @endforeach
                </select>
            </label>
            <label class="text-xs font-semibold text-slate-600">Rank
                <select wire:model.live="rankId" class="mt-1 block rounded-md border-slate-300 text-sm">
                    <option value="">All visible ranks</option>
                    @foreach ($report['filter_options']['ranks'] as $rank) <option value="{{ $rank['id'] }}">{{ $rank['name'] }}</option> @endforeach
                </select>
            </label>
            <label class="text-xs font-semibold text-slate-600">Role
                <select wire:model.live="role" class="mt-1 block rounded-md border-slate-300 text-sm">
                    <option value="">All visible roles</option>
                    @foreach ($report['filter_options']['roles'] as $option) <option value="{{ $option }}">{{ str($option)->headline() }}</option> @endforeach
                </select>
            </label>
            <label class="text-xs font-semibold text-slate-600">Status
                <select wire:model.live="status" class="mt-1 block rounded-md border-slate-300 text-sm">
                    <option value="">All statuses</option><option value="active">Active</option><option value="inactive">Inactive</option>
                </select>
            </label>
        </div>
        @can('export team data')
            <a href="{{ route('reports.leadership.download', ['period' => $period, 'team_id' => $teamId, 'rank_id' => $rankId, 'role' => $role, 'status' => $status]) }}" class="rounded-md bg-[#0B1F3A] px-4 py-2 text-sm font-semibold text-white">Download CSV</a>
        @endcan
    </div>
    <p class="px-4 pt-4 text-xs text-slate-500">{{ $report['period_label'] }} &middot; {{ $report['period_start']->format('M j, Y') }} &ndash; {{ $report['period_end']->format('M j, Y') }}</p>
    <div class="grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            'Members' => $report['summary']['members'],
            'New members' => $report['summary']['new_members'],
            'Onboarding average' => $report['summary']['onboarding_average'].'%',
            'Licensing average' => $report['summary']['licensing_average'].'%',
            'Apprenticeship average' => $report['summary']['apprenticeship_average'].'%',
            'Active apprenticeships' => $report['summary']['active_apprenticeships'],
            'Completed apprenticeships' => $report['summary']['completed_apprenticeships'],
            'New mentor assignments' => $report['summary']['new_mentor_assignments'],
            'Lessons completed' => $report['summary']['lessons_completed'],
            'Assessment passes' => $report['summary']['assessments_passed'],
            'Recorded rank progress' => $report['summary']['rank_progress_average'].'%',
        ] as $label => $value)
            <div class="rounded-lg border border-slate-200 p-3"><p class="text-xs text-slate-500">{{ $label }}</p><p class="mt-1 text-xl font-semibold text-slate-900">{{ $value }}</p></div>
        @endforeach
    </div>
    <div class="border-t border-slate-200 p-4">
        <div class="flex flex-wrap justify-between gap-2">
            <div>
                <h2 class="font-semibold text-slate-900">Member progress</h2>
                <p class="text-xs text-slate-500">Checklist progress uses active steps. Rank progress uses recorded requirements. Training counts and new assignments use the selected period; apprenticeship totals reflect current status. Active apprentice counts include only members in the filtered report.</p>
            </div>
            <span class="text-xs text-slate-500">Showing {{ $report['pagination']['from'] }}&ndash;{{ $report['pagination']['to'] }} of {{ $report['pagination']['total'] }}</span>
        </div>
        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="p-3">Member</th><th class="p-3">Rank / Team</th><th class="p-3">Role</th><th class="p-3">Status</th><th class="p-3">Onboarding</th><th class="p-3">Licensing</th><th class="p-3">FAP</th><th class="p-3">Active apprentices</th><th class="p-3">Lessons</th><th class="p-3">Assessment passes</th><th class="p-3">Recorded rank progress</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($report['member_rows'] as $row)
                        <tr><td class="p-3 font-semibold">{{ $row['name'] }}</td><td class="p-3">{{ $row['rank'] }}<br><span class="text-xs text-slate-500">{{ $row['team'] }}</span></td><td class="p-3">{{ $row['role'] }}</td><td class="p-3">{{ $row['status'] }}</td><td class="p-3">{{ $row['onboarding'] }}%</td><td class="p-3">{{ $row['licensing'] }}%</td><td class="p-3">{{ $row['apprenticeship'] }}%</td><td class="p-3">{{ $row['active_apprentices'] }}</td><td class="p-3">{{ $row['lessons_completed'] }}</td><td class="p-3">{{ $row['assessments_passed'] }}</td><td class="p-3">{{ $row['rank_progress'] }}%</td></tr>
                    @empty
                        <tr><td colspan="11" class="p-6 text-center text-slate-500">No members match these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($report['pagination']['has_previous'] || $report['pagination']['has_more'])
            <div class="mt-4 flex justify-end gap-2">
                <button type="button" wire:click="goToPreviousPage" @disabled(! $report['pagination']['has_previous']) class="rounded border border-slate-300 px-3 py-1 text-sm disabled:opacity-50">Previous</button>
                <button type="button" wire:click="goToNextPage" @disabled(! $report['pagination']['has_more']) class="rounded border border-slate-300 px-3 py-1 text-sm disabled:opacity-50">Next</button>
            </div>
        @endif
    </div>
</section>
