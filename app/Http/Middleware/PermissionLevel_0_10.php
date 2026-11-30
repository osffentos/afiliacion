<?php

namespace App\Http\Middleware;

use Closure;

class PermissionLevel_0_10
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
                $request->user()->role == "admin" || 
                $request->user()->role == 10 ||
                $request->user()->role == 0) 
            {
            return $next($request);
        }   

        return redirect()->route('login');
        
    }
}