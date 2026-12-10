<div class="space-y-6">
    @php
        $filters = [
            'all' => 'All', 'active' => 'Active', 'new' => 'New', 'at_risk' => 'At risk',
            'fap' => 'FAP', 'licensing' => 'Licensing', 'promotion_ready' => 'Promotion ready',
            'needs_contact' => 'Needs contact', 'inactive' => 'Inactive',
        ];
        $portalParams = $cfm && $isAdmin && $cfm->id !== auth()->id() ? ['cfm' => $cfm->id] : [];
    @endphp

    <section class="rounded-xl bg-slate-900 p-6 text-white shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-amber-300">Mentoring &amp; CFM</p>
                <h1 class="mt-2 text-2xl font-semibold">My Trainees</h1>
                <p class="mt-2 text-sm text-slate-300">Review trainee progress, assignments, and coaching priorities.</p>
                @if ($cfm)
                    <p class="mt-2 text-sm text-slate-300">Roster for {{ $cfm->name }} &middot; {{ $totalTrainees }} trainees</p>
                @endif
            </div>
            @if ($cfm)
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('cfm.portal', $portalParams) }}" class="rounded-md bg-amber-400 px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-amber-300">CFM Portal</a>
                    <a href="{{ route('cfm.portal.roster.export', $portalParams) }}" class="rounded-md border border-slate-500 px-4 py-2 text-sm font-semibold hover:bg-slate-800">Export roster</a>
                </div>
            @endif
        </div>
        @if ($isAdmin)
            <div class="mt-4">
                <label for="roster-cfm" class="block text-sm font-medium text-slate-200">Choose a CFM</label>
                <select id="roster-cfm" wire:model.live.number="cfmId" class="mt-1 rounded-md border-slate-300 text-sm text-slate-900">
                    <option value="">{{ auth()->user()->hasRole('certified-field-mentor') ? 'My roster' : 'Select a CFM' }}</option>
                    @foreach ($cfmOptions as $option)
                        <option value="{{ $option->id }}">{{ $option->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif
    </section>

    @if (! $cfm)
        <p class="rounded-xl border border-slate-200 bg-white p-6 text-sm text-slate-600">
            {{ $cfmOptions->isEmpty() ? 'No active CFMs are available.' : 'Select a CFM to view their roster.' }}
        </p>
    @else
        <section class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                'Total trainees' => $summary['total_trainees'],
                'At risk' => $summary['at_risk_trainees'],
                'New (30 days)' => $summary['new_associates_30d'],
                'Promotion ready' => $summary['promotion_ready'],
                'FAP in progress' => $summary['fap_in_progress'],
                'Licensing in progress' => $summary['licensing_in_progress'],
                'Overdue coaching tasks' => $totalOverdueTasks,
                'Active trainees' => $summary['active_trainees'],
            ] as $label => $value)
                <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-sm text-slate-500">{{ $label }}</p>
                    <p class="mt-1 text-2xl font-semibold text-slate-900">{{ $value }}</p>
                </div>
            @endforeach
        </section>

        <div class="grid gap-4 lg:grid-cols-2">
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-slate-900">Coaching priorities</h2>
                <ul class="mt-3 space-y-2 text-sm text-slate-600">
                    @foreach ($suggestions as $suggestion)
                        <li>{{ $suggestion }}</li>
                    @endforeach
                </ul>
            </section>
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-slate-900">Pending assignments</h2>
                @forelse ($pendingAssignments as $pending)
                    <div class="mt-3 flex items-center justify-between gap-3 text-sm">
                        <span>{{ $pending['name'] }} &middot; Assigned by {{ $pending['assigned_by'] }}</span>
                        <a class="font-semibold text-amber-700 hover:underline" href="{{ route('cfm.portal.assignments.review', $pending['id']) }}">Review</a>
                    </div>
                @empty
                    <p class="mt-3 text-sm text-slate-500">No pending assignments.</p>
                @endforelse
            </section>
        </div>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="space-y-4 border-b border-slate-200 p-5">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h2 class="font-semibold text-slate-900">Trainee roster</h2>
                        <p class="text-sm text-slate-500">Showing {{ $trainees->count() }} of {{ $totalTrainees }}</p>
                    </div>
                    <div class="flex flex-wrap items-end gap-2">
                        <div>
                            <label class="sr-only" for="trainee-search">Search trainees</label>
                            <input id="trainee-search" type="search" wire:model.live.debounce.300ms="search" placeholder="Search trainees" class="rounded-md border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="sr-only" for="trainee-sort">Sort trainees</label>
                            <select id="trainee-sort" wire:change="setSort($event.target.value)" class="rounded-md border-slate-300 text-sm">
                                @foreach (['priority' => 'Priority', 'name' => 'Name', 'overall' => 'Overall progress', 'fap' => 'FAP', 'licensing' => 'Licensing', 'onboarding' => 'Onboarding', 'activity' => 'Recently updated', 'joined' => 'Newest join'] as $value => $label)
                                    <option value="{{ $value }}" @selected($sortBy === $value)>Sort: {{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="button" wire:click="setViewMode('table')" aria-pressed="{{ $viewMode === 'table' ? 'true' : 'false' }}" class="rounded-md border px-3 py-2 text-sm {{ $viewMode === 'table' ? 'bg-slate-900 text-white' : 'border-slate-300 text-slate-700' }}">Table</button>
                        <button type="button" wire:click="setViewMode('cards')" aria-pressed="{{ $viewMode === 'cards' ? 'true' : 'false' }}" class="rounded-md border px-3 py-2 text-sm {{ $viewMode === 'cards' ? 'bg-slate-900 text-white' : 'border-slate-300 text-slate-700' }}">Cards</button>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach ($filters as $key => $label)
                        <button type="button" wire:click="setFilter(@js($key))" aria-pressed="{{ $statusFilter === $key ? 'true' : 'false' }}" class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusFilter === $key ? 'bg-amber-400 text-slate-900' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                            {{ $label }} ({{ $filterCounts[$key] }})
                        </button>
                    @endforeach
                </div>
                <p class="text-xs text-slate-500">Risk and recently updated use the member record's last update, not tracked activity.</p>
            </div>

            @if ($trainees->isEmpty())
                <div class="p-8 text-center text-sm text-slate-600">
                    <p>{{ $totalTrainees === 0 ? 'No trainees on this roster yet.' : 'No trainees match these filters.' }}</p>
                    @if ($search !== '' || $statusFilter !== 'all')
                        <button type="button" wire:click="clearFilters" class="mt-3 font-semibold text-amber-700 hover:underline">Clear filters</button>
                    @endif
                </div>
            @elseif ($viewMode === 'cards')
                <div class="grid gap-4 p-5 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($trainees as $trainee)
                        <article wire:key="card-{{ $trainee['id'] }}" class="rounded-lg border border-slate-200 p-4 text-sm">
                            <h3 class="font-semibold text-slate-900">{{ $trainee['name'] }}</h3>
                            <p class="text-slate-500">{{ $trainee['rank'] }} &middot; {{ $trainee['location'] }} &middot; {{ $trainee['status_label'] }}</p>
                            <p class="mt-2 text-slate-600">{{ $trainee['email'] }} @if ($trainee['phone']) &middot; {{ $trainee['phone'] }} @endif</p>
                            <p class="mt-2 text-slate-600">Overall {{ $trainee['overall_percent'] }}% &middot; FAP {{ $trainee['fap_percent'] }}% &middot; Licensing {{ $trainee['licensing_percent'] }}% &middot; Onboarding {{ $trainee['onboarding_percent'] }}%</p>
                            <p class="mt-2 text-slate-600">{{ $trainee['open_tasks'] }} open tasks &middot; {{ $trainee['overdue_tasks'] }} overdue</p>
                            <p class="text-slate-600">Next meeting: {{ $trainee['next_meeting_at'] ?? 'None scheduled' }} @if ($trainee['next_meeting_title']) &middot; {{ $trainee['next_meeting_title'] }} @endif</p>
                            <p class="text-slate-500">Joined {{ $trainee['joined_at'] }} &middot; Sponsor: {{ $trainee['sponsor_name'] }}</p>
                            @if ($trainee['needs_first_contact']) <p class="mt-2 font-semibold text-amber-700">Needs first contact</p> @endif
                            <div class="mt-3 flex flex-wrap gap-3">
                                <a href="{{ route('cfm.portal', array_merge($portalParams, ['trainee' => $trainee['id']])) }}" class="font-semibold text-amber-700 hover:underline">Coach in Portal</a>
                                @if ($trainee['assignment_id'])
                                    <a href="{{ route('cfm.portal.trainees.checklist', $trainee['assignment_id']) }}" class="font-semibold text-amber-700 hover:underline">Checklist</a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                            <tr><th class="p-3">Trainee</th><th class="p-3">Status</th><th class="p-3">Progress</th><th class="p-3">Tasks</th><th class="p-3">Next meeting</th><th class="p-3">Actions</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($trainees as $trainee)
                                <tr wire:key="row-{{ $trainee['id'] }}" class="align-top">
                                    <td class="p-3">
                                        <p class="font-semibold text-slate-900">{{ $trainee['name'] }}</p>
                                        <p class="text-xs text-slate-500">{{ $trainee['rank'] }} &middot; {{ $trainee['location'] }} &middot; Joined {{ $trainee['joined_at'] }}</p>
                                        <p class="text-xs text-slate-500">{{ $trainee['email'] }} @if ($trainee['phone']) &middot; {{ $trainee['phone'] }} @endif</p>
                                        <p class="text-xs text-slate-500">Sponsor: {{ $trainee['sponsor_name'] }}</p>
                                        @if ($trainee['needs_first_contact']) <p class="text-xs font-semibold text-amber-700">Needs first contact</p> @endif
                                    </td>
                                    <td class="p-3">{{ $trainee['status_label'] }}</td>
                                    <td class="p-3 text-xs">Overall {{ $trainee['overall_percent'] }}%<br>FAP {{ $trainee['fap_percent'] }}%<br>Licensing {{ $trainee['licensing_percent'] }}%<br>Onboarding {{ $trainee['onboarding_percent'] }}%</td>
                                    <td class="p-3">{{ $trainee['open_tasks'] }} open<br>{{ $trainee['overdue_tasks'] }} overdue</td>
                                    <td class="p-3">{{ $trainee['next_meeting_at'] ?? 'None scheduled' }}<br><span class="text-xs text-slate-500">{{ $trainee['next_meeting_title'] }}</span></td>
                                    <td class="p-3">
                                        <a href="{{ route('cfm.portal', array_merge($portalParams, ['trainee' => $trainee['id']])) }}" class="font-semibold text-amber-700 hover:underline">Coach in Portal</a>
                                        @if ($trainee['assignment_id'])
                                            <br><a href="{{ route('cfm.portal.trainees.checklist', $trainee['assignment_id']) }}" class="font-semibold text-amber-700 hover:underline">Checklist</a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    @endif
</div>
