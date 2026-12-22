<?php

namespace App\Livewire\Crm;

use App\Models\CrmFunnelParticipation;
use App\Models\CrmPipelineStage;
use App\Services\Crm\CrmFunnelService;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class FunnelBoard extends Component
{
    public string $pipelineKey;

    public function mount(string $pipeline, CrmFunnelService $funnels): void
    {
        abort_unless(auth()->user()?->can('view crm funnels'), 403);
        $this->pipelineKey = $pipeline;
        $funnels->pipelineByKey($pipeline);
    }

    public function moveParticipation(int $participationId, int $stageId, CrmFunnelService $funnels): void
    {
        abort_unless(auth()->user()?->can('manage crm funnels'), 403);

        $participation = CrmFunnelParticipation::query()->findOrFail($participationId);
        $stage = CrmPipelineStage::query()->findOrFail($stageId);

        abort_unless($participation->crm_pipeline_id === $stage->crm_pipeline_id, 403);

        $funnels->moveToStage($participation, $stage, auth()->user(), 'Moved on board');
    }

    public function render(CrmFunnelService $funnels): View
    {
        $board = $funnels->boardFor($this->pipelineKey);
        $columns = collect($board['columns']);
        $members = $columns->sum(fn (array $column): int => $column['participations']->count());
        $occupied = $columns->filter(fn (array $column): bool => $column['participations']->isNotEmpty())->count();

        return view('livewire.crm.funnel-board', [
            'pipeline' => $board['pipeline'],
            'columns' => $board['columns'],
            'menuTitle' => $this->menuTitle($this->pipelineKey, $board['pipeline']->name),
            'summary' => [
                'stages' => $columns->count(),
                'members' => $members,
                'occupied' => $occupied,
                'empty' => max(0, $columns->count() - $occupied),
            ],
        ])->layout('layouts.app');
    }

    private function menuTitle(string $pipelineKey, string $fallback): string
    {
        return match ($pipelineKey) {
            'lead-prospect' => 'Leads & Prospects',
            'sales' => 'Sales Funnel',
            'recruiting' => 'Recruiting Funnel',
            'onboarding' => 'Onboarding Funnel',
            'fap' => 'FAP Funnel',
            'licensing' => 'Licensing Funnel',
            'compliance' => 'Compliance Pipeline',
            'contracting' => 'Contracting Pipeline',
            default => $fallback,
        };
    }
}
