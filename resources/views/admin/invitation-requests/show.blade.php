<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-[#C8A24A]">Admin Management</p>
                <h1 class="text-2xl font-semibold text-[#0B1F3A]">Invitation Request</h1>
                <p class="mt-2 text-sm text-slate-600">Review the request and record a decision.</p>
            </div>
            <a href="{{ route('admin.invitation-requests.index') }}" class="font-semibold text-[#0B1F3A]">Back to List</a>
        </div>
        @if (session('status'))
            <div class="rounded-md bg-emerald-50 p-4 text-emerald-700">{{ session('status') }}</div>
        @endif
        <div class="grid gap-6 lg:grid-cols-3">
            <div class="rounded-lg bg-white p-6 lg:col-span-2">
                <dl class="grid gap-4 sm:grid-cols-2">
                    @foreach (['full_name' => 'Full Name', 'email' => 'Email', 'phone' => 'Phone', 'city' => 'City', 'state' => 'State / Province', 'occupation' => 'Occupation', 'sponsor_name' => 'Sponsor', 'referral_source' => 'Referral Source', 'preferred_contact_method' => 'Preferred Contact', 'best_time_to_contact' => 'Best Time'] as $field => $label)
                        <div><dt class="text-xs font-semibold uppercase text-slate-500">{{ $label }}</dt><dd>{{ $invitationRequest->$field ?: '-' }}</dd></div>
                    @endforeach
                </dl>
                <h2 class="mt-6 text-xs font-semibold uppercase text-slate-500">Why They Want to Join</h2>
                <p class="mt-2 whitespace-pre-line">{{ $invitationRequest->interest_reason }}</p>
                <p class="mt-6 text-xs text-slate-500">
                    Submitted {{ $invitationRequest->created_at->format('M j, Y g:i A') }} from IP {{ $invitationRequest->ip_address ?? 'unknown' }}.
                    @if ($invitationRequest->reviewer)
                        Last reviewed by {{ $invitationRequest->reviewer->name }} on {{ $invitationRequest->reviewed_at?->format('M j, Y g:i A') }}.
                    @endif
                </p>
            </div>
            @can('manage invitation requests')
                <div class="space-y-4">
                    <form method="POST" action="{{ route('admin.invitation-requests.update-status', $invitationRequest) }}" class="rounded-lg bg-white p-6">
                        @csrf
                        @method('PATCH')
                        <label for="status" class="block text-sm font-semibold">Status</label>
                        <p class="mt-1 text-xs text-slate-500">Approval records a decision; it does not send an invitation.</p>
                        <select id="status" name="status" class="mt-2 w-full rounded-md border-slate-300">
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected(old('status', $invitationRequest->status) === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        @error('status')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                        <label for="admin_notes" class="mt-4 block text-sm font-semibold">Internal Notes</label>
                        <textarea id="admin_notes" name="admin_notes" rows="5" class="mt-2 w-full rounded-md border-slate-300">{{ old('admin_notes', $invitationRequest->admin_notes) }}</textarea>
                        @error('admin_notes')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                        <button class="mt-4 w-full rounded-md bg-[#d4af37] p-2 font-semibold text-black">Save Decision</button>
                    </form>
                    <form method="POST" action="{{ route('admin.invitation-requests.destroy', $invitationRequest) }}" onsubmit="return confirm('Remove this invitation request?');">
                        @csrf
                        @method('DELETE')
                        <button class="w-full rounded-md border border-red-300 p-2 text-red-700">Delete Request</button>
                    </form>
                </div>
            @endcan
        </div>
    </div>
</x-app-layout>
