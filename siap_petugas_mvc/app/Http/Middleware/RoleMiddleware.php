<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!$request->session()->has('auth_role')) {
            return redirect()->route($role === 'admin' ? 'admin.login' : 'control.login');
        }
        if ($request->session()->get('auth_role') !== $role) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }
        return $next($request);
    }
}
