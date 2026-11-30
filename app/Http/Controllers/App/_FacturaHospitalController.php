<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\FacturaHospital;
use App\Models\FacturaHospitalItem;
use App\Models\Archivo;
use App\Models\Afiliado;

class FacturaHospitalController extends Controller
{

    public function resolverAfiliadoDebitar($item_id)
    {

        $item = FacturaHospitalItem::find($item_id);

        $item->status = 'aprobado';
        $item->tipo = 'debitar';
        $item->save();

        return redirect()->route('factura.show-hospital', ['factura_id' => $item['factura_hospital_id']]);
    }

    public function showHospital($factura_id)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $item = FacturaHospital::leftJoin('entidad', 'entidad.id', '=', 'factura_hospital.entidad_id')
            ->leftJoin('entidad_tipo', 'entidad_tipo.id', '=', 'entidad.entidad_tipo_id')
            ->leftJoin('entidad_sub_tipo', 'entidad_sub_tipo.id', '=', 'entidad.entidad_sub_tipo_id')
            ->select(
                'factura_hospital.*',
                'entidad.nombre',
                'entidad_tipo.descripcion as entidad_tipo_descripcion',
                'entidad_sub_tipo.descripcion as entidad_sub_tipo_descripcion'
            );
        $public = false;

        if (strlen($factura_id) == 32) {
            $public = true;
            $item = $item->where('token', '=', $factura_id)->first();
            $factura_id = $item['id'];
        } else {
            $item = $item->find($factura_id);
        }

        $factura_hospital_item = FacturaHospitalItem::leftJoin('entidad', 'entidad.id', '=', 'factura_hospital_item.entidad_id')
            ->leftJoin('afiliado', 'afiliado.entidad_id', '=', 'entidad.id')
            ->select(
                'entidad.numero_expediente',
                'entidad.numero_documento',
                'entidad.nombre',
                'afiliado.id as afiliado_id',
                'factura_hospital_item.*'
            )
            ->where('factura_hospital_id', '=', $factura_id)
            ->get();

        $subStatus = 'aprobado';
        foreach ($factura_hospital_item as $key => $value) {
            if ($value['status'] != 'aprobado') {
                $subStatus = 'pendiente';
            }
            $afiliadoId = Afiliado::select('id')->where('entidad_id', '=', $value['entidad_id'])->first()['id'];
            if ($afiliadoId) {
                $value['afiliado_id'] = $afiliadoId;
            }
        }

        if ($subStatus != 'aprobado') {
            $messageBag->add('danger', 'Existen afiliados sin resolver. La factura podra continuar cuando se resuelvan los afiliados faltantes.');
        }

        $item['factura_hospital_item'] = $factura_hospital_item;
        $item['sub_status'] = $subStatus;

        $file_factura = Archivo::leftJoin('tipo_archivo', 'tipo_archivo.id', '=', 'archivo.tipo_archivo_id')
            ->select(
                'archivo.path',
                'archivo.name',
                'tipo_archivo.descripcion as tipo'
            )
            ->where('item_table', '=', 'factura_hospital')
            ->where('item_id', '=', $factura_id)
            ->get();

        $item['file_factura'] = $file_factura;

        $viewData = [
            'item' => $item,
        ];

        if ($public) {
            return view('App.Mail.View.FacturaHospital.index', ['viewData' => $viewData]);
        } else {
            return view('App.Factura.ver_factura_hospital', ['viewData' => $viewData]);
        }
    }
}
