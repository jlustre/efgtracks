<?php

namespace App\Services\Prospects;

use App\Models\Prospect;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ProspectOpportunityService
{
    public function __construct(private readonly CrmRelationshipExpansionService $relationships) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function saveForecast(Prospect $prospect, User $actor, array $attributes): void
    {
        abort_unless($actor->can('update', $prospect), 403);

        $validated = Validator::make($attributes, [
            'estimated_value' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'sales_probability' => ['nullable', 'integer', 'between:0,100'],
            'expected_close_at' => ['nullable', 'date'],
            'recruiting_probability' => ['nullable', 'integer', 'between:0,100'],
            'expected_start_at' => ['nullable', 'date'],
            'lost_reason' => ['nullable', 'string', 'max:255'],
        ])->validate();

        DB::transaction(function () use ($prospect, $validated): void {
            $lockedProspect = Prospect::query()->whereKey($prospect->id)->lockForUpdate()->firstOrFail();
            $records = $this->relationships->syncProspect($lockedProspect);
            $sales = $records['sales_opportunity'];
            $recruiting = $records['recruiting_opportunity'];
            $lostReason = array_key_exists('lost_reason', $validated) ? $validated['lost_reason'] : $lockedProspect->lost_reason;

            if ($sales) {
                $sales->fill([
                    'estimated_value' => array_key_exists('estimated_value', $validated) ? $validated['estimated_value'] : $sales->estimated_value,
                    'expected_close_at' => array_key_exists('expected_close_at', $validated) ? $validated['expected_close_at'] : $sales->expected_close_at,
                    'lost_reason' => $lostReason,
                ]);
                if (($validated['sales_probability'] ?? null) !== null) {
                    $sales->probability = $validated['sales_probability'];
                }
                $sales->save();
            }

            if ($recruiting) {
                $recruiting->fill([
                    'expected_start_at' => array_key_exists('expected_start_at', $validated) ? $validated['expected_start_at'] : $recruiting->expected_start_at,
                    'lost_reason' => $lostReason,
                ]);
                if (($validated['recruiting_probability'] ?? null) !== null) {
                    $recruiting->probability = $validated['recruiting_probability'];
                }
                $recruiting->save();
            }

            $lockedProspect->forceFill(['lost_reason' => $lostReason])->save();
        });
    }
}
