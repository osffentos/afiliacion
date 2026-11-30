<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Facades\Auth;

use App\Models\ReintegroAfiliado;

class ReintegroController extends Controller
{

    public function reintegroView($option)
    {

        $user = Auth::user();

        $items = ReintegroAfiliado::leftJoin('afiliado', 'afiliado.id', '=', 'reintegro_afiliado.afiliado_id')
            ->select(
                'afiliado.filial_code',
                'afiliado.id as afiliado_id',
                'afiliado.apellido_nombre',
                'reintegro_afiliado.monto_otorgado',
                'reintegro_afiliado.checked_contaduria',
                'reintegro_afiliado.id as reintegro_id',
                'reintegro_afiliado.fecha_aprobacion'
            );

        if ($user->role == 20) {
            $items = $items->where('filial_code', '=', $user->filial);
        }

        if ($option == 'vistos') {
            $items = $items->where('checked_contaduria', '=', TRUE);
        }

        if ($option == 'no-vistos') {
            $items = $items->where('checked_contaduria', '=', FALSE);
        }

        $items = $items->orderBy('reintegro_afiliado.fecha_aprobacion', 'desc')->paginate(15);

        $viewData = [
            'items' => $items,
        ];

        return view('App.Reintegro.reintegros', ['viewData' => $viewData]);
    }

    public function reintegroChecked($reintegro_id)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $item = ReintegroAfiliado::find($reintegro_id);

        $item->checked_contaduria = TRUE;
        $item->save();

        $messageBag->add('success', 'Reintegro contabilizado con exito.');

        HelperNovedad::novedadStore([
            'movimiento_id' => $item->movimiento_id,
            'status' => 'contabilizado',
        ]);

        return redirect()->route('novedades.get-index', ['sub_page' => 'recibidas']);
    }
}
