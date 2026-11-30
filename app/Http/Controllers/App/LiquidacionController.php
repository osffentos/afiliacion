<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Support\MessageBag;
use App\Helpers\HelperNovedad;

use App\Models\Liquidacion;

class LiquidacionController extends Controller {

    public function liquidacionChecked($liquidacion_id) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $item = Liquidacion::find($liquidacion_id);

        $item->checked_contaduria = TRUE;
        $item->save();

        HelperNovedad::novedadStore([
            'movimiento_id' => $item->movimiento_id,
            'status' => 'contabilizado',
        ]);

        $messageBag->add('success', 'Liquidacion contabilizada con exito.');

        return redirect()->route('novedades.get-index',['sub_page'=>'recibidas']);

    }
}