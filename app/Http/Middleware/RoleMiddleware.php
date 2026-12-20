<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    // Pemakaian: ->middleware('role:super_admin') atau 'role:admin_sekolah,wali_kelas'
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        abort_unless($request->user() && in_array($request->user()->role, $roles, true), 403, 'Anda tidak berhak mengakses halaman ini.');

        return $next($request);
    }
}
