<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class PermissionLevelS_5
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
        if (!$request->user()->role) {
            $permisos = \App\Models\User::
                leftJoin('permiso_user','permiso_user.id_user','=','users.id')
                ->leftJoin('permiso','permiso.codigo','=','permiso_user.codigo_permiso')
                ->select('permiso.codigo', 'permiso.descripcion')
                ->where('users.id','=',Auth::user()->id)
                ->get()->toArray();

            if (in_array('5', array_column($permisos, 'codigo'))) {
                return $next($request);
            }
        } else if (
            //TODO: migrate to PermissionLevelS*
            Auth::user()->role == "admin"
            || Auth::user()->role == 90
        ) {
            return $next($request);
        }


        return redirect()->route('login');
    }
}
