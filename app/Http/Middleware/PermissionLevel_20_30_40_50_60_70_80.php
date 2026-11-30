<?php

namespace App\Http\Middleware;

use Closure;

class PermissionLevel_20_30_40_50_60_70_80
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
        if  (
                $request->user()->role == 20 ||
                $request->user()->role == 30 ||
                $request->user()->role == 40 ||
                $request->user()->role == 50 || 
                $request->user()->role == 60 ||
                $request->user()->role == 70 ||
                $request->user()->role == 80
            ) {
            return $next($request);
        }   

        return redirect()->route('login');
    }
}