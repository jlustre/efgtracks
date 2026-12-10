<x-app-layout>
    <div class="space-y-6">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-[#C8A24A]">Admin Management</p>
            <h1 class="text-2xl font-semibold text-[#0B1F3A]">Invitation Requests</h1>
            <p class="mt-2 text-sm text-slate-600">Review requests submitted from the public landing page.</p>
        </div>
        @if (session('status'))
            <div class="rounded-md bg-emerald-50 p-4 text-emerald-700">{{ session('status') }}</div>
        @endif
        <form method="GET" action="{{ route('admin.invitation-requests.index') }}" class="flex flex-wrap items-end gap-4 rounded-lg bg-white p-4">
            <div>
                <label for="search" class="block text-sm">Search</label>
                <input id="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Name or email" class="rounded-md border-slate-300">
                @error('search')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="status" class="block text-sm">Status</label>
                <select id="status" name="status" class="rounded-md border-slate-300">
                    <option value="">Any</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                @error('status')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="rounded-md bg-[#d4af37] px-4 py-2 font-semibold text-black">Filter</button>
            <a href="{{ route('admin.invitation-requests.index') }}">Reset</a>
        </form>
        <div class="overflow-x-auto rounded-lg bg-white p-4">
            <table class="min-w-full text-left text-sm">
                <thead><tr><th>Requester</th><th>Location</th><th>Sponsor</th><th>Status</th><th>Submitted</th><th></th></tr></thead>
                <tbody>
                    @forelse ($requests as $invitationRequest)
                        <tr class="border-t">
                            <td class="py-3">{{ $invitationRequest->full_name }}<br>{{ $invitationRequest->email }}</td>
                            <td>{{ collect([$invitationRequest->city, $invitationRequest->state])->filter()->implode(', ') ?: '-' }}</td>
                            <td>{{ $invitationRequest->sponsor_name ?? '-' }}</td>
                            <td>{{ ucfirst($invitationRequest->status) }}</td>
                            <td>{{ $invitationRequest->created_at->diffForHumans() }}</td>
                            <td><a href="{{ route('admin.invitation-requests.show', $invitationRequest) }}" class="font-semibold underline">Review</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-6 text-center">No invitation requests match these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4">{{ $requests->links() }}</div>
        </div>
    </div>
</x-app-layout>
