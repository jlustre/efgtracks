<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminSettingsController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        abort_unless($user->hasAnyRole(['super-admin', 'admin', 'agency-owner']), 403);

        return view('admin.settings', [
            'summary' => [
                'active_users' => User::query()->where('is_active', true)->count(),
                'active_teams' => Team::query()->where('is_active', true)->count(),
                'timezone' => (string) config('app.timezone'),
                'locale' => strtoupper((string) config('app.locale')),
            ],
            'system' => [
                'Application' => (string) config('app.name'),
                'Environment' => (string) config('app.env'),
                'URL' => (string) config('app.url'),
                'Timezone' => (string) config('app.timezone'),
                'Locale' => (string) config('app.locale'),
                'Mail driver' => (string) config('mail.default'),
                'Queue driver' => (string) config('queue.default'),
                'Cache driver' => (string) config('cache.default'),
            ],
        ]);
    }
}
