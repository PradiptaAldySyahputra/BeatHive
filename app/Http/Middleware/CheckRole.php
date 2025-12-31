<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login');
        }
        
        foreach ($roles as $role) {
            if ($role == 'admin' && $user->role == 1) {
                return $next($request);
            }
            if ($role == 'author' && $user->role == 2) {
                return $next($request);
            }
        }
        
        abort(403, 'Unauthorized access.');
    }
}