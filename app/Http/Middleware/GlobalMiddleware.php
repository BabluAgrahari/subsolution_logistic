<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GlobalMiddleware
{

    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            if (Auth::user()->isRetailer() || Auth::user()->isAdmin() || Auth::user()->isStaff() || Auth::user()->isSupperAdmin() || Auth::user()->isFranchisee()) {
                return $next($request);
            } else {
                return redirect('/');
            }
        }
        return redirect('/');
    }
}
