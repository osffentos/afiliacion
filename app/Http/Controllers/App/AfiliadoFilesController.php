<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\Afiliado;
use App\Models\Archivo;
use App\Models\FileAfiliado;
use App\Models\Movimiento;
use App\Models\TipoFile;
use App\Models\TipoArchivo;

use App\Helpers\HelperNovedad;


class AfiliadoFilesController extends Controller
{
    function uploadFile(Request $request)
    {
        $user = Auth::user();

        $movimiento = new Movimiento;
        $movimiento->created_by = $user->id;
        $movimiento->descripcion = 'archivo-nuevo';
        $movimiento->item_table = 'archivo';
        $movimiento->save();

        $afiliado = Afiliado::select('id', 'filial_code')->find($request->afiliado_id);

        $newFile = new Archivo();
        $newFile->movimiento_id = $movimiento->id;
        $newFile->item_table = 'afiliado';
        $newFile->item_id = $afiliado['id'];
        $newFile->tipo_archivo_id = $request->tipo_file_particular;
        $newFile->name = $request->file_particular->getClientOriginalName();
        $newFile->path = $request->file_particular->store('documentos');
        $newFile->tipo = 'afiliado';
        $newFile->status = true;
        $newFile->ficha_principal = $request->ficha_principal ? true : false;
        $newFile->save();

        $movimiento->item_id = $request->newFile['id'];
        $movimiento->save();

        HelperNovedad::novedadStore([
            'movimiento_id' => $movimiento->id,
            'status' => 'aprobado',
            'approved_by' => $user->id,
            'filial_code' => $afiliado['filial_code'],
        ]);

        return redirect()->route('afiliado.expediente', ['afiliado_id' => $request->afiliado_id, 'orden' => 'fecha']);
    }

    public function viewRejected($afiliado_id)
    {

        $files = FileAfiliado::where('afiliado_id', '=', $afiliado_id)
            ->where('status', '=', false)
            ->get();

        $afiliado = Afiliado::select('id', 'filial_code', 'apellido_nombre')->find($afiliado_id);

        $viewData = [
            'files' => $files,
            'tipo_file' => TipoFile::all(),
            'afiliado' => $afiliado,
        ];

        return view('App.Afiliado.Expediente.rejected', ['viewData' => $viewData]);
    }

    public function aprobar($afiliado_id, $file_id)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $file = FileAfiliado::find($file_id);
        $file->status = true;
        $file->save();

        $messageBag->add('success', 'Documento aprobado con exito.');

