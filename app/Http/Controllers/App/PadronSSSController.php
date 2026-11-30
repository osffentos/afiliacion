<?php

namespace App\Http\Controllers\App;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Exports\InvoicesExport;

use App\Models\Padron;
use App\Models\Afiliado;

class PadronSSSController extends Controller
{
    public function panel(Request $request) {

        if (!$request->filtro) {
            $request->filtro = '1';
        }

        $items = [];

        switch ($request->filtro) {
            case '1':
                $items = Afiliado::
                    leftJoin('padron', function($query) {
                        $query->on('padron.cuil_titular','=','afiliado.cuil_titular');
                        $query->on('padron.cuil','=','afiliado.cuil');
                    })
                    ->select(
                        'afiliado.cuil_titular',
                        'afiliado.cuil',
                        'afiliado.apellido_nombre'
                    )
                    ->where('afiliado.activo','=',true)
                    ->where('padron.cuil','=',null)
                    ->whereYear('alta','<=','2023')
                    ->whereMonth('alta','<=','06');

                if (!$request->submit) {
                    $items = $items->addSelect('afiliado.id');
                }
                $items = $items->get()->toArray();
                break;
            case '2':
                $items = Padron::
                    leftJoin('afiliado', function($query) {
                        $query->on('afiliado.cuil_titular','=','padron.cuil_titular');
                        $query->on('afiliado.cuil','=','padron.cuil');
                    })
                    ->select(
                        'padron.cuil_titular',
                        'padron.cuil',
                        'padron.apellido_nombre'
                    )
                    ->where('afiliado.cuil','=',null)
                    ->get()
                    ->toArray();
                break;
            case '3':
                $items = Afiliado::
                    leftJoin('padron', function($query) {
                        $query->on('padron.cuil_titular','=','afiliado.cuil_titular');
                        $query->on('padron.cuil','=','afiliado.cuil');
                    })
                    ->select(
                        'afiliado.cuit_empleador as cuit_osffentos',
                        'padron.cuit_empleador as cuit_sss',
                        'afiliado.cuil_titular',
                        'afiliado.cuil',
                        'afiliado.apellido_nombre'
                    )
                    ->whereRaw('afiliado.cuit_empleador != padron.cuit_empleador')
                    ->where('padron.cuil','!=',null)
                    ->whereYear('alta','<=','2023')
                    ->whereMonth('alta','<=','06');

                if (!$request->submit) {
                    $items = $items->addSelect('afiliado.id');
                }
                $items = $items->get()->toArray();
                break;
            case '4':
                $items = Afiliado::
                    leftJoin('padron', function($query) {
                        $query->on('padron.cuil_titular','=','afiliado.cuil_titular');
                        $query->on('padron.cuil','=','afiliado.cuil');
                    })
                    ->select(
                        'afiliado.cuil_titular',
                        'afiliado.cuil',
                        'afiliado.apellido_nombre'
                    )
                    ->where('padron.cuil','!=',null)
                    ->where('afiliado.tipo_incapacidad_code','=','01')
                    ->where('padron.incapacidad','=','0')
                    ->whereYear('alta','<=','2023')
                    ->whereMonth('alta','<=','06');

                if (!$request->submit) {
                    $items = $items->addSelect('afiliado.id');
                }
                $items = $items->get()->toArray();
                break;
            case '5':
                $items = Padron::
                    leftJoin('afiliado', function($query) {
                        $query->on('afiliado.cuil_titular','=','padron.cuil_titular');
                        $query->on('afiliado.cuil','=','padron.cuil');
                    })
                    ->select(
                        'afiliado.cuil_titular',
                        'afiliado.cuil',
                        'afiliado.apellido_nombre',
                        'afiliado.activo'
                    )
                    ->where('afiliado.cuil','!=',null)
                    ->where('afiliado.tipo_incapacidad_code','=','00')
                    ->where('padron.incapacidad','=','1')
                    ->whereYear('afiliado.alta','<=','2023')
                    ->whereMonth('afiliado.alta','<=','06');

                if (!$request->submit) {
                    $items = $items->addSelect('afiliado.id');
                }
                $items = $items->get()->toArray();
                break;
            default:
                # code...
                break;
        }

        if ($request->submit == 'exportar') {

            $columns = array_keys($items[0]);
            array_unshift($items,$columns);

            $export = new InvoicesExport($items);
            return \Excel::download($export, 'archivo.xlsx');
        }

        $viewData = [
            'items' => $items,
            'filtro' => $request->filtro
        ];

        return view('App.PadronSSS.panel', ['viewData' => $viewData]);

    }
}
