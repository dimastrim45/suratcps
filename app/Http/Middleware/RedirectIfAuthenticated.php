<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string|null  ...$guards
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // return redirect(RouteServiceProvider::HOME);
                // return redirect(RouteServiceProvider::HOME);
                if (auth()->user()->isadmin) {
                    return redirect()->intended('/view-admin-user');
                } else  if (auth()->user()->ismgr){
                    return redirect()->intended('/view-mgr');
                } else  if (auth()->user()->ismgmt){
                    return redirect()->intended('/view-mgmt');
                } else {
                    return redirect()->intended('/view');
                }
            }
        }

        return $next($request);
    }
}
