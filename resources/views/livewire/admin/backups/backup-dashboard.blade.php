@php
    $storageBytes = (int) $metrics['storage_used'];
    $storageUsed = $storageBytes >= 1048576
        ? number_format($storageBytes / 1048576, 1).' MB'
        : number_format($storageBytes / 1024, 1).' KB';
@endphp

<div class="mx-auto max-w-7xl space-y-6" wire:poll.10s>
    <x-admin-page-header
        title="Backup Operations"
        description="Create, review, and restore platform backups for structural, transactional, and full database snapshots."
    >
        <x-slot:actions>
            <a href="{{ route('admin.backups.create') }}" wire:navigate class="inline-flex items-center justify-center rounded-md border border-[#C8A24A] bg-[#C8A24A] px-4 py-2 text-sm font-semibold text-[#0B1F3A] transition hover:bg-[#D8B75F]">Create backup</a>
            <a href="{{ route('admin.backups.restore') }}" wire:navigate class="inline-flex items-center justify-center rounded-md border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/15">Restore</a>
        </x-slot:actions>
    </x-admin-page-header>

    <div class="overflow-hidden rounded-lg border border-slate-200 bg-gradient-to-br from-white via-slate-50 to-[#F8F3E7] shadow-sm">
        <div class="grid gap-3 p-4 sm:grid-cols-2 xl:grid-cols-5">
            <x-tracker-stat-card label="Total backups" :value="number_format($metrics['total_backups'])" subtitle="Recorded backup jobs" theme="navy" />
            <x-tracker-stat-card label="Last successful" :value="$metrics['last_successful_backup']?->completed_at?->diffForHumans() ?? 'None'" subtitle="Most recent completed backup" theme="cyan" />
            <x-tracker-stat-card label="Failed backups" :value="number_format($metrics['failed_backups'])" subtitle="Jobs that did not complete" theme="red" />
            <x-tracker-stat-card label="Storage used" :value="$storageUsed" subtitle="Completed backup files" theme="gold" />
            <x-tracker-stat-card label="Next scheduled" :value="$metrics['next_scheduled_backup']?->next_run_at?->diffForHumans() ?? 'Not set'" subtitle="Upcoming automatic run" theme="navy" />
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-4 py-3">
                <h2 class="text-sm font-semibold text-[#0B1F3A]">Recent backups</h2>
                <a href="{{ route('admin.backups.history') }}" wire:navigate class="text-sm font-semibold text-[#8A6A1F] hover:underline">History</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Backup</th>
                            <th class="px-4 py-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentBackups as $backup)
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-[#0B1F3A]">{{ $backup->filename }}</p>
                                    <p class="text-xs text-slate-500">{{ str_replace('_', ' ', $backup->backup_type) }} by {{ $backup->creator?->name ?? 'System' }}</p>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <span class="rounded-full px-2 py-1 text-xs font-semibold @class([
                                        'bg-emerald-50 text-emerald-700' => $backup->status === 'completed',
                                        'bg-red-50 text-red-700' => $backup->status === 'failed',
                                        'bg-amber-50 text-amber-700' => in_array($backup->status, ['pending', 'processing'], true),
                                    ])">{{ ucfirst($backup->status) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="px-4 py-10 text-center text-sm text-slate-500">No backups yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-4 py-3">
                <h2 class="text-sm font-semibold text-[#0B1F3A]">Recent restores</h2>
                <a href="{{ route('admin.backups.restores') }}" wire:navigate class="text-sm font-semibold text-[#8A6A1F] hover:underline">Restore history</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Restore</th>
                            <th class="px-4 py-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentRestores as $restore)
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-[#0B1F3A]">Restore #{{ $restore->id }}</p>
                                    <p class="text-xs text-slate-500">{{ str_replace('_', ' ', $restore->restore_type) }} by {{ $restore->restorer?->name ?? 'System' }}</p>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <span class="rounded-full px-2 py-1 text-xs font-semibold @class([
                                        'bg-emerald-50 text-emerald-700' => $restore->status === 'completed',
                                        'bg-red-50 text-red-700' => $restore->status === 'failed',
                                        'bg-amber-50 text-amber-700' => in_array($restore->status, ['pending', 'processing'], true),
                                    ])">{{ ucfirst($restore->status) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="px-4 py-10 text-center text-sm text-slate-500">No restores yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
