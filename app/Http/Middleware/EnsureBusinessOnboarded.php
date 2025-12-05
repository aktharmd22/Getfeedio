<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureBusinessOnboarded
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        // Apply onboarding rules only for business users
        if ($user && $user->role === 'business') {

            $biz = $user->business;

            // No business record → redirect to onboarding Step 1
            if (!$biz) {
                return redirect('/app/onboarding');
            }

            // Missing category → onboarding is incomplete
            if (!$biz->category) {
                return redirect('/app/onboarding');
            }
        }

        return $next($request);
    }
}
