<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $role = $request->user()?->role;
        // Admin juga dapat memakai semua halaman operasional Petugas.
        if ($role === 'admin' && in_array('petugas', $roles, true)) {
            return $next($request);
        }

        abort_unless(in_array($role, $roles, true), 403);
        return $next($request);
    }
}
