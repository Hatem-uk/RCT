<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;


class CheckUserType
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
   public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();

            // If user is super-admin and trying to access non-dashboard routes, redirect to dashboard
            if (Gate::allows('super-admin-only') && !$request->is('dashboard*')) {
                return redirect('/dashboard');
            }

            // If user is not super-admin and trying to access dashboard routes, redirect to home
            if (Gate::denies('super-admin-only') && $request->is('dashboard*')) {
                return redirect('/');
            }
        }

        return $next($request);
    }
}