        return redirect()->route('afiliado.expediente', ['afiliado_id' => $afiliado_id, 'orden' => 'fecha']);
    }

    function afiliadoExpediente($afiliado_id, $orden, $archivo = NULL)
    {

        $items = [];

        if ($orden == 'fecha') {

            $altaModificacion = Movimiento::leftJoin('afiliado_movimiento', 'afiliado_movimiento.movimiento_id', '=', 'movimiento.id')
                ->select(
                    'afiliado_movimiento.id as item_id',
                    'movimiento.updated_at',
                    'movimiento.descripcion',
                    'observacion',
                    DB::raw("'' as path"),
                    DB::raw("'altaModificacion' as origen")
                )
                ->where('afiliado_movimiento.afiliado_id', '=', $afiliado_id);

            $certificadoEstudio = Movimiento::leftJoin('certificado_estudio', 'certificado_estudio.movimiento_id', '=', 'movimiento.id')
                ->leftJoin('archivo', 'archivo.id', 'certificado_estudio.archivo_id')
                ->select(
                    'certificado_estudio.id as item_id',
                    'movimiento.updated_at',
                    'movimiento.descripcion',
                    DB::raw("'' as observacion"),
                    DB::raw("'' as path"),
                    DB::raw("'certificadoEstudio' as origen")
                )
                ->where(function ($query) {
                    $query->where('movimiento.descripcion', '=', 'importacion-csv');
                    $query->orWhere('movimiento.item_table', '=', 'certificado_estudio');
                })
                ->where('movimiento.status', '=', 'aprobado')
                ->where('certificado_estudio.afiliado_id', '=', $afiliado_id)
                ->where('certificado_estudio.id', '!=', null);

            $certificadoDiscapacidad = Movimiento::leftJoin('certificado_discapacidad', 'certificado_discapacidad.movimiento_id', '=', 'movimiento.id')
                ->leftJoin('archivo', 'archivo.id', 'certificado_discapacidad.archivo_id')
                ->select(
                    'certificado_discapacidad.id as item_id',
                    'movimiento.updated_at',
                    'movimiento.descripcion',
                    DB::raw("'' as observacion"),
                    DB::raw("'' as path"),
                    DB::raw("'certificadoDiscapacidad' as origen")
                )
                ->where(function ($query) {
                    $query->where('movimiento.descripcion', '=', 'importacion-csv');
                    $query->orWhere('movimiento.item_table', '=', 'certificado_discapacidad');
                })
                ->where('movimiento.status', '=', 'aprobado')
                ->where('certificado_discapacidad.afiliado_id', '=', $afiliado_id)
                ->where('certificado_discapacidad.id', '!=', null);

            //$items = $items->union($archivos);
            //$items = $items->union($altaModificacion);
            $items = $altaModificacion;
            $items = $items->union($certificadoEstudio);
            $items = $items->union($certificadoDiscapacidad);
            $items = $items->orderBy('updated_at', 'desc')->paginate(15);
        }

        if ($orden == 'tipo') {
            $items = Archivo::leftJoin('movimiento', 'movimiento.id', 'archivo.movimiento_id')
                ->select(
                    'movimiento.id',
                    'movimiento.updated_at',
                    'movimiento.descripcion',
                    'archivo.tipo_archivo_id',
                    'archivo.path',
                    'archivo.name',
                    'archivo.item_table',
                    'archivo.item_id'
                )
                ->where('archivo.item_table', '=', 'afiliado')
                ->where('archivo.item_id', '=', $afiliado_id)
                ->where('archivo.status', '=', TRUE);
            if ($archivo != 'todos') {
                $items = $items->where('tipo_archivo_id', '=', $archivo);
            }
            $items = $items->orderBy('updated_at', 'desc')->paginate(15);
        }


        if ($orden == 'formulario') {
            if ($archivo == 'alta-baja') {
                $items = Archivo::leftJoin('movimiento', 'movimiento.id', 'archivo.movimiento_id')
                    ->select(
                        'movimiento.id',
                        'movimiento.updated_at',
                        'movimiento.descripcion',
                        'archivo.tipo_archivo_id',
                        'archivo.path',
                        'archivo.name',
                        'archivo.item_table',
                        'archivo.item_id'
                    )
                    ->where('archivo.item_table', '=', 'afiliado')
                    ->where('archivo.item_id', '=', $afiliado_id)
                    ->where('archivo.status', '=', TRUE);
                $items = $items->where(function ($query) {
                    $query
                        ->where('archivo.tipo', '=', 'abas-baja')
                        ->orWhere('archivo.tipo', '=', 'abas-alta');
                });
                $items = $items->orderBy('updated_at', 'desc')->paginate(15);
            }
            if ($archivo == 'certificado-estudio') {
                $items = Movimiento::leftJoin('certificado_estudio', 'certificado_estudio.movimiento_id', '=', 'movimiento.id')
                    ->leftJoin('archivo', 'archivo.id', 'certificado_estudio.archivo_id')
                    ->select(
                        'certificado_estudio.id',
                        'certificado_estudio.afiliado_id',
                        'certificado_estudio.fecha_vencimiento',
                        'archivo.tipo_archivo_id',
                        'archivo.path',
                        'archivo.name',
                    )
                    ->where(function ($query) {
                        $query->where('movimiento.descripcion', '=', 'importacion-csv');
                        $query->orWhere('movimiento.item_table', '=', 'certificado_estudio');
                    })
                    ->where('movimiento.status', '=', 'aprobado')
                    ->where('certificado_estudio.afiliado_id', '=', $afiliado_id)
                    ->where('certificado_estudio.id', '!=', null);
                $items = $items->orderBy('updated_at', 'desc')->paginate(15);
            }
            if ($archivo == 'nueva-alta-modificacion') {
                $items = Movimiento::
                    leftJoin('afiliado_movimiento', 'afiliado_movimiento.movimiento_id', '=', 'movimiento.id')
                    ->select(
                        'afiliado_movimiento.id',
                        'movimiento.descripcion',
                        'movimiento.updated_at'
                    )
                    ->where('afiliado_movimiento.afiliado_id', '=', $afiliado_id);
                $items = $items->orderBy('updated_at', 'desc')->paginate(15);
            }
        }

        $afiliado = Afiliado::find($afiliado_id);

        $viewData = [
            'items' => $items,
            'action' => 'expediente',
            'afiliado' => $afiliado,
            'tipo_archivo' => TipoArchivo::all(),
            'orden' => $orden,
            'archivo' => $archivo,
        ];

        return view('App.Afiliado.Expediente.index', ['viewData' => $viewData]);
    }
}
