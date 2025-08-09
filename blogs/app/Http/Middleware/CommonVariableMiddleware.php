<?php

namespace App\Http\Middleware;

use Closure;
use Auth;
use Illuminate\Http\Request;

class CommonVariableMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if(Auth::check())
        {
            \View::share('notifications', auth()->user()->unreadNotifications);
            \View::share('notino', auth()->user()->unreadNotifications->count());

        }
        return $next($request);
    }
}
