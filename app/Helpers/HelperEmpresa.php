<?php

namespace App\Helpers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Empresa;

class HelperEmpresa extends Controller {

    static public function getEmpresa(Request $request) {

        $result = Empresa::where('cuit','=',$request->cuit)->first();

        return($result);
    }
}