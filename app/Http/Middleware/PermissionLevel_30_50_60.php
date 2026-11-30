<?php

namespace App\Http\Middleware;

use Closure;

class PermissionLevel_30_50_60
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next) {

        if (    
                $request->user()->role == 30 ||
                $request->user()->role == 50 || 
                $request->user()->role == 60
            ) {
            return $next($request);
        }

        return redirect()->route('login');
    }


}