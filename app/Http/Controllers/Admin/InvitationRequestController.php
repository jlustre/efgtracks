<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InvitationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvitationRequestController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(InvitationRequest::STATUSES)],
        ]);

        $requests = InvitationRequest::query()
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('full_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.invitation-requests.index', [
            'requests' => $requests,
            'filters' => $filters,
            'statuses' => InvitationRequest::STATUSES,
        ]);
    }

    public function show(InvitationRequest $invitationRequest): View
    {
        return view('admin.invitation-requests.show', [
            'invitationRequest' => $invitationRequest->load('reviewer'),
            'statuses' => InvitationRequest::STATUSES,
        ]);
    }

    public function updateStatus(Request $request, InvitationRequest $invitationRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(InvitationRequest::STATUSES)],
            'admin_notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $invitationRequest->update([
            ...$validated,
            'admin_notes' => $validated['admin_notes'] ?? null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return redirect()->route('admin.invitation-requests.show', $invitationRequest)
            ->with('status', 'Invitation request updated.');
    }

    public function destroy(InvitationRequest $invitationRequest): RedirectResponse
    {
        $invitationRequest->delete();

        return redirect()->route('admin.invitation-requests.index')
            ->with('status', 'Invitation request deleted.');
    }
}
