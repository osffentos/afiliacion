<?php

namespace App\Http\Middleware;

use Closure;

class PermissionLevel_30_40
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
        if (
            $request->user()->role == 30 ||
            $request->user()->role == 40
        ) {
            return $next($request);
        }   

        return redirect()->route('login');
    }
}