<?php

namespace App\Helpers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\ReintegroAfiliado;

class HelperReintegro extends Controller {

    public function checkTicketFacturaReintegro(Request $request) {
        
        if (ReintegroAfiliado::
            where('monto','=',$request->monto)
            ->where('cp_fecha','=',$request->cp_fecha)
            ->where('cp_numero','=',$request->cp_numero)
            ->where('cp_cuil_cuit','=',$request->cp_cuil_cuit)
            ->first()
            ) {
                return '409';
            } else {
                return '200';
            }

    }
}