<?php

namespace App\Helpers;

use App\Http\Controllers\Controller;

use App\Models\Movimiento;
use App\Models\Afiliado;
use App\Models\Entidad;
use App\Models\Archivo;

use App\Models\ReintegroAfiliado;
use App\Models\ReintegroAfiliadoMovimiento;

use App\Models\FacturaHospital;
use App\Models\FacturaHospitalItem;

class HelperContinuarMovimiento extends Controller {

    static public function continuarReintegro($afiliado_id) {

        $reintegros_afiliado_movimientos = ReintegroAfiliadoMovimiento::
            leftJoin('movimiento','movimiento.id','reintegro_afiliado_movimiento.movimiento_id')
            ->select('reintegro_afiliado_movimiento.*')
            ->addSelect('movimiento.status')
            ->where(function($query){
                $query->where('movimiento.status','=','pendiente-falta_nro_expediente');
                $query->orWhere('movimiento.status','=','aprobado-falta_nro_expediente');
            })
            ->where('afiliado_id','=',$afiliado_id)
            ->get();

        $afiliado = Afiliado::select('apellido_nombre','filial_code')->find($afiliado_id);

        foreach ($reintegros_afiliado_movimientos as $key => $item) {
            $movimiento = Movimiento::select('status','id')->find($item->movimiento_id);

            $descripcion = '';
            if ($movimiento->status == 'pendiente-falta_nro_expediente') {
                $movimientoMtatus = 'pendiente';
                $observacion = 'ME agrego: nro. exp. -> Auditoria';
            }

            if ($movimiento->status == 'aprobado-falta_nro_expediente') {
                $movimientoStatus = 'aprobado';
                $observacion = 'ME agrego: nro. exp. -> Contaduria';
            }

            $itemTable = 'reintegro_afiliad_movimiento';
            $itemId = $item['id'];

            if ($movimientoStatus == 'aprobado') {
                $reintegro = new ReintegroAfiliado();

                $reintegro->movimiento_id = $movimiento->id;
                $reintegro->afiliado_id = $item->afiliado_id;
                $reintegro->afiliado_titular_id = $item->afiliado_titular_id;
                $reintegro->monto = $item->monto;
                $reintegro->cbu = $item->cbu;
                $reintegro->titular_cuenta = $item->titular_cuenta;
                $reintegro->banco = $item->banco;

                $reintegro->monto_otorgado = $item->monto_otorgado;
                $reintegro->mo_scis = $item->mo_scis;
                $reintegro->mo_no_autorizado = $item->mo_no_autorizado;
                $reintegro->mo_20_de_octubre = $item->mo_20_de_octubre;
                $reintegro->mo_prevision_salud = $item->mo_prevision_salud;
                $reintegro->mo_osffentos = $item->mo_osffentos;
                $reintegro->mo_abonado_sindicato = $item->mo_abonado_sindicato;

                $reintegro->cp_razon_social_nombre_comercial = $item->cp_razon_social_nombre_comercial;
                $reintegro->cp_cuil_cuit = $item->cp_cuil_cuit;
                $reintegro->cp_fecha = $item->cp_fecha;
                $reintegro->cp_factura = $item->cp_factura;
                $reintegro->cp_ticket = $item->cp_ticket;
                $reintegro->cp_numero = $item->cp_numero;
                $reintegro->cp_detalle = $item->cp_detalle;

                $reintegro->fecha_solicitud = $item->created_at;
                $reintegro->fecha_aprobacion = date('Y-m-d H:i:s');

                $reintegro->save();

                $itemTable = 'reintegro_afiliado';
                $itemId = $reintegro['id'];

                $item->reintegro_afiliado_id = $reintegro->id;
                $item->save();

                $indexFiles = 0;
                $filesAfiliado = Archivo::
                    where('movimiento_id','=',$movimiento->id)
                    ->get();
                foreach ($filesAfiliado as $file) {
                    $file->status = true;
                    $file->item_table = 'reintegro_afiliado';
                    $file->item_id = $reintegro->id;
                    $file->save();
                    $indexFiles += 1;
                }
            }

            HelperNovedad::novedadStore([
                'movimiento_id' => $movimiento->id,
                'status' => $movimientoStatus,
                'approved_by' => $movimientoStatus == 'aprobado' ? true : false,
                'item_table' => $itemTable,
                'item_id' => $itemId,
                'filial_code' => $afiliado['filial_code'],
                'observacion' => $observacion,
            ]);
        }
    }

    static public function continuarFacturaHospital($entidad_id) {

        $entidad = Entidad::select('numero_expediente')->find($entidad_id);
        $afiliado = Afiliado::select('id')->where('entidad_id','=',$entidad_id);

        $factura_hospital_item = FacturaHospitalItem::where('entidad_id','=',$entidad_id)->get();

        

        $movimientoUser = [
            'mesa' => null
        ];

        if (count($factura_hospital_item) > 0) {

            $factura = FacturaHospital::select('movimiento_id')->find($factura_hospital_item[0]['factura_hospital_id']);

            foreach ($factura_hospital_item as $key => $value) {
                if ($entidad['numero_expediente']) {
                    $value['status'] = 'aprobado';
                    $value->save();
                }
                if (!$entidad['numero_expediente']) {
                    $value['status'] = 'falta-numero-expediente';
                    $value->save();
                    $movimientoUser['mesa'] = 'falta-numero-expediente';
                }
            }
    
            HelperNovedad::novedadStore([
                'movimiento_id' => $factura['movimiento_id'],
                'users' => $movimientoUser,
                'updated_by' => 'sistema',
            ]);
        }
        
    }

}