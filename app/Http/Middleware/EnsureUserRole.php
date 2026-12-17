<?php

namespace App\Http\Middleware;

use App\Enum\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$role): Response
    {
        $validRole = UserRole::values();
        if (! isset($request->user()->role) || empty(array_intersect($role, $validRole))) {
            return redirect('/login')->withErrors('Role tidak valid');
        }

        return $next($request);
    }
}
