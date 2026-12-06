<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Only lets administrators into /admin. If the users table uses a different column
 * (for example is_admin), change the condition in this one place.
 */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (! $user || ! (($user->role ?? null) === 'admin' || ($user->is_admin ?? false))) {
            abort(403, 'Only administrators can access this area.');
        }

        return $next($request);
    }
}
