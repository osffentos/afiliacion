<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Facades\Auth;

use App\Models\FacturaHospital;
use App\Models\FacturaHospitalItem;
use App\Models\Archivo;
use App\Models\TipoArchivo;
use App\Models\Movimiento;

use App\Helpers\HelperNovedad;


class FacturaController extends Controller
{

    public function approveHospital(Request $request, $factura_id)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $user = Auth::user();

        $factura = FacturaHospital::find($factura_id);
        $factura->scis = $request->scis;
        $factura['20_de_octubre'] = $request->input('20_de_octubre');
        $factura->prevension_salud = $request->prevension_salud;
        $factura->status = 'aprobado';
        $factura->save();

        HelperNovedad::novedadStore([
            'movimiento_id' => $factura->movimiento_id,
            'item_table' => 'factura_hospital',
            'item_id' => $factura->id,
            'descripcion' => 'factura-hospital',
            'status' => $factura['status'],
            'approved_by' => $user->role,
        ]);

        $messageBag->add('success', 'Factura aprobada con exito.');

        return redirect()->route('novedades.get-index', ['sub_page' => 'recibidas']);
    }

    public function rejectHospital($factura_id)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $user = Auth::user();

        $factura = FacturaHospital::find($factura_id);
        $factura->status = 'rechazado';
        $factura->save();

        HelperNovedad::novedadStore([
            'movimiento_id' => $factura->movimiento_id,
            'item_table' => 'factura_hospital',
            'item_id' => $factura->id,
            'descripcion' => 'factura-hospital',
            'status' => $factura['status'],
            'approved_by' => $user->role,
        ]);

        $messageBag->add('success', 'Factura rechazada con exito.');

        return redirect()->route('novedades.get-index', ['sub_page' => 'recibidas']);
    }

    public function createMail($factura_id)
    {

        $factura = Factura::leftJoin('entidad', 'entidad.id', '=', 'factura.entidad_id')
            ->select('factura.*', 'entidad.razon_social_nombre_comercial')
            ->find($factura_id);

        $viewData = [
            'factura' => $factura,
            'token' => $factura['token'],
            'table' => 'factura-hospital'
        ];

        return view('App.Factura.crear_mail', ['viewData' => $viewData]);
    }

    public function facturaChecked($id)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $item = FacturaHospital::find($id);

        $item->checked_contaduria = TRUE;
        $item->status = 'contabilizado';
        $item->save();

        HelperNovedad::novedadStore([
            'movimiento_id' => $item['movimiento_id'],
            'item_table' => 'factura_hospital',
            'item_id' => $item['id'],
            'status' => 'contabilizado',
        ]);

        $messageBag->add('success', 'Factura contabilizada con exito.');

        return redirect()->route('novedades.get-index', ['sub_page' => 'recibidas']);
    }

    public function createHospital()
    {

        $viewData = [
            'tipo_archivo' => TipoArchivo::where('formulario', '=', 'factura')->orWhere('formulario', '=', 'todos')->get(),
        ];

        return view('App.Factura.crear_editar_factura_hospital', ['viewData' => $viewData]);
    }

    public function storeUpdateHospital(Request $request)
    {

        $user = Auth::user();

        if ($request->id) {
            $factura = FacturaHospital::find($request->id);
            $movimiento = Movimiento::find($factura['movimiento_id']);
        } else {
            $movimiento = new Movimiento();
            $movimiento->created_by = $user->id;
            $movimiento->save();
            $factura = new FacturaHospital();
            $factura->token = md5(rand(1, 10) . microtime());
            $factura->movimiento_id = $movimiento->id;
        }

        $factura->numero = $request->numero;
        $factura->fecha_factura = $request->fecha_factura;
        $factura->fecha_ingreso = $request->fecha_ingreso;
        $factura->fecha_vencimiento = $request->fecha_vencimiento;
        $factura->entidad_id = $request->entidad_id;

        $facturaStatus = $user->role == 30 ? 'aprobado' : 'pendiente';
        $factura->status = $facturaStatus;

        $factura->save();
        $movimientoUser = [
            'mesa' => null,
            'adafi' => null
        ];

        $updatedBy = null;

        $montoTotalAcreditar = 0;
        $montoTotalDebitar = 0;
        for ($index = 0; $index <= $request->totalFacturaHospitalItem; $index++) {
            if (
                // Factura Hospital Item que decide no borrar
                $request->input('factura_hospital_item_removed_' . $index) == '0' ||
                (   // Factura Hospital Item que decide borrar y ya este en la base de datos
                    $request->input('factura_hospital_item_removed_' . $index) == '1' &&
                    $request->input('factura_hospital_item_id_' . $index)
                )
            ) {

                // Obtener o crear Factura Hospital Item
                if ($request->input('factura_hospital_item_id_' . $index)) {
                    $FacturaHospitalItem = FacturaHospitalItem::find($request->input('factura_hospital_item_id_' . $index));
                } else {
                    $FacturaHospitalItem = new FacturaHospitalItem();
                    $FacturaHospitalItem->factura_hospital_id = $factura->id;
                }


                // Si decide no borrar factura hospital item
                if ($request->input('factura_hospital_item_removed_' . $index) == '0') {
                    // Si el afiliado existe
                    if ($request->input('factura_hospital_item_entidad_id_' . $index) != '0') {

                        $afiliadoEntidad = Entidad::find(intval($request->input('factura_hospital_item_entidad_id_' . $index)));
                        $FacturaHospitalItem->entidad_id = $afiliadoEntidad['id'];

                        $afiliado = Afiliado::where('entidad_id', '=', $afiliadoEntidad['id'])->first();

                        // Si acredita
                        if ($request->input('factura_hospital_item_debitar_' . $index) == '0') {
                            if ($afiliadoEntidad['numero_expediente']) {
                                $FacturaHospitalItem->status = 'aprobado';
                            } else {
                                if ($afiliado) {
                                    //novedad para mesa
                                    $FacturaHospitalItem->status = 'falta-numero-expediente';
                                    $movimientoUser['mesa'] = 'falta-numero-expediente';
                                } else {
                                    //novedad para adafi
                                    $FacturaHospitalItem->status = 'falta-afiliado';
                                    $movimientoUser['adafi'] = 'falta-afiliado';
                                }
                                $facturaStatus = 'pendiente';
                                $updatedBy = 'sistema';
                            }
                        } else {
                            // Si debita
                            $FacturaHospitalItem->status = 'aprobado';
                        }
                    } else {
                        // Si el afiliado no existe
                        $newEntidad = new Entidad();
                        $newEntidad->nombre = strtoupper($request->input('factura_hospital_item_apellido_nombre_' . $index));
                        $newEntidad->numero_documento = $request->input('factura_hospital_item_numero_documento_' . $index);
                        $newEntidad->save();
                        $FacturaHospitalItem->entidad_id = $newEntidad->id;

                        // Si acredita
                        if ($request->input('factura_hospital_item_debitar_' . $index) == '0') {
                            $FacturaHospitalItem->status = 'falta-afiliado';
                            $facturaStatus = 'pendiente';
                            $updatedBy = 'sistema';

                            // novedad para adafi
                            $movimientoUser['adafi'] = 'falta-afiliado';
                        } else {
                            //Si debita
                            $FacturaHospitalItem->status = 'aprobado';
                        }
                    }

                    // Datos de factura hospital item
                    $FacturaHospitalItem->fecha = $request->input('factura_hospital_item_fecha_' . $index);
                    $FacturaHospitalItem->monto_total = $request->input('factura_hospital_item_total_' . $index);
                    $FacturaHospitalItem->tipo = $request->input('factura_hospital_item_debitar_' . $index) == '0' ? 'acreditar' : 'debitar';
                    $FacturaHospitalItem->detalle = $request->input('factura_hospital_item_detalle_' . $index);
                    $FacturaHospitalItem->save();

                    // Sumar totales acredita/debitar para factura
                    if ($request->input('factura_hospital_item_debitar_' . $index) == '0') {
                        $montoTotalAcreditar += $request->input('factura_hospital_item_total_' . $index);
                    } else {
                        $montoTotalDebitar += $request->input('factura_hospital_item_total_' . $index);
                    }
                } else {
                    // Borrar Factura Hospital Item
                    $FacturaHospitalItem->delete();
                }
            }
        }

        $factura->monto_total_acreditar = $montoTotalAcreditar;
        $factura->monto_total_debitar = $montoTotalDebitar;
        $factura->status = $facturaStatus;
        $factura->save();

        $files = $request->file;
        $files_tipo_archivo = $request->files_tipo_archivo;

        if ($files) {
            foreach ($files as $key => $file) {
                $newFile = new Archivo();
                $newFile->movimiento_id = $factura->movimiento_id;
                $newFile->tipo_archivo_id = $request->files_tipo_archivo[intval($key)];
                $newFile->item_table = 'factura_hospital';
                $newFile->item_id = $factura->id;
                $newFile->name = $file->getClientOriginalName();
                $newFile->path = $file->store('documentos');
                $newFile->save();
            }
        }

        return HelperNovedad::novedadStore([
            'movimiento_id' => $factura->movimiento_id,
            'item_table' => 'factura_hospital',
            'item_id' => $factura->id,
            'descripcion' => 'factura-hospital',
            'status' => $facturaStatus,
            'users' => $movimientoUser,
            'updated_by' => $updatedBy,
            'approved_by' => $facturaStatus == 'aprobado' && $user->role == 30 ? $user->id : null,
        ]);

        return 200;
    }

    public function editHospital($factura_id)
    {

        $item = FacturaHospital::leftJoin('entidad', 'entidad.id', '=', 'factura_hospital.entidad_id')
            ->leftJoin('entidad_tipo', 'entidad_tipo.id', '=', 'entidad.entidad_tipo_id')
            ->leftJoin('entidad_sub_tipo', 'entidad_sub_tipo.id', '=', 'entidad.entidad_sub_tipo_id')
            ->select(
                'factura_hospital.*',
                'entidad.nombre',
                'entidad_tipo.descripcion as entidad_tipo_descripcion',
                'entidad_sub_tipo.descripcion as entidad_sub_tipo_descripcion'
            )
            ->find($factura_id);

        $factura_hospital_item = FacturaHospitalItem::leftJoin('entidad', 'entidad.id', '=', 'factura_hospital_item.entidad_id')
            ->select(
                'factura_hospital_item.*',
                'entidad.nombre',
                'entidad.numero_documento'
            )
            ->where('factura_hospital_id', '=', $factura_id)
            ->get();

        $item['factura_hospital_item'] = $factura_hospital_item;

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
            'tipo_archivo' => TipoArchivo::where('formulario', '=', 'factura')->orWhere('formulario', '=', 'todos')->get(),
        ];

        return view('App.Factura.crear_editar_factura_hospital', ['viewData' => $viewData]);
    }

    public function lista(Request $request)
    {

        $items = FacturaHospital::leftJoin('entidad', 'entidad.id', '=', 'factura_hospital.entidad_id')
            ->select(
                'factura_hospital.checked_contaduria',
                'factura_hospital.monto_total_acreditar',
                'factura_hospital.monto_total_debitar',
                'factura_hospital.id',
                'factura_hospital.fecha_ingreso',
                'factura_hospital.status',
                'entidad.nombre'
            )
            ->groupBy('id');

        if ($request->start && $request->end) {
            $items = $items
                ->whereDate('fecha_ingreso', '>=', $request->start)
                ->whereDate('fecha_ingreso', '<=', $request->end);
        }

        $items = $items->orderBy('id', 'DESC')->paginate(10);

        foreach ($items as $key => $value) {
            $factura = Archivo::leftJoin('tipo_archivo', 'tipo_archivo.id', '=', 'archivo.tipo_archivo_id')
                ->where('archivo.item_table', '=', 'factura_hospital')
                ->where('archivo.item_id', '=', $value['id'])
                ->where('tipo_archivo.descripcion', '=', 'Factura')
                ->where('tipo_archivo.formulario', '=', 'factura')
                ->first();
            $value['factura'] = $factura;
        }

        $viewData = [
            'items' => $items,
            'start' => $request->start,
            'end' => $request->end,
        ];

        return view('App.Factura.lista', ['viewData' => $viewData]);
    }

    public function pdfItems($factura_id, $tipo)
    {

        $factura = FacturaHospital::leftJoin('entidad', 'entidad.id', '=', 'factura_hospital.entidad_id')
            ->leftJoin('entidad_tipo', 'entidad_tipo.id', '=', 'entidad.entidad_tipo_id')
            ->leftJoin('entidad_sub_tipo', 'entidad_sub_tipo.id', '=', 'entidad.entidad_sub_tipo_id')
            ->select(
                'factura_hospital.numero',
                'factura_hospital.fecha_factura',
                'factura_hospital.fecha_ingreso',
                'factura_hospital.fecha_vencimiento',
                'entidad.nombre',
                'entidad_tipo.descripcion as entidad_tipo_descripcion',
                'entidad_sub_tipo.descripcion as entidad_sub_tipo_descripcion',
                'factura_hospital.monto_total_debitar',
                'factura_hospital.monto_total_acreditar'
            )
            ->where('factura_hospital.id', '=', $factura_id)
            ->first();

        $items = FacturaHospitalItem::leftJoin('entidad', 'entidad.id', 'factura_hospital_item.entidad_id')
            ->select(
                'factura_hospital_item.*',
                'entidad.nombre',
                'entidad.numero_documento'
            )
            ->where('factura_hospital_id', '=', $factura_id);

        if ($tipo == 'acreditar') {
            $items = $items->where('tipo', '=', 'acreditar');
        }
        if ($tipo == 'debitar') {
            $items = $items->where('tipo', '=', 'debitar');
        }

        $items = $items->get();

        $viewData = [
            'factura' => $factura,
            'items' => $items,
            'tipo' => $tipo,
        ];

        return PDF::loadView('App.Factura.hospital_item_pdf', ['viewData' => $viewData])
            ->stream('archivo.pdf');
    }
}
