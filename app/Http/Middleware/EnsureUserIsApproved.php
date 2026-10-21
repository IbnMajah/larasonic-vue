<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

final class EnsureUserIsApproved
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Allow super_admin and station_manager to bypass approval check
        if ($user && in_array($user->role, ['super_admin', 'station_manager'])) {
            return $next($request);
        }

        // Check if user is approved
        if ($user && ! $user->is_approved) {
            // Sanctum's guard has no logout(); the session lives on the web guard.
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Your account is pending approval. Please wait for an administrator to approve your account.');
        }

        return $next($request);
    }
}
