<?php

namespace App\Helpers;

use App\Http\Controllers\Controller;
use App\Models\AltaBajaAfiliadoSSSRecive;

class HelperAltaBajaAfiliadoSSSRecive extends Controller {

    static public function store($data) {

        if (isset($data['id'])) {
            $item = AltaBajaAfiliadoSSSRecive::find($data['id']);
        } else {
            $item = new AltaBajaAfiliadoSSSRecive();
        }

        $item->movimiento_id = isset($data['movimiento_id']) ? $data['movimiento_id'] : null;
        $item->afiliado_id = isset($data['afiliado_id']) ? $data['afiliado_id'] : null;
        $item->tipo = isset($data['tipo']) ? $data['tipo'] : null;
        $item->motivo = isset($data['motivo']) ? $data['motivo'] : null;
        $item->fecha = isset($data['fecha']) ? $data['fecha'] : null;
        $item->status = isset($data['status']) ? $data['status'] : null;
        $item->anulado = isset($data['anulado']) ? $data['anulado'] : false;
        
        $item->save();
    }
}