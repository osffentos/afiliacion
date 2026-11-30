<?php

namespace App\Http\Middleware;

use Closure;

class PermissionLevel_999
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
        if ($request->user()->role == 999 ) {
            return $next($request);
        }   

        return redirect()->route('login');
    }
}