<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectStaff
{

    public function handle(Request $request, Closure $next)
    {
        $role = (!empty(Auth::user()))?Auth::user()->isStaff():false;//check role

        if($role){

        return redirect(url('staff/dashboard'));
        }

        return $next($request);
    }
}
