<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Level;

class PermissionLevel_0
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

        if (Level::where('id_user','=',$request->user()->id)->where('level','=','0')->first()) {
            return $next($request);
        }   

        return redirect()->route('login');
    }
}