<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AdminCfmCertificationController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->user()->can('manage CFM certification'), 403);

        $certifiedCfms = User::query()
            ->role('certified-field-mentor')
            ->with('rank')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'rank_id', 'is_active']);

        $requests = collect();
        $requestCounts = [
            'pending' => 0,
            'approved' => 0,
            'rejected' => 0,
        ];

        if (Schema::hasTable('cfm_certification_requests')) {
            $requestQuery = DB::table('cfm_certification_requests')
                ->leftJoin('users', 'users.id', '=', 'cfm_certification_requests.user_id')
                ->leftJoin('users as reviewers', 'reviewers.id', '=', 'cfm_certification_requests.reviewed_by')
                ->when(
                    Schema::hasColumn('cfm_certification_requests', 'deleted_at'),
                    fn ($query) => $query->whereNull('cfm_certification_requests.deleted_at')
                );

            $requestCounts = [
                'pending' => (clone $requestQuery)->where('cfm_certification_requests.status', 'pending')->count(),
                'approved' => (clone $requestQuery)->where('cfm_certification_requests.status', 'approved')->count(),
                'rejected' => (clone $requestQuery)->where('cfm_certification_requests.status', 'rejected')->count(),
            ];

            $requests = (clone $requestQuery)
                ->orderByRaw("CASE cfm_certification_requests.status WHEN 'pending' THEN 0 WHEN 'rejected' THEN 1 ELSE 2 END")
                ->orderByDesc('cfm_certification_requests.created_at')
                ->limit(25)
                ->get([
                    'cfm_certification_requests.id',
                    'cfm_certification_requests.status',
                    'cfm_certification_requests.request_notes',
                    'cfm_certification_requests.review_notes',
                    'cfm_certification_requests.reviewed_at',
                    'cfm_certification_requests.created_at',
                    'users.name as member_name',
                    'users.email as member_email',
                    'reviewers.name as reviewer_name',
                ]);
        }

        $trainingTypeId = Schema::hasTable('checklist_types')
            ? DB::table('checklist_types')->where('code', 'cfm-training')->whereNull('deleted_at')->value('id')
            : null;

        $trainingItemCount = 0;
        $pendingConfirmations = 0;

        if ($trainingTypeId && Schema::hasTable('checklists')) {
            $trainingItemCount = DB::table('checklists')
                ->where('checklist_type_id', $trainingTypeId)
                ->whereNull('deleted_at')
                ->count();

            if (Schema::hasTable('checklist_progress')) {
                $pendingConfirmations = DB::table('checklist_progress')
                    ->join('checklists', 'checklists.id', '=', 'checklist_progress.checklist_id')
                    ->where('checklists.checklist_type_id', $trainingTypeId)
                    ->whereNull('checklists.deleted_at')
                    ->where('checklist_progress.status', 'pending_confirmation')
                    ->count();
            }
        }

        return view('admin.cfm.index', [
            'certifiedCfms' => $certifiedCfms,
            'requests' => $requests,
            'summary' => [
                'certified' => $certifiedCfms->count(),
                'pending_requests' => $requestCounts['pending'],
                'approved_requests' => $requestCounts['approved'],
                'rejected_requests' => $requestCounts['rejected'],
                'training_items' => $trainingItemCount,
                'pending_confirmations' => $pendingConfirmations,
            ],
            'cfmTrainingTypeId' => $trainingTypeId,
        ]);
    }
}
