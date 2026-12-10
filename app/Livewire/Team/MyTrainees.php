<?php

namespace App\Livewire\Team;

use App\Models\User;
use App\Services\CfmPortal\CfmPortalDashboardService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Url;
use Livewire\Component;

class MyTrainees extends Component
{
    private const FILTERS = ['all', 'active', 'new', 'at_risk', 'licensing', 'fap', 'promotion_ready', 'inactive', 'needs_contact'];

    private const SORTS = ['priority', 'name', 'overall', 'fap', 'licensing', 'onboarding', 'activity', 'joined'];

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'filter', except: 'all')]
    public string $statusFilter = 'all';

    #[Url(as: 'sort', except: 'priority')]
    public string $sortBy = 'priority';

    #[Url(as: 'view', except: 'table')]
    public string $viewMode = 'table';

    #[Url(as: 'cfm')]
    public ?int $cfmId = null;

    public function setFilter(string $filter): void
    {
        abort_unless(in_array($filter, self::FILTERS, true), 422);
        $this->statusFilter = $filter;
    }

    public function setSort(string $sort): void
    {
        abort_unless(in_array($sort, self::SORTS, true), 422);
        $this->sortBy = $sort;
    }

    public function setViewMode(string $mode): void
    {
        abort_unless(in_array($mode, ['table', 'cards'], true), 422);
        $this->viewMode = $mode;
    }

    public function clearFilters(): void
    {
        $this->search = '';
        $this->statusFilter = 'all';
    }

    public function render(CfmPortalDashboardService $dashboard): View
    {
        $viewer = auth()->user();
        abort_unless($viewer && $viewer->can('view team') && $viewer->canAccessCfmPortal(), 403);
        abort_unless(in_array($this->statusFilter, self::FILTERS, true), 422);
        abort_unless(in_array($this->sortBy, self::SORTS, true), 422);
        abort_unless(in_array($this->viewMode, ['table', 'cards'], true), 422);

        $isAdmin = $viewer->hasAnyRole(['super-admin', 'admin']);
        $cfmOptions = $isAdmin
            ? User::query()->role('certified-field-mentor')->where('is_active', true)->orderBy('name')->get(['id', 'name'])
            : collect();

        if ($isAdmin && $this->cfmId !== null && $this->cfmId !== $viewer->id) {
            $cfm = $cfmOptions->firstWhere('id', $this->cfmId);
            abort_unless($cfm, 404);
        } elseif ($viewer->hasRole('certified-field-mentor')) {
            $cfm = $viewer;
        } else {
            abort_if($this->cfmId !== null, 404);
            $cfm = null;
        }

        if (! $isAdmin && $this->cfmId !== null && $this->cfmId !== $viewer->id) {
            abort(403);
        }

        $trainees = $cfm ? $dashboard->traineesFor($cfm) : collect();
        $filterCounts = [
            'all' => $trainees->count(),
            'active' => $trainees->where('is_active', true)->count(),
            'new' => $trainees->where('is_new', true)->count(),
            'at_risk' => $trainees->where('is_at_risk', true)->count(),
            'licensing' => $trainees->filter(fn (array $row) => $row['licensing_percent'] > 0 && $row['licensing_percent'] < 100)->count(),
            'fap' => $trainees->filter(fn (array $row) => $row['fap_percent'] > 0 && $row['fap_percent'] < 100)->count(),
            'promotion_ready' => $trainees->where('is_promotion_ready', true)->count(),
            'inactive' => $trainees->where('is_active', false)->count(),
            'needs_contact' => $trainees->where('needs_first_contact', true)->count(),
        ];

        return view('livewire.team.my-trainees', [
            'cfm' => $cfm,
            'cfmOptions' => $cfmOptions,
            'isAdmin' => $isAdmin,
            'trainees' => $this->filteredAndSorted($trainees),
            'totalTrainees' => $trainees->count(),
            'totalOverdueTasks' => $trainees->sum('overdue_tasks'),
            'filterCounts' => $filterCounts,
            'summary' => $cfm ? $dashboard->summaryFor($cfm, $trainees) : null,
            'pendingAssignments' => $cfm ? $dashboard->pendingAssignmentsFor($cfm) : [],
            'suggestions' => $cfm ? $dashboard->aiSuggestionsFor($cfm, $trainees) : [],
        ]);
    }

    private function filteredAndSorted(Collection $trainees): Collection
    {
        $needle = mb_strtolower(trim($this->search));
        $priority = ['at_risk' => 0, 'new' => 1, 'licensing' => 2, 'fap' => 3, 'active' => 4, 'promotion_ready' => 5, 'inactive' => 6];

        return $trainees->filter(function (array $trainee) use ($needle): bool {
            $haystack = mb_strtolower(implode(' ', array_filter([
                $trainee['name'], $trainee['email'], $trainee['phone'], $trainee['rank'], $trainee['location'], $trainee['sponsor_name'],
            ])));

            if ($needle !== '' && ! str_contains($haystack, $needle)) {
                return false;
            }

            return match ($this->statusFilter) {
                'active' => $trainee['is_active'],
                'new' => $trainee['is_new'],
                'at_risk' => $trainee['is_at_risk'],
                'licensing' => $trainee['licensing_percent'] > 0 && $trainee['licensing_percent'] < 100,
                'fap' => $trainee['fap_percent'] > 0 && $trainee['fap_percent'] < 100,
                'promotion_ready' => $trainee['is_promotion_ready'],
                'inactive' => ! $trainee['is_active'],
                'needs_contact' => $trainee['needs_first_contact'],
                'all' => true,
            };
        })->sort(function (array $a, array $b) use ($priority): int {
            return match ($this->sortBy) {
                'name' => strcasecmp($a['name'], $b['name']),
                'overall', 'fap', 'licensing', 'onboarding' => ($b[$this->sortBy.'_percent'] <=> $a[$this->sortBy.'_percent']) ?: strcasecmp($a['name'], $b['name']),
                'activity' => ($a['days_idle'] <=> $b['days_idle']) ?: strcasecmp($a['name'], $b['name']),
                'joined' => strcmp((string) $b['joined_raw'], (string) $a['joined_raw']) ?: strcasecmp($a['name'], $b['name']),
                'priority' => ($priority[$a['status']] <=> $priority[$b['status']]) ?: ($b['overdue_tasks'] <=> $a['overdue_tasks']) ?: strcasecmp($a['name'], $b['name']),
            };
        })->values();
    }
}
