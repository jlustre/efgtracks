<x-app-layout>
    <div class="space-y-6">
        <div class="rounded-xl bg-[#0B1F3A] p-6 text-white shadow-sm">
            @can('view own team')
                <a href="{{ route('team.index') }}" class="text-sm font-semibold text-[#C8A24A]">&larr; My Team</a>
            @endcan
            <h1 class="mt-2 text-3xl font-semibold">Leadership Reports</h1>
            <p class="mt-2 text-sm text-slate-200">Review progress and training activity for your visible hierarchy.</p>
        </div>
        <livewire:reports.leadership-reports />
    </div>
</x-app-layout>
