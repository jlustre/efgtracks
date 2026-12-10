<?php

namespace App\Http\Controllers;

use App\Services\ChecklistService;
use App\Services\ComplianceLifecycleService;
use App\Services\DashboardStatsService;
use App\Services\DownlineHierarchyService;
use App\Services\Goals\GoalDashboardService;
use App\Services\RankAdvancementService;
use App\Services\Training\TrainingAssessmentService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgressDashboardController extends Controller
{
    public function __construct(
        private readonly DashboardStatsService $stats,
        private readonly DownlineHierarchyService $hierarchy,
        private readonly ChecklistService $checklists,
        private readonly ComplianceLifecycleService $compliance,
        private readonly TrainingAssessmentService $assessments,
        private readonly RankAdvancementService $rankAdvancement,
        private readonly GoalDashboardService $goalDashboard,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $onboarding = [
            'percent' => $this->stats->onboardingPercent($user),
            'started' => $this->checklists->hasTypeStarted($user, 'onboarding'),
        ];

        $apprenticeship = [
            'percent' => $this->stats->apprenticeshipPercent($user),
            'started' => $this->checklists->hasTypeStarted($user, 'fap'),
        ];

        $licensing = [
            'percent' => $this->stats->licensingPercent($user),
            'started' => $this->checklists->hasTypeStarted($user, 'licensing'),
        ];

        $cfmTraining = [
            'percent' => $this->checklists->hasTypeStarted($user, 'cfm-training')
                ? $this->hierarchy->checklistTypePercent('cfm-training', $user->id)
                : 0,
            'started' => $this->checklists->hasTypeStarted($user, 'cfm-training'),
        ];

        $complianceStats = $this->compliance->hubFor($user, $this->compliance->resolveMember($user))['stats'];
        $compliance = [
            'percent' => $complianceStats['total'] > 0
                ? (int) round(($complianceStats['active'] / $complianceStats['total']) * 100)
                : 100,
            'stats' => $complianceStats,
        ];

        $assessmentRows = collect($this->assessments->assessmentRowsFor($user));
        $assessmentTotal = $assessmentRows->count();
        $assessmentPassed = $assessmentRows->where('passed', true)->count();
        $assessmentsSummary = [
            'percent' => $assessmentTotal > 0 ? (int) round(($assessmentPassed / $assessmentTotal) * 100) : 0,
            'total' => $assessmentTotal,
            'passed' => $assessmentPassed,
        ];

        $rankTracker = $this->rankAdvancement->trackerFor($user, $this->rankAdvancement->resolveMember($user));

        $canManageGoals = $user->can('manage goals');
        $goalSummary = $canManageGoals ? $this->goalDashboard->summaryFor($user) : null;

        $cards = collect([
            [
                'key' => 'onboarding',
                'label' => 'Onboarding',
                'percent' => $onboarding['percent'],
                'subtitle' => $onboarding['started'] ? "{$onboarding['percent']}% complete" : 'Not started yet',
                'route' => 'onboarding.index',
                'theme' => 'gold',
            ],
            [
                'key' => 'apprenticeship',
                'label' => 'Field Apprenticeship',
                'percent' => $apprenticeship['percent'],
                'subtitle' => $apprenticeship['started'] ? "{$apprenticeship['percent']}% complete" : 'Not started yet',
                'route' => 'apprenticeship.index',
                'theme' => 'cyan',
            ],
            [
                'key' => 'licensing',
                'label' => 'Licensing Tracker',
                'percent' => $licensing['percent'],
                'subtitle' => $licensing['started'] ? "{$licensing['percent']}% complete" : 'Not started yet',
                'route' => 'licensing.index',
                'theme' => 'navy',
            ],
            [
                'key' => 'compliance',
                'label' => 'Compliance & Renewals',
                'percent' => $compliance['percent'],
                'subtitle' => $compliance['stats']['total'] > 0
                    ? "{$compliance['stats']['expired']} expired · {$compliance['stats']['renewal_due']} due soon"
                    : 'Nothing on file yet',
                'badge' => $compliance['stats']['expired'] > 0 ? (string) $compliance['stats']['expired'].' expired' : null,
                'route' => 'compliance.index',
                'theme' => $compliance['stats']['expired'] > 0 ? 'red' : 'emerald',
            ],
            [
                'key' => 'assessments',
                'label' => 'Assessments',
                'percent' => $assessmentsSummary['percent'],
                'subtitle' => $assessmentsSummary['total'] > 0
                    ? "{$assessmentsSummary['passed']} of {$assessmentsSummary['total']} passed"
                    : 'No assessments available',
                'route' => 'assessments.index',
                'theme' => 'amber',
            ],
            [
                'key' => 'rank-advancement',
                'label' => 'Rank Advancement',
                'percent' => $rankTracker['percent'],
                'subtitle' => $rankTracker['at_max_rank']
                    ? 'At the top rank'
                    : 'Next: '.($rankTracker['next_rank']['name'] ?? 'Unassigned'),
                'badge' => $rankTracker['current_rank']['code'] ?? null,
                'route' => 'rank-advancement.index',
                'theme' => 'violet',
            ],
            [
                'key' => 'cfm-training',
                'label' => 'CFM Training',
                'percent' => $cfmTraining['percent'],
                'subtitle' => $cfmTraining['started'] ? "{$cfmTraining['percent']}% complete" : 'Not started yet',
                'route' => 'cfm-training.index',
                'theme' => 'slate',
            ],
        ]);

        if ($canManageGoals && $goalSummary) {
            $cards->push([
                'key' => 'goals',
                'label' => 'Goals & Performance',
                'percent' => $goalSummary['completion_percent'],
                'subtitle' => $goalSummary['total'] > 0
                    ? "{$goalSummary['completed']} of {$goalSummary['total']} goals complete"
                    : 'No goals set yet',
                'route' => 'goals.index',
                'theme' => 'emerald',
            ]);
        }

        $trackedCards = $cards->values();
        $overallPercent = $trackedCards->isEmpty() ? 0 : (int) round($trackedCards->avg('percent'));
        $onTrackCount = $trackedCards->where('percent', '>=', 80)->count();
        $needsAttention = $trackedCards->filter(fn (array $card) => $card['percent'] < 50)->values();

        return view('progress.index', [
            'cards' => $trackedCards,
            'overallPercent' => $overallPercent,
            'onTrackCount' => $onTrackCount,
            'totalTracked' => $trackedCards->count(),
            'needsAttention' => $needsAttention,
            'productionTotal' => $this->stats->annualProductionTotal($user),
        ]);
    }
}
