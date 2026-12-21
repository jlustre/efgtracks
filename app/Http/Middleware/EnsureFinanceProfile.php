<?php

namespace App\Http\Middleware;

use App\Models\Finance\BusinessProfile;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFinanceProfile
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->route('login');
        }

        if ($request->routeIs('finance.setup', 'finance.settings')) {
            return $next($request);
        }

        $profile = BusinessProfile::query()
            ->where('user_id', $request->user()->id)
            ->where('onboarding_completed', true)
            ->first();

        if (! $profile) {
            return redirect()->route('finance.setup');
        }

        return $next($request);
    }
}
