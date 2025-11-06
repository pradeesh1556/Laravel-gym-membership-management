<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware {
    public function handle($request, Closure $next, ...$roles) {
        if (!Auth::check()) return redirect('/login');
        $role = Auth::user()->role->name ?? null;
        if (!in_array($role, $roles)) abort(403, 'Unauthorized');
        return $next($request);
    }
}
