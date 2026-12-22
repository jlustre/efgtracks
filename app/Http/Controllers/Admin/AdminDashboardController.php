<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rank;
use App\Models\Team;
use App\Models\User;
use App\Services\Support\SupportDashboardMetricsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(Request $request, SupportDashboardMetricsService $supportMetrics): View
    {
        $user = $request->user();

        $view = match (true) {
            $user->hasRole('super-admin') => 'admin.dashboards.super-admin',
            $user->hasRole('admin') => 'admin.dashboards.super-admin',
            $user->hasRole('agency-owner') => 'admin.dashboards.agency-owner',
            $user->hasRole('team-leader') => 'admin.dashboards.team-leader',
            $user->hasRole('certified-field-mentor') => 'admin.dashboards.cfm',
            $user->hasRole('trainer') => 'admin.dashboards.trainer',
            default => abort(403),
        };

        if ($view !== 'admin.dashboards.super-admin') {
            return view($view);
        }

        return view($view, [
            'metrics' => [
                'active_users' => User::query()->where('is_active', true)->count(),
                'teams' => Team::query()->where('is_active', true)->count(),
                'ranks' => Rank::query()->where('is_active', true)->count(),
                'open_tickets' => $user->can('view all support tickets')
                    ? $supportMetrics->metrics()['open_tickets']
                    : null,
            ],
        ]);
    }
}
