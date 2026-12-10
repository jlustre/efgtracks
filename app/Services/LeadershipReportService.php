<?php

namespace App\Services;

use App\Models\Checklist;
use App\Models\User;
use App\Support\MemberDisplayName;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class LeadershipReportService
{
    public function __construct(private readonly DownlineHierarchyService $hierarchy) {}

    /**
     * @param  array{team_id?: string, rank_id?: string, role?: string, status?: string}  $filters
     * @return array<string, mixed>
     */
    public function build(User $viewer, string $period = 'monthly', array $filters = [], ?int $limit = 25, int $page = 1): array
    {
        abort_unless($viewer->can('view leadership reports'), 403);
        abort_unless(in_array($period, ['monthly', 'quarterly', 'annual'], true), 422);
        abort_unless(in_array($filters['status'] ?? '', ['', 'active', 'inactive'], true), 422);
        abort_if($limit !== null && $limit < 1, 422);

        $end = now()->endOfDay();
        $start = match ($period) {
            'monthly' => now()->startOfMonth(),
            'quarterly' => now()->startOfQuarter(),
            'annual' => now()->startOfYear(),
        };
        $periodLabel = match ($period) {
            'monthly' => 'Month to date',
            'quarterly' => 'Quarter to date',
            'annual' => 'Year to date',
        };

        $scopedMembers = $this->hierarchy->dashboardMembersQuery($viewer)
            ->when(! $viewer->can('view full downline'), fn ($query) => $query->where('user_hierarchy_paths.depth', '<=', 1))
            ->with(['profile', 'rank:id,name', 'team:id,name', 'roles:id,name'])
            ->orderBy('users.name')
            ->get(['users.id', 'users.name', 'users.email', 'users.rank_id', 'users.team_id', 'users.is_active', 'users.joined_at', 'users.created_at']);

        $members = $scopedMembers->filter(function (User $member) use ($filters): bool {
            return (blank($filters['team_id'] ?? null) || (string) $member->team_id === (string) $filters['team_id'])
                && (blank($filters['rank_id'] ?? null) || (string) $member->rank_id === (string) $filters['rank_id'])
                && (blank($filters['role'] ?? null) || $member->roles->contains('name', $filters['role']))
                && match ($filters['status'] ?? '') {
                    'active' => (bool) $member->is_active,
                    'inactive' => ! $member->is_active,
                    default => true,
                };
        })->values();

        $ids = $members->modelKeys();
        $checklists = $this->checklistPercentages($ids);
        $lessons = $this->periodCounts('training_progress', $ids, $start, $end, ['status' => 'completed']);
        $assessments = $this->periodCounts('assessment_attempts', $ids, $start, $end, ['passed' => true]);
        $rankProgress = $this->rankPercentages($ids);
        $assignments = DB::table('mentor_assignments')->whereIn('apprentice_id', $ids)->whereNull('deleted_at');
        $activeByMentor = (clone $assignments)->whereIn('mentor_id', $ids)->where('status', 'active')
            ->selectRaw('mentor_id, COUNT(*) as total')->groupBy('mentor_id')->pluck('total', 'mentor_id');

        $rows = $members->map(function (User $member) use ($checklists, $lessons, $assessments, $rankProgress, $activeByMentor): array {
            $joined = $member->joined_at ?? $member->created_at;

            return [
                'name' => MemberDisplayName::for($member),
                'rank' => $member->rank?->name ?? 'Unranked',
                'team' => $member->team?->name ?? 'Unassigned',
                'role' => $member->roles->pluck('name')->map(fn (string $role): string => str($role)->headline()->toString())->implode(', '),
                'status' => $member->is_active ? 'Active' : 'Inactive',
                'joined' => $joined?->format('Y-m-d'),
                'onboarding' => $checklists[$member->id]['onboarding'] ?? 0,
                'licensing' => $checklists[$member->id]['licensing'] ?? 0,
                'apprenticeship' => $checklists[$member->id]['fap'] ?? 0,
                'active_apprentices' => (int) ($activeByMentor[$member->id] ?? 0),
                'lessons_completed' => (int) ($lessons[$member->id] ?? 0),
                'assessments_passed' => (int) ($assessments[$member->id] ?? 0),
                'rank_progress' => (int) ($rankProgress[$member->id] ?? 0),
            ];
        });

        $summary = [
            'members' => $members->count(),
            'new_members' => $members->filter(fn (User $member): bool => ($member->joined_at ?? $member->created_at)?->betweenIncluded($start, $end) ?? false)->count(),
            'onboarding_average' => (int) round($rows->avg('onboarding') ?? 0),
            'licensing_average' => (int) round($rows->avg('licensing') ?? 0),
            'apprenticeship_average' => (int) round($rows->avg('apprenticeship') ?? 0),
            'active_apprenticeships' => (clone $assignments)->where('status', 'active')->count(),
            'completed_apprenticeships' => (clone $assignments)->where('status', 'completed')->count(),
            'new_mentor_assignments' => (clone $assignments)->whereBetween('created_at', [$start, $end])->count(),
            'lessons_completed' => (int) $lessons->sum(),
            'assessments_passed' => (int) $assessments->sum(),
            'rank_progress_average' => (int) round($rows->avg('rank_progress') ?? 0),
        ];
        $total = $rows->count();
        $page = max(1, min($page, $limit === null ? 1 : max(1, (int) ceil($total / $limit))));
        $offset = $limit === null ? 0 : ($page - 1) * $limit;
        $visibleRows = $limit === null ? $rows : $rows->slice($offset, $limit)->values();

        return [
            'period' => $period,
            'period_label' => $periodLabel,
            'period_start' => $start,
            'period_end' => $end,
            'summary' => $summary,
            'member_rows' => $visibleRows->all(),
            'pagination' => [
                'from' => $total === 0 ? 0 : $offset + 1,
                'to' => min($offset + $visibleRows->count(), $total),
                'total' => $total,
                'page' => $page,
                'has_previous' => $page > 1,
                'has_more' => $offset + $visibleRows->count() < $total,
            ],
            'filter_options' => [
                'teams' => $scopedMembers->filter(fn (User $member) => $member->team !== null)->map(fn (User $member) => ['id' => $member->team_id, 'name' => $member->team->name])->unique('id')->sortBy('name')->values(),
                'ranks' => $scopedMembers->filter(fn (User $member) => $member->rank !== null)->map(fn (User $member) => ['id' => $member->rank_id, 'name' => $member->rank->name])->unique('id')->sortBy('name')->values(),
                'roles' => $scopedMembers->flatMap(fn (User $member) => $member->roles->pluck('name'))->unique()->sort()->values(),
            ],
        ];
    }

    /** @param list<int> $ids */
    private function checklistPercentages(array $ids): array
    {
        $definitions = Checklist::query()->active()->whereHas('type', fn ($query) => $query->whereIn('code', ['onboarding', 'licensing', 'fap']))
            ->with('type:id,code')->get(['id', 'checklist_type_id'])->groupBy('type.code');
        $totals = $definitions->map->count();
        $checklistIds = $definitions->flatten()->pluck('id');
        $completed = DB::table('checklist_progress')->join('checklists', 'checklists.id', '=', 'checklist_progress.checklist_id')
            ->join('checklist_types', 'checklist_types.id', '=', 'checklists.checklist_type_id')
            ->whereIn('checklist_progress.user_id', $ids)->whereIn('checklist_progress.checklist_id', $checklistIds)
            ->whereNull('checklist_progress.mentor_assignment_id')->where('checklist_progress.status', 'completed')
            ->selectRaw('checklist_progress.user_id, checklist_types.code, COUNT(DISTINCT checklist_progress.checklist_id) as total')
            ->groupBy('checklist_progress.user_id', 'checklist_types.code')->get();

        $result = [];
        foreach ($completed as $row) {
            $result[$row->user_id][$row->code] = (int) round($row->total * 100 / $totals[$row->code]);
        }

        return $result;
    }

    /** @param list<int> $ids */
    private function periodCounts(string $table, array $ids, Carbon $start, Carbon $end, array $conditions): Collection
    {
        return DB::table($table)->whereIn('user_id', $ids)->where($conditions)->whereNull('deleted_at')
            ->whereBetween('completed_at', [$start, $end])
            ->selectRaw('user_id, COUNT(*) as total')->groupBy('user_id')->pluck('total', 'user_id');
    }

    /** @param list<int> $ids */
    private function rankPercentages(array $ids): Collection
    {
        return DB::table('user_rank_progress')->join('rank_requirements', 'rank_requirements.id', '=', 'user_rank_progress.rank_requirement_id')
            ->whereIn('user_rank_progress.user_id', $ids)
            ->whereNull('rank_requirements.deleted_at')->whereNull('user_rank_progress.deleted_at')
            ->selectRaw('user_rank_progress.user_id, COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN user_rank_progress.status = 'completed' THEN 1 ELSE 0 END) as completed")
            ->groupBy('user_rank_progress.user_id')->get()->mapWithKeys(fn ($row) => [
                $row->user_id => (int) round($row->completed * 100 / $row->total),
            ]);
    }
}
