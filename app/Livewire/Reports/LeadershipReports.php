<?php

namespace App\Livewire\Reports;

use App\Services\LeadershipReportService;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class LeadershipReports extends Component
{
    public string $period = 'monthly';

    public string $teamId = '';

    public string $rankId = '';

    public string $role = '';

    public string $status = '';

    public int $page = 1;

    public function updated(string $property): void
    {
        if (in_array($property, ['period', 'teamId', 'rankId', 'role', 'status'], true)) {
            $this->page = 1;
        }
    }

    public function goToPreviousPage(): void
    {
        $this->page = max(1, $this->page - 1);
    }

    public function goToNextPage(LeadershipReportService $reports): void
    {
        $report = $reports->build(auth()->user(), $this->period, $this->filters(), page: $this->page);
        if ($report['pagination']['has_more']) {
            $this->page = $report['pagination']['page'] + 1;
        }
    }

    public function render(LeadershipReportService $reports): View
    {
        return view('livewire.reports.leadership-reports', [
            'report' => $reports->build(auth()->user(), $this->period, $this->filters(), page: $this->page),
        ]);
    }

    /** @return array{team_id: string, rank_id: string, role: string, status: string} */
    private function filters(): array
    {
        return ['team_id' => $this->teamId, 'rank_id' => $this->rankId, 'role' => $this->role, 'status' => $this->status];
    }
}
