<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$Roles): Response
    {
        // cek user jika belum login
        if (!$request->user()) {
            return redirect()->route('dashboard')
                ->with(['error', 'Silakan login terlebih dahulu.']);
        }

        $userRole = $request->user()->role->name;
        
        // jika role tidak sesuai route yang diminta
        if (!in_array($userRole, $Roles)) {
            abort(403, 'unauthorized');

        }
        return $next($request);
    }
}
