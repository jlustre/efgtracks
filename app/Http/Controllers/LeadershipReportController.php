<?php

namespace App\Http\Controllers;

use App\Services\LeadershipReportService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeadershipReportController extends Controller
{
    public function download(Request $request, LeadershipReportService $reports): StreamedResponse
    {
        abort_unless($request->user()->can('export team data'), 403);
        $input = $request->validate([
            'period' => ['required', 'in:monthly,quarterly,annual'],
            'team_id' => ['nullable', 'integer'],
            'rank_id' => ['nullable', 'integer'],
            'role' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);
        $report = $reports->build($request->user(), $input['period'], [
            'team_id' => (string) ($input['team_id'] ?? ''),
            'rank_id' => (string) ($input['rank_id'] ?? ''),
            'role' => $input['role'] ?? '',
            'status' => $input['status'] ?? '',
        ], limit: null);

        return response()->streamDownload(function () use ($report): void {
            $stream = fopen('php://output', 'w');
            if ($stream === false) {
                throw new \RuntimeException('Unable to open the report output stream.');
            }

            fputcsv($stream, ['Member', 'Rank', 'Team', 'Role', 'Status', 'Joined', 'Onboarding (%)', 'Licensing (%)', 'Apprenticeship (%)', 'Active apprentices', 'Lessons completed', 'Assessment passes', 'Recorded rank progress (%)'], ',', '"', '');
            foreach ($report['member_rows'] as $row) {
                $values = array_map(fn ($value) => is_string($value) && preg_match('/\A(?:[\x00-\x20]*[=+\-@]|[\t\r\n])/u', $value) ? "'".$value : $value, array_values($row));
                fputcsv($stream, $values, ',', '"', '');
            }
            fclose($stream);
        }, 'leadership-report-'.$report['period'].'-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
