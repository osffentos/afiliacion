<?php

namespace App\Http\Controllers\App;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade as PDF;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;

use App\Models\Afiliado;
use App\Models\FileSSSExportacion;
use App\Models\FileSssImportacionEnviado;

use App\Http\Controllers\App\AltaBajaAfiliadoSSSController;

use App\Helpers\Helper;
use App\Models\AltaBajaAfiliadoSistema;
use App\Models\AltaBajaAfiliadoSSS;
use App\Models\CodigoError;
use App\Models\FileSSSDetalleAceptadoRechazado;
use App\Models\FileSssDetalleImportacionEnviado;
use Illuminate\Support\Facades\Log;

class FileSSSExportacionController extends Controller
{

    public function index(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $items = [];
        $tipo = '';
        $periodo_desde = null;
        $periodo_hasta = null;
        $requested = $request->tipo && $request->periodo_desde && $request->periodo_hasta;
        $periodos = null;
        $itemsResult = [];

        if ($requested) {

            $periodos = $this->obtenerMesesEntre($request->periodo_desde, $request->periodo_hasta);

            if (isset($periodos[1]) && $periodos[0] == $periodos[1]) {
                $periodos = [$periodos[0]];
            }

            Log::debug(json_encode($periodos));

            $periodo_desde = new \DateTime($request->periodo_desde);
            $periodo_hasta = new \DateTime($request->periodo_hasta);
            for ($i = 0; $i < count($periodos); $i++) {

                $periodo = new \DateTime($periodos[$i]);
                $tipo = $request->tipo;

                // ENCONTRAR AFILIADOS SIN EXPORTACION PARA AGREGARLOS AL LISTADO
                $afiliados = Afiliado::leftJoin('file_sss_exportacion', function ($query) use ($periodo, $tipo) {
                        //$query->on('file_sss_exportacion.cuil', '=', 'afiliado.cuil');
                        //$query->on('file_sss_exportacion.cuil_titular', '=', 'afiliado.cuil_titular');
                        $query->on('file_sss_exportacion.id_afiliado','=','afiliado.id');
                        $query->where('file_sss_exportacion.periodo', '=', $periodo->format('Y-m-t'));
                        $query->where('file_sss_exportacion.tipo', '=', $tipo);
                    })
                    ->leftJoin('alta_baja_afiliado_sss', function ($query) use ($periodo, $tipo) {
                        $query->on('alta_baja_afiliado_sss.afiliado_id', '=', 'afiliado.id');
                        $query->where('alta_baja_afiliado_sss.tipo', '=', $tipo);
                        $query->whereYear('alta_baja_afiliado_sss.fecha', '=', $periodo->format('Y'));
                        $query->whereMonth('alta_baja_afiliado_sss.fecha', '=', $periodo->format('m'));
                    })
                    ->leftJoin('alta_baja_afiliado_sistema', function ($query) use ($periodo, $tipo) {
                        $query->on('alta_baja_afiliado_sistema.afiliado_id', '=', 'afiliado.id');
                        $query->where('alta_baja_afiliado_sistema.tipo', '=', $tipo);
                        $query->whereYear('alta_baja_afiliado_sistema.fecha', '=', $periodo->format('Y'));
                        $query->whereMonth('alta_baja_afiliado_sistema.fecha', '=', $periodo->format('m'));
                    })
                    ->select(
                        'afiliado.id',
                        'afiliado.cuil_titular',
                        'afiliado.cuil',
                        'alta_baja_afiliado_sss.fecha as fecha_sss',
                        'alta_baja_afiliado_sistema.fecha as fecha_sistema',
                    )
                    //->whereNull('file_sss_exportacion.id')
                    ->whereNotNUll('afiliado.cuil')
                    ->where(function ($query) {
                        $query->where('alta_baja_afiliado_sss.id', '!=', null);
                        $query->orWhere('alta_baja_afiliado_sistema.id', '!=', null);
                    })
                    ->where('file_sss_exportacion.id', '=', null)
                    //->orderBy('alta', 'desc')
                    ->groupBy(
                        'afiliado.cuil',
                        'afiliado.cuil_titular',
                        'afiliado.cuil'
                    );

                $afiliados = $afiliados->get();

                //dd($afiliados);

                foreach ($afiliados as $key => $item) {
                    $this->store($item, $tipo);
                }

                // OBTENER LISTADO
                $items = FileSSSExportacion::leftJoin('afiliado', function ($query) {
                    $query->on('afiliado.cuil', '=', 'file_sss_exportacion.cuil');
                    $query->on('afiliado.cuil_titular', '=', 'file_sss_exportacion.cuil_titular');
                    $query->select('afiliado.id');
                })
                    ->where('anulado', '!=', true)
                    ->where('tipo', '=', $tipo)
                    ->where('periodo', '=', $periodo->format('Y-m-t'))
                    ->select(
                        'file_sss_exportacion.*',
                        'afiliado.id as afiliado_id'
                    )
                    ->get();



                // ACTUALIZAR DATOS DEL LISTADO CON LOS DATOS DE LA FICHA
                $items = $this->updateMany($items);

                $items = FileSSSExportacion::
                    /*
                    leftJoin('file_sss_detalle_aceptado_rechazado', function ($join) {
                        $join->on('file_sss_exportacion.cuil', '=', 'file_sss_detalle_aceptado_rechazado.cuil');
                        $join->on('file_sss_exportacion.cuil_titular', '=', 'file_sss_detalle_aceptado_rechazado.cuil_titular');
                        $join->on('file_sss_exportacion.periodo', '=', 'file_sss_detalle_aceptado_rechazado.fecha_cierre_prestacion');
                    })
                    */leftJoin('afiliado', function ($query) {
                        $query->on('afiliado.cuil', '=', 'file_sss_exportacion.cuil');
                        $query->on('afiliado.cuil_titular', '=', 'file_sss_exportacion.cuil_titular');
                        $query->select('afiliado.id');
                    })
                    ->where('anulado', '!=', true)
                    ->where('tipo', '=', $tipo)
                    ->where('periodo', '=', $periodo->format('Y-m-t'))
                    ->select(
                        'file_sss_exportacion.*',

                        //'file_sss_detalle_aceptado_rechazado.apellido_nombre as file_sss_detalle_aceptado_rechazado.apellido_nombre',
                        //'file_sss_detalle_aceptado_rechazado.cuit_empleador as file_sss_detalle_aceptado_rechazado.cuit_empleador',
                        //'file_sss_detalle_aceptado_rechazado.cuil_titular as file_sss_detalle_aceptado_rechazado.cuil_titular',
                        //'file_sss_detalle_aceptado_rechazado.codigo_parentesco as file_sss_detalle_aceptado_rechazado.tipo_parentesco_code',
                        //'file_sss_detalle_aceptado_rechazado.cuil as file_sss_detalle_aceptado_rechazado.cuil',
                        //'file_sss_detalle_aceptado_rechazado.tipo_documento as file_sss_detalle_aceptado_rechazado.tipo_documento_code',
                        //'file_sss_detalle_aceptado_rechazado.numero_documento as file_sss_detalle_aceptado_rechazado.numero_documento',
                        //'file_sss_detalle_aceptado_rechazado.sexo as file_sss_detalle_aceptado_rechazado.tipo_sexo_code',
                        //'file_sss_detalle_aceptado_rechazado.estado_civil as file_sss_detalle_aceptado_rechazado.estado_civil_code',
                        //'file_sss_detalle_aceptado_rechazado.fecha_nacimiento as file_sss_detalle_aceptado_rechazado.fecha_nacimiento',
                        //'file_sss_detalle_aceptado_rechazado.nacionalidad as file_sss_detalle_aceptado_rechazado.nacionalidad_code',
                        //'file_sss_detalle_aceptado_rechazado.calle as file_sss_detalle_aceptado_rechazado.calle',
                        //'file_sss_detalle_aceptado_rechazado.numero_puerta as file_sss_detalle_aceptado_rechazado.numero_puerta',
                        //'file_sss_detalle_aceptado_rechazado.piso as file_sss_detalle_aceptado_rechazado.piso',
                        //'file_sss_detalle_aceptado_rechazado.departamento as file_sss_detalle_aceptado_rechazado.departamento',
                        //'file_sss_detalle_aceptado_rechazado.localidad as file_sss_detalle_aceptado_rechazado.localidad',
                        //'file_sss_detalle_aceptado_rechazado.codigo_postal as file_sss_detalle_aceptado_rechazado.codigo_postal',
                        //'file_sss_detalle_aceptado_rechazado.provincia as file_sss_detalle_aceptado_rechazado.provincia_code',
                        //'file_sss_detalle_aceptado_rechazado.tipo_domicilio as file_sss_detalle_aceptado_rechazado.tipo_domicilio_code',
                        //'file_sss_detalle_aceptado_rechazado.telefono as file_sss_detalle_aceptado_rechazado.telefono',
                        //'file_sss_detalle_aceptado_rechazado.situacion_revista as file_sss_detalle_aceptado_rechazado.tipo_situacion_code',
                        //'file_sss_detalle_aceptado_rechazado.incapacidad as file_sss_detalle_aceptado_rechazado.tipo_incapacidad_code',
                        //'file_sss_detalle_aceptado_rechazado.tipo_beneficiario as file_sss_detalle_aceptado_rechazado.tipo_beneficiario_code',
                        //'file_sss_detalle_aceptado_rechazado.fecha_alta_obra_social as file_sss_detalle_aceptado_rechazado.fecha_alta_sistema',
                        //'file_sss_detalle_aceptado_rechazado.fecha_cierre_prestacion as file_sss_detalle_aceptado_rechazado.fecha_cierre_presentacion',
                        //'file_sss_detalle_aceptado_rechazado.codigo_error',

                        'afiliado.id as afiliado_id',
                        'afiliado.baja as fecha_baja_sistema'
                    )
                    ->orderBy('file_sss_exportacion.edito', 'asc')
                    ->orderBy('afiliado.cuil_titular', 'asc')
                    ->orderBy('afiliado.tipo_parentesco_code', 'asc')
                    ->get();

                $itemsResult[$periodos[$i]] = $items;
            }
        }

        $itemsTotal = 0;
        foreach ($itemsResult as $key => $value) {
            $itemsTotal += $value->count();
        }

        $viewData = [
            'itemsResult' => $itemsResult,
            'periodo_desde' => $periodo_desde ? $periodo_desde->format('Y-m') : date('Y-m'),
            'periodo_hasta' => $periodo_hasta ? $periodo_hasta->format('Y-m') : date('Y-m'),
            'tipo' => $tipo ? $tipo : 'alta',
            'periodos' => $periodos,
            'itemsTotal' => $itemsTotal,
            'requested' => $requested
        ];

        return view('App.FileSSSExportacion.index', ['viewData' => $viewData]);
    }

    public function archivosEnviados()
    {

        $fileSSS = FileSssImportacionEnviado::orderBy('created_at', 'desc')->paginate(30);

        $viewData = [
            'file_sss' => $fileSSS
        ];

        return view('App.FileSSSExportacion.archivos-enviados', ['viewData' => $viewData]);
    }

    public function addAfiliado(Request $request)
    {
        // Validar los parámetros del request
        $validated = $request->validate([
            'afiliadoId' => 'required|integer|exists:afiliado,id',  // Validar que afiliadoId es requerido, es un entero y existe en la tabla afiliado
            'tipo' => 'required|string',  // Validar que tipo es requerido y es una cadena
            'periodo' => 'required|date_format:Y-m',  // Validar que periodo es requerido y tiene el formato de fecha Y-m (ej. 2025-02)
        ], [
            'afiliadoId.required' => 'El ID del afiliado es obligatorio.',
            'afiliadoId.exists' => 'El ID del afiliado no existe en nuestra base de datos.',
            'tipo.required' => 'El tipo es obligatorio.',
            'periodo.required' => 'El periodo es obligatorio.',
        ]);

        // Crear una nueva instancia de MessageBag almacenada en la sesión
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        // Recibir los parámetros validados
        $afiliadoId = $validated['afiliadoId'];
        $tipo = $validated['tipo'];
        $periodo = \DateTime::createFromFormat('Y-m-d', $validated['periodo'] . '-01');

        // Intentar actualizar el registro
        $item = FileSSSExportacion::leftJoin('afiliado', function ($query) {
            $query->on('afiliado.cuil', '=', 'file_sss_exportacion.cuil');
            $query->on('afiliado.cuil_titular', '=', 'file_sss_exportacion.cuil_titular');
        })
            ->where('afiliado.id', '=', $afiliadoId)
            ->where('periodo', '=', $periodo->format('Y-m-t'))
            ->update(['anulado' => false]);

        // Verificar si se actualizó el registro o si se necesita agregar uno nuevo
        if (!$item) {
            $item = $this->store($afiliadoId, $tipo, $periodo->format('Y-m-t'));
            $messageBag->add('success', 'Afiliado ' . $item['apellido_nombre'] . ' agregado con éxito al listado');
        } else {
            $messageBag->add('danger', 'El Afiliado ' . $item['apellido_nombre'] . ' ya se encuentra en el listado');
        }

        return 200;
    }

    public function deleteAfiliado(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $periodos = json_decode($request->periodos);
        $tipo = $request->tipo;
        $tipo = str_replace('-sistema', '', $tipo);
        $deleted = false;

        for ($i = 0; $i < count($periodos); $i++) {

            $periodo = \DateTime::createFromFormat('Y-m-d', $periodos[$i] . '-01');

            $cuilDocAfiliado = $request->cuilDocAfiliado;

            $item = FileSSSExportacion::where('periodo', '=', $periodo->format('Y-m-t'))
                ->where(function ($query) use ($cuilDocAfiliado) {
                    $query->where('cuil', '=', $cuilDocAfiliado);
                    $query->orWhere('numero_documento', '=', $cuilDocAfiliado);
                })
                ->first();

            if ($item) {
                $item->anulado = true;
                $item->save();

                if ($item['fecha_cierre_presentacion']) {
                    AltaBajaAfiliadoSSSController::storeOrUpdate([
                        'cuil' => $item['cuil'],
                        'cuil_titular' => $item['cuil_titular'],
                        'tipo' => $tipo,
                        'fecha' => $item['fecha_cierre_presentacion'],
                        'delete' => true
                    ]);
                }

                $deleted .= $deleted ? $deleted . ' | ' . $periodo->format('d/m/Y') : 'Afiliado ' . $item['apellido_nombre'] . ' eliminado de la lista con exito ' . $periodo->format('d/m/Y');
            }
        }
        if ($deleted) {
            $messageBag->add('success', $deleted);
        } else {
            $messageBag->add('danger', 'El Cuil - Nro. Doc. no se encuentra en la lista');
        }

        return back();
    }

    public static function store($afiliado, $tipo)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $periodo2 = new \DateTime($afiliado['fecha_sss'] ? $afiliado['fecha_sss'] : $afiliado['fecha_sistema']);

        $presentacion = AltaBajaAfiliadoSSS::where('alta_baja_afiliado_sss.afiliado_id', '=', $afiliado['id'])
            ->where('tipo', '=', $tipo)
            ->where('fecha', '=', $periodo2->format('Y-m-d'))
            ->first();

        if (!$presentacion) {
            $presentacion = new AltaBajaAfiliadoSSS();
            $presentacion->fecha = $periodo2->format('Y-m-d');
            $presentacion->tipo = $tipo;
            $presentacion->afiliado_id = $afiliado['id'];
            $presentacion->status = 'aprobado';
            $presentacion->save();
        }

        $afiliado = Afiliado::find($afiliado['id'])->toArray();
        $afiliado['fecha_alta_sistema'] = $afiliado['alta'];
        $afiliado['fecha_cierre_presentacion'] = $periodo2->format('Y-m-d');

        $idAfiliado = $afiliado['id'];
        unset($afiliado['id']);
        unset($afiliado['created_at']);
        unset($afiliado['updated_at']);

        $item = FileSSSExportacion::where('id_afiliado', '=', $idAfiliado)
            //->where('fecha_cierre_presentacion', '=', $periodo2->format('Y-m-d'))
            ->where('periodo', '=', $periodo2->format('Y-m-t'))
            ->first();

        if (!$item) {
            $item = new FileSSSExportacion();
            $item->periodo = $periodo2->format('Y-m-t');
        }


        $keys = DB::getSchemaBuilder()->getColumnListing('file_sss_exportacion');

        foreach ($keys as $key) {
            if (isset($afiliado[$key]) && $key != 'created_at' && $key != 'updated_at') {
                if ($item[$key] != $afiliado[$key]) {
                    $item[$key] = $afiliado[$key];
                }
            }
        }

        $item->id_afiliado = $idAfiliado;
        $item->edito = false;
        $item->tipo = $tipo;
        $item->periodo = $periodo2->format('Y-m-t');
        $item->fecha_cierre_presentacion = $afiliado['fecha_cierre_presentacion'];
        $item->anulado = false;

        if ($item['cuil_titular'] == '20128041444') {
            //dd($item);
        }

        $item->save();

        // $messageBag->add('success', 'Actualizado ' . $item->apellido_nombre . ' ' . $periodo->format('Y-m-d'));

        return $item;
    }

    function updateMany($items)
    {

        foreach ($items as $keyItem => $item) {
            $afiliado = Afiliado::find($item['id_afiliado']);

            if ($afiliado) {
                $afiliado = $afiliado->toArray();

                $keys = DB::getSchemaBuilder()->getColumnListing('file_sss_exportacion');

                foreach ($keys as $key) {
                    if (isset($afiliado[$key]) && $key != 'created_at' && $key != 'updated_at' && $key != 'id') {
                        $item[$key] = $afiliado[$key];
                    }
                }

                if (AltaBajaAfiliadoSistema::whereYear('fecha', '=', \DateTime::createFromFormat('Y-m-d', $item['periodo'])->format('Y'))
                    ->whereMonth('fecha', '=', \DateTime::createFromFormat('Y-m-d', $item['periodo'])->format('m'))
                    ->where('tipo', '=', $item['tipo'])
                    ->where('afiliado_id', '=', $afiliado['id'])
                    ->first()
                ) {
                    $item['edito'] = 0;
                } else {
                    $item['edito'] = 1;
                }

                $item->save();
            }
        }

        return $items;
    }

    public function finish(Request $request)
    {

        //dd($request->periodos);
        $periodos = json_decode($request->periodos);

        $tipo = $request->tipo;

        $fileName = $tipo . '_' . date('Y-m-d_H-i-s') . '.txt';
        $path = '/exportSSS' . '/' . $fileName;
        Storage::disk('local')->put($path, '');

        foreach ($periodos as $key => $value) {
            $periodos[$key] = explode('-', $periodos[$key]);
        }

        $items = FileSSSExportacion::where('anulado', false)
            ->where('tipo', $tipo);

        $items = $items->where(function ($query) use ($periodos) {
            foreach ($periodos as $key => $value) {
                if ($key == 0) {
                    $query->where(function ($query2) use ($value) {
                        $query2->whereYear('periodo', $value[0]);
                        $query2->whereMonth('periodo', $value[1]);
                    });
                } else {
                    $query->orWhere(function ($query2) use ($value) {
                        $query2->whereYear('periodo', $value[0]);
                        $query2->whereMonth('periodo', $value[1]);
                    });
                }
            };
        });

        $items = $items->orderBy('edito', 'asc')->get();

        foreach ($items as $key => $item) {
            //$stringFile = $this->generateRowFileSSSPanel($item, $tipo, $request->fechaCierrePresentacion);
            $stringFile = $this->generateRowFileSSS($item, $tipo, $item['fecha_cierre_presentacion']);
            $stringFile = mb_strtoupper($stringFile);
            $stringFile = mb_convert_encoding($stringFile, "Windows-1252");
            Storage::disk('local')->append($path, ($key ? chr(13) : '') . $stringFile, null);
        }
        if (count($items)) {
            Storage::disk('local')->append($path, ($key != (count($items) - 1) ? chr(13) : ''), null);
        }

        return Response::download(storage_path('app' . $path), $tipo . '.txt');
    }

    public function finishExcel(Request $request)
    {
        $periodos = array_unique(json_decode($request->periodos)); // eliminar periodos repetidos
        $tipo = $request->tipo;
        $fileName = $tipo . '_' . date('Y-m-d_H-i-s') . '.xlsx';

        foreach ($periodos as $key => $value) {
            $periodos[$key] = explode('-', $periodos[$key]);
        }
        //dd($periodos);



        // Obtener todos los items de una sola vez para evitar duplicados
        $items = FileSSSExportacion::where('anulado', false)
            ->where('tipo', $tipo);

        $items = $items->where(function ($query) use ($periodos) {
            foreach ($periodos as $key => $value) {
                if ($key == 0) {
                    $query->where(function ($query2) use ($value) {
                        $query2->whereYear('periodo', $value[0]);
                        $query2->whereMonth('periodo', $value[1]);
                    });
                } else {
                    $query->orWhere(function ($query2) use ($value) {
                        $query2->whereYear('periodo', $value[0]);
                        $query2->whereMonth('periodo', $value[1]);
                    });
                }
            };
        });

        $items = $items->orderBy('edito', 'asc')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Cabecera
        $headers = [
            'CUIT Empleador',
            'CUIL Titular',
            'Tipo Parentesco',
            'CUIL',
            'Tipo Documento',
            'Número Documento',
            'Apellido y Nombre',
            'Sexo',
            'Estado Civil',
            'Fecha Nacimiento',
            'Localidad',
            'Provincia',
            'Situación',
            'Incapacidad',
            'Beneficiario',
            'Fecha Alta',
            'Fecha Movimiento',
            'Filial'
        ];
        $sheet->fromArray($headers, null, 'A1');

        $rowIndex = 2;

        foreach ($items as $item) {

            // Fecha de movimiento según tipo
            switch ($tipo) {
                case 'alta':
                    $fechaMovimiento = $item->fecha_cierre_presentacion ? date('d/m/Y', strtotime($item->fecha_cierre_presentacion)) : '';
                    break;
                case 'baja':
                    $fechaMovimiento = $item->baja ? date('d/m/Y', strtotime($item->baja)) : '';
                    break;
                case 'modificacion':
                    $fechaMovimiento = $item->modificacion ? date('d/m/Y', strtotime($item->modificacion)) : '';
                    break;
                default:
                    $fechaMovimiento = '';
                    break;
            }

            $row = [
                $item->cuit_empleador,
                $item->cuil_titular,
                $item->tipo_parentesco_code,
                $item->cuil,
                $item->tipo_documento_code,
                $item->numero_documento,
                $item->apellido_nombre,
                $item->tipo_sexo_code,
                $item->estado_civil_code,
                $item->fecha_nacimiento ? date('d/m/Y', strtotime($item->fecha_nacimiento)) : '',
                $item->localidad,
                $item->provincia_code,
                $item->tipo_situacion_code,
                $item->tipo_incapacidad_code,
                $item->tipo_beneficiario_code,
                $item->fecha_alta_sistema ? date('d/m/Y', strtotime($item->fecha_alta_sistema)) : '',
                $fechaMovimiento,
                $item->filial_code
            ];

            // Escribir fila
            $sheet->fromArray($row, null, 'A' . $rowIndex);

            // Colorear de naranja si 'edito' = true
            if ($item->edito) {
                $sheet->getStyle('A' . $rowIndex . ':' . $sheet->getHighestColumn() . $rowIndex)
                    ->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('FFFFC000');
            }

            $rowIndex++;
        }

        // Auto-ajustar columnas
        foreach (range('A', $sheet->getHighestColumn()) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);

        ob_start();
        $writer->save('php://output');
        $excelOutput = ob_get_clean();

        return response($excelOutput)
            ->header('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"')
            ->header('Cache-Control', 'max-age=0');
    }

    public function finishPdf(Request $request)
    {
        $periodos = array_unique(json_decode($request->periodos));
        $tipo = $request->tipo;
        $fileName = $tipo . '_' . date('Y-m-d_H-i-s') . '.pdf';

        $yearsMonths = array_map(function ($p) {
            $dt = \DateTime::createFromFormat('Y-m', $p);
            return [$dt->format('Y'), $dt->format('m')];
        }, $periodos);

        $items = FileSSSExportacion::where('anulado', false)
            ->where('tipo', $tipo)
            ->where(function ($q) use ($yearsMonths) {
                foreach ($yearsMonths as [$y, $m]) {
                    $q->orWhere(function ($q2) use ($y, $m) {
                        $q2->whereYear('periodo', $y)
                            ->whereMonth('periodo', $m);
                    });
                }
            })
            ->orderBy('edito', 'asc')
            ->get();

        // Pasar datos a la vista Blade
        $pdf = Pdf::loadView('App.FileSSSExportacion.pdf', [
            'items' => $items,
            'tipo' => $tipo
        ])->setPaper('a4', 'landscape'); // Hoja horizontal

        return $pdf->download($fileName);
    }

    function generateRowFileSSS($afiliado, $tipo, $fechaCierrePresentacion)
    {

        $row = Helper::mb_str_pad($afiliado->obra_social_code, 6, "0", STR_PAD_LEFT) . '|';

        // CUIT EMPLEADOR
        $row .= Helper::mb_str_pad(substr($afiliado->cuit_empleador, 0, 11), 11, "0", STR_PAD_LEFT) . '|';

        // CUIL TITULAR
        $row .= Helper::mb_str_pad(substr($afiliado->cuil_titular, 0, 11), 11, "0", STR_PAD_LEFT) . '|';

        // PARENTESCO
        $row .= Helper::mb_str_pad($afiliado->tipo_parentesco_code, 2, "0", STR_PAD_LEFT) . '|';

        // CUIL BENEFICIARIO
        $cuil = $afiliado->cuil ?: $afiliado->cuil_titular;
        $row .= Helper::mb_str_pad(substr($cuil, 0, 11), 11, "0", STR_PAD_LEFT) . '|';

        // TIPO DOCUMENTO
        $row .= Helper::mb_str_pad($afiliado->tipo_documento_code, 2) . '|';

        // N° DOCUMENTO
        $row .= Helper::mb_str_pad(substr($afiliado->numero_documento, 0, 8), 8, "0", STR_PAD_LEFT) . '|';

        // APELLIDO Y NOMBRE
        $row .= Helper::mb_str_pad(mb_substr($afiliado->apellido_nombre, 0, 30), 30) . '|';

        // SEXO, ESTADO CIVIL, FECHA NAC, NACIONALIDAD
        $row .= $afiliado->tipo_sexo_code . '|';
        $row .= Helper::mb_str_pad($afiliado->estado_civil_code, 2, "0", STR_PAD_LEFT) . '|';
        $row .= date("dmY", strtotime($afiliado->fecha_nacimiento)) . '|';
        $row .= Helper::mb_str_pad($afiliado->nacionalidad_code, 3, "0", STR_PAD_LEFT) . '|';

        // DOMICILIO
        $row .= Helper::mb_str_pad(mb_substr($afiliado->calle, 0, 20), 20) . '|';
        $row .= Helper::mb_str_pad(substr($afiliado->numero_puerta, 0, 5), 5) . '|';
        $row .= Helper::mb_str_pad(substr($afiliado->piso, 0, 4), 4) . '|';
        $row .= Helper::mb_str_pad(substr($afiliado->departamento, 0, 4), 4) . '|';
        $row .= Helper::mb_str_pad(mb_substr($afiliado->localidad, 0, 20), 20) . '|';
        $row .= Helper::mb_str_pad(substr($afiliado->codigo_postal, 0, 8), 8) . '|';
        $row .= Helper::mb_str_pad($afiliado->provincia_code, 2, "0", STR_PAD_LEFT) . '|';
        $row .= Helper::mb_str_pad($afiliado->tipo_domicilio_code, 2, "0", STR_PAD_LEFT) . '|';

        // TELÉFONO
        $telefono = trim(($afiliado->telefono ?? '') . '/' . ($afiliado->telefono_celular ?? ''));
        $row .= Helper::mb_str_pad(mb_substr($telefono, 0, 20), 20) . '|';

        // SITUACIÓN, INCAPACIDAD, TIPO BENEFICIARIO
        $row .= Helper::mb_str_pad($afiliado->tipo_situacion_code, 2, "0", STR_PAD_LEFT) . '|';
        $row .= Helper::mb_str_pad($afiliado->tipo_incapacidad_code, 2, "0", STR_PAD_LEFT) . '|';
        $row .= Helper::mb_str_pad($afiliado->tipo_beneficiario_code, 1, "0", STR_PAD_LEFT) . '|';

        // FECHAS
        $row .= (new \DateTime($afiliado->fecha_alta_sistema))->format('dmY') . '|';
        //$row .= (new \DateTime($fechaCierrePresentacion))->format('dmY') . '|';
        $row .= (new \DateTime($fechaCierrePresentacion))->format('dmY');

        // CÓDIGO MOVIMIENTO
        switch ($tipo) {
            case 'alta':
                $code = 'A';
                break;
            case 'baja':
                $code = 'B';
                break;
            case 'modificacion':
                $code = 'M';
                break;
            case 'cambio_cuil':
                $code = 'C';
                break;
            default:
                $code = '';
                break;
        }

        //$row .= $code;
        return $row;
    }

    function generateRowFileSSSPanel($afiliado, $tipo, $fechaCierrePresentacion)
    {

        //$row = $afiliado->obra_social_code . '|';
        $row = Helper::mb_str_pad('', 6) . '|';

        if (strlen($afiliado->cuit_empleador) > 11) {
            $row = $row . mb_substr($afiliado->cuit_empleador, 0, 11) . '|';
        }
        if (strlen($afiliado->cuit_empleador) == 11) {
            $row = $row . $afiliado->cuit_empleador . '|';
        }
        if (strlen($afiliado->cuit_empleador) < 11) {
            $row = $row . Helper::mb_str_pad($afiliado->cuit_empleador, 11, "0", STR_PAD_LEFT) . '|';
        }

        if (strlen($afiliado->cuil_titular) > 11) {
            $row = $row . mb_substr($afiliado->cuil_titular, 0, 11) . '|';
        }
        if (strlen($afiliado->cuil_titular) == 11) {
            $row = $row . $afiliado->cuil_titular . '|';
        }
        if (strlen($afiliado->cuil_titular) < 11) {
            $row = $row . Helper::mb_str_pad($afiliado->cuil_titular, 11, "0", STR_PAD_LEFT) . '|';
        }

        $row = $row . $afiliado->tipo_parentesco_code . '|';

        if (strlen($afiliado->cuil) > 11) {
            $row = $row . mb_substr($afiliado->cuil, 0, 11) . '|';
        }
        if (strlen($afiliado->cuil) == 11) {
            $row = $row . $afiliado->cuil . '|';
        }
        if (strlen($afiliado->cuil) < 11) {
            $row = $row . Helper::mb_str_pad($afiliado->cuil, 11) . '|';
        }

        $row = $row . $afiliado->tipo_documento_code . '|';

        if (strlen($afiliado->numero_documento) > 8) {
            $row = $row . mb_substr($afiliado->numero_documento, 0, 8) . '|';
        }
        if (strlen($afiliado->numero_documento) == 8) {
            $row = $row . $afiliado->numero_documento . '|';
        }
        if (strlen($afiliado->numero_documento) < 8) {
            $row = $row . Helper::mb_str_pad($afiliado->numero_documento, 8, "0", STR_PAD_LEFT) . '|';
        }

        if (strlen($afiliado->apellido_nombre) > 30) {
            $row = $row . mb_substr($afiliado->apellido_nombre, 0, 30) . '|';
        }
        if (strlen($afiliado->apellido_nombre) == 30) {
            $row = $row . $afiliado->apellido_nombre . '|';
        }
        if (strlen($afiliado->apellido_nombre) < 30) {
            $row = $row . Helper::mb_str_pad($afiliado->apellido_nombre, 30) . '|';
        }

        $row = $row . $afiliado->tipo_sexo_code . '|';
        $row = $row . $afiliado->estado_civil_code . '|';
        $row = $row . date("dmY", strtotime($afiliado->fecha_nacimiento)) . '|';
        // $row = $row . $afiliado->nacionalidad_code . '|';

        /*
        if (strlen($afiliado->calle) > 20) {
            $row = $row . mb_substr($afiliado->calle, 0, 20) . '|';
        }
        if (strlen($afiliado->calle) == 20) {
            $row = $row . $afiliado->calle . '|';
        }
        if (strlen($afiliado->calle) < 20) {
            $row = $row . Helper::mb_str_pad($afiliado->calle, 20) . '|';
        }
        */

        /*
        if (strlen($afiliado->numero_puerta) > 5) {
            $row = $row . mb_substr($afiliado->numero_puerta, 0, 4) . '|';
        }
        if (strlen($afiliado->numero_puerta) == 5) {
            $row = $row . $afiliado->numero_puerta . '|';
        }
        if (strlen($afiliado->numero_puerta) < 5) {
            $row = $row . Helper::mb_str_pad($afiliado->numero_puerta, 5) . '|';
        }
        */

        /*
        if (strlen($afiliado->piso) > 4) {
            $row = $row . mb_substr($afiliado->piso, 0, 3) . '|';
        }
        if (strlen($afiliado->piso) == 4) {
            $row = $row . $afiliado->piso . '|';
        }
        if (strlen($afiliado->piso) < 4) {
            $row = $row . Helper::mb_str_pad($afiliado->piso, 4) . '|';
        }
        */

        /*
        if (strlen($afiliado->departamento) > 4) {
            $row = $row . mb_substr($afiliado->departamento, 0, 3) . '|';
        }
        if (strlen($afiliado->departamento) == 4) {
            $row = $row . $afiliado->departamento . '|';
        }
        if (strlen($afiliado->departamento) < 4) {
            $row = $row . Helper::mb_str_pad($afiliado->departamento, 4) . '|';
        }
        */

        if ($afiliado->localidad) {
            if (strlen($afiliado->localidad) > 20) {
                $row = $row . mb_substr($afiliado->localidad, 0, 20) . '|';
            }
            if (strlen($afiliado->localidad) == 20) {
                $row = $row . $afiliado->localidad . '|';
            }
            if (strlen($afiliado->localidad) < 20) {
                $row = $row . Helper::mb_str_pad($afiliado->localidad, 20) . '|';
            }
        } else {
            $row = $row . Helper::mb_str_pad('', 20) . '|';
        }

        /*
        if ($afiliado->codigo_postal) {
            if (strlen($afiliado->codigo_postal) > 8) {
                $row = $row . mb_substr($afiliado->codigo_postal, 0, 7) . '|';
            }
            if (strlen($afiliado->codigo_postal) == 8) {
                $row = $row . $afiliado->codigo_postal . '|';
            }
            if (strlen($afiliado->codigo_postal) < 8) {
                $row = $row . Helper::mb_str_pad($afiliado->codigo_postal, 8) . '|';
            }
        } else {
            $row = $row . Helper::mb_str_pad('', 8) . '|';
        }
        */

        if ($afiliado->provincia_code) {
            $row = $row . $afiliado->provincia_code . '|';
        } else {
            $row = $row . Helper::mb_str_pad('', 2) . '|';
        }


        /*
        if ($afiliado->tipo_domicilio_code) {
            $row = $row . $afiliado->tipo_domicilio_code . '|';
        } else {
            $row = $row . Helper::mb_str_pad('', 2) . '|';
        }
        */

        /*
        $telefono = $afiliado->telefono;
        if ($afiliado->telefono_celular) {
            $telefono = $telefono . '/' . $afiliado->telefono_celular;
        }

        if (strlen($telefono) > 20) {
            $row = $row . mb_substr($telefono, 0, 20) . '|';
        }
        if (strlen($telefono) == 20) {
            $row = $row . $telefono . '|';
        }
        if (strlen($telefono) < 20) {
            $row = $row . Helper::mb_str_pad($telefono, 20) . '|';
        }
        */

        $row = $row . $afiliado->tipo_situacion_code . '|';
        $row = $row . $afiliado->tipo_incapacidad_code . '|';
        $row = $row . $afiliado->tipo_beneficiario_code . '|';

        $row = $row . (new \DateTime($afiliado->fecha_alta_sistema))->format('dmY')  . '|';

        switch ($tipo) {
            case 'alta':
                $fecha = (\DateTime::createFromFormat('Y-m-d', $fechaCierrePresentacion))->format('dmY');
                break;
            case 'baja':
                $fecha = $afiliado->baja ? (\DateTime::createFromFormat('Y-m-d', $afiliado->baja))->format('dmY') : '';
                break;
            case 'modificacion':
                $fecha = $afiliado->modificacion ? (\DateTime::createFromFormat('Y-m-d', $afiliado->modificacion))->format('dmY') : '';
                break;
            default:
                # code...
                break;
        }
        $row = $row . $fecha . '|';
        $row = $row . $afiliado->filial_code . '|';

        //$row = $row . (new \DateTime($fechaCierrePresentacion))->format('dmY') . '|';


        //$row = $row . $code . '|';

        return $row;
    }

    public function agregarFaltantes()
    {
        $cuilAfiliados = ['20589889046', '20403649849', '27412173576', '20334707467', '27410406808', '27526505803', '20561520691', '20267300691', '27427049596', '27384482800', '27425582874', '20465753227', '27528742225', '27422362687', '20346287560', '27482561492', '27507589532', '23526931459', '27374355061', '27585033354', '27260940398', '20416510580', '27584288340', '23424342904', '20546185711', '20357501831', '27358726629', '20541841610', '20393625865', '27395363862', '27582395026', '20310190323', '27299207310', '27581215075', '27436384861', '27487263864', '20510897243', '20255095936', '20471087298', '27509407121', '20457905816', '27556176081', '20382925549', '27577655222', '20295682672', '20258705158', '20417073559', '20352563537', '27219848191', '20215572529', '20554087028', '27572050543', '20554346341', '20232602016', '27287281825', '20452914922', '27543640730', '20395052498', '27391727096', '20207601560', '20561335045', '20383730326', '20320151806', '20267966703', '23507204694', '27434755684', '23245215819', '20352932966', '20289267299', '27278747587', '20127620742', '23243330629', '27307713360', '23452474999', '20468494524', '27507261308', '20287697024', '20218283188', '23460046289', '20175102044', '27179943544', '20428675259', '20464448072', '27179932518', '20177291065', '20206933659', '23382038444', '20476340226', '20223950532', '20185679994', '27243984586', '27422660289', '20220433626', '20144801785', '27214221824'];

        $request = new Request();
        $request['afiliadoId'] = '';
        $request['tipo'] = 'alta';
        $request['periodo'] = '2021-10';

        for ($i = 0; $i < count($cuilAfiliados); $i++) {

            $afiliado = \App\Models\Afiliado::select('id')
                ->where('cuil', '=', $cuilAfiliados[$i])
                ->where('activo', '=', true)
                ->get();

            if (count($afiliado) > 1) {
                //dd($afiliado);
            } else 
            if (count($afiliado) == 0) {
                //dd($afiliado);
            } else {
                $request['afiliadoId'] = $afiliado[0]->id;
                \App\Http\Controllers\App\FileSSSExportacion\FileSSSExportacionController::addAfiliado($request);
            }
        }

        dd('DONE');
    }

    function obtenerMesesEntre($fechaInicio, $fechaFin)
    {
        $meses = array();

        $fechaInicio = new \DateTime($fechaInicio);
        $fechaFin = new \DateTime($fechaFin);

        // Añadir el primer mes
        $meses[] = $fechaInicio->format('Y-m');

        // Iterar para obtener los meses intermedios
        while ($fechaInicio->format('Y-m') < $fechaFin->format('Y-m')) {
            $fechaInicio->modify('+1 month');
            $meses[] = $fechaInicio->format('Y-m');
        }

        return $meses;
    }

    public function copyConfirmacionToPresentacion(Request $request)
    {

        /*
        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $afiliados = Afiliado::leftJoin('file_sss_exportacion', function ($query) use ($periodo, $tipo) {
                $query->on('file_sss_exportacion.cuil', '=', 'afiliado.cuil');
                $query->on('file_sss_exportacion.cuil_titular', '=', 'afiliado.cuil_titular');
                $query->where('file_sss_exportacion.periodo', '=', $periodo->format('Y-m-t'));
                $query->where('file_sss_exportacion.tipo', '=', $tipo);
            })
            ->leftJoin(
                DB::raw('(SELECT id_afiliado, MAX(fecha) as fecha_maxima FROM alta_baja_afiliado_recive GROUP BY id_afiliado) as latest'),
                function ($join) {
                    $join->on('latest.id_afiliado', '=', 'afiliado.id');
                })
            ->select('afiliado.id', 'latest.fecha_maxima')
            ->whereNull('file_sss_exportacion.id')
            ->whereNotNUll('afiliado.cuil')
            ->whereNotNull('latest.fecha_maxima')
            ->orderBy('alta', 'desc')
            ->groupBy('afiliado.cuil');

        dd($afiliados);
        */

        return 200;
    }

    public function importarEnviado(Request $request)
    {
        try {

            // Create a new MessageBag instance flashed to the session.
            $messageBag = session()->get('messageBag') ?? new MessageBag;
            request()->session()->flash('messageBag', $messageBag);

            // Verifica si se subió el archivo
            if (!$request->hasFile('input_file_import_sss_archivo_enviado')) {
                return response()->json(['error' => 'No se envió ningún archivo'], 400);
            }

            // Crea el registro en la base de datos
            $newFile = new FileSssImportacionEnviado();
            $newFile->name = $request->input_file_import_sss_archivo_enviado->getClientOriginalName();
            $newFile->path = $request->input_file_import_sss_archivo_enviado->store('importSSS');;
            $newFile->save();

            // Lee el archivo guardado
            $contenido = file(storage_path("app/" . $newFile->path), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            //$contenido = fopen(storage_path("app/" . $newFile->path), "r");
            $saved = [];

            $periodo = '';

            foreach ($contenido as $linea) {
                $campos = explode('|', $linea);

                // Ignorar línea vacía o incompleta
                if (count($campos) < 26) {
                    continue;
                }



                try {
                    $newItem = new FileSssDetalleImportacionEnviado();

                    $newItem->id_file = $newFile->id;

                    $newItem->obra_social_code        = trim($campos[0] ?? '');
                    $newItem->cuit_empleador          = trim($campos[1] ?? '');
                    $newItem->cuil_titular            = trim($campos[2] ?? '');
                    $newItem->tipo_parentesco_code    = trim($campos[3] ?? '');
                    $newItem->cuil                    = trim($campos[4] ?? '');
                    $newItem->tipo_documento_code     = trim($campos[5] ?? '');
                    $newItem->numero_documento        = trim($campos[6] ?? '');
                    $newItem->apellido_nombre         = trim($campos[7] ?? '');
                    $newItem->tipo_sexo_code          = trim($campos[8] ?? '');
                    $newItem->estado_civil_code       = trim($campos[9] ?? '');
                    $newItem->fecha_nacimiento        = trim($campos[10] ?? '');
                    $newItem->nacionalidad_code       = trim($campos[11] ?? '');
                    $newItem->calle                   = trim($campos[12] ?? '');
                    $newItem->numero_puerta           = trim($campos[13] ?? '');
                    $newItem->piso                    = trim($campos[14] ?? '');
                    $newItem->departamento            = trim($campos[15] ?? '');
                    $newItem->localidad               = trim($campos[16] ?? '');
                    $newItem->codigo_postal           = trim($campos[17] ?? '');
                    $newItem->provincia_code          = trim($campos[18] ?? '');
                    $newItem->tipo_domicilio_code     = trim($campos[19] ?? '');
                    $newItem->telefono                = trim($campos[20] ?? '');
                    $newItem->tipo_situacion_code     = trim($campos[21] ?? '');
                    $newItem->tipo_incapacidad_code   = trim($campos[22] ?? '');
                    $newItem->tipo_beneficiario_code  = trim($campos[23] ?? '');
                    $newItem->fecha_alta_sistema      = trim($campos[24] ?? '');
                    $newItem->fecha_cierre            = trim($campos[25] ?? '');
                    $newItem->tipo                    = trim($campos[26] ?? '');
                    $newItem->save();

                    $periodo = $newItem->fecha_cierre;

                    $saved[] = $newItem;
                } catch (\Exception $ex) {
                    Log::error($ex);
                    foreach ($saved as $key => $value) {
                        $value->delete();
                    }
                    $newFile->delete();
                    $messageBag->add('danger', 'Hubo un problema con el archivo importado, contacte con el area de sistemas');
                    return back();
                }
            }

            $newFile->periodo = \DateTime::createFromFormat('dmY', $periodo)->format('Y-m-d');
            $newFile->save();

            $messageBag->add('success', 'Archivo importado exitosamente');
            return back();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function aceptadosRechazadosEnviadosView(Request $request)
    {
        return view('App.FileSSSExportacion.comparacion', ['viewData' => []]);
    }


    public function aceptadosRechazadosEnviados(Request $request)
    {

        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        if (!$request->fecha_cierre_presentacion_desde || !$request->fecha_cierre_presentacion_hasta) {
            $messageBag->add('danger', 'Debe indicar fecha desde/hasta');
            return back();
        }

        $codigosError = [];
        $validacionesCuil = [];

        //dd($request->all());
        if ($request->b_codigo_error == 'sin_respuesta') {
            $items = FileSssDetalleImportacionEnviado::leftJoin('file_sss_detalle_aceptado_rechazado', function ($join) {
                // CUIL
                $join->whereRaw("
                        TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_importacion_enviado.cuil))
                        LIKE
                        CONCAT(TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_aceptado_rechazado.cuil)), '%')
                    ");

                // CUIL titular
                $join->whereRaw("
                        TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_importacion_enviado.cuil_titular))
                        LIKE
                        CONCAT(TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_aceptado_rechazado.cuil_titular)), '%')
                    ");

                // Fecha
                $join->on(
                    DB::raw("DATE_FORMAT(STR_TO_DATE(file_sss_detalle_importacion_enviado.fecha_cierre, '%d%m%Y'), '%Y-%m')"),
                    '=',
                    DB::raw("DATE_FORMAT(file_sss_detalle_aceptado_rechazado.fecha_cierre_prestacion, '%Y-%m')")
                );

                // No eliminados
                $join->whereNull('file_sss_detalle_aceptado_rechazado.deleted_at');

                // Movimiento
                $join->on(
                    'file_sss_detalle_importacion_enviado.tipo',
                    '=',
                    'file_sss_detalle_aceptado_rechazado.codigo_movimiento'
                );
            })
                ->leftJoin('afiliado', function ($join) {
                    $join->whereRaw("
                    TRIM(LEADING '0' FROM LTRIM(afiliado.cuil)) 
                    LIKE 
                    CONCAT(TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_importacion_enviado.cuil)), '%')
                ");

                    $join->on('afiliado.tipo_parentesco_code', '=', 'file_sss_detalle_importacion_enviado.tipo_parentesco_code');
                })
                ->select(
                    'file_sss_detalle_aceptado_rechazado.id',

                    'file_sss_detalle_importacion_enviado.apellido_nombre as file_sss_detalle_importacion_enviado.apellido_nombre',
                    'file_sss_detalle_importacion_enviado.cuit_empleador as file_sss_detalle_importacion_enviado.cuit_empleador',
                    'file_sss_detalle_importacion_enviado.cuil_titular as file_sss_detalle_importacion_enviado.cuil_titular',
                    'file_sss_detalle_importacion_enviado.tipo_parentesco_code as file_sss_detalle_importacion_enviado.tipo_parentesco_code',
                    'file_sss_detalle_importacion_enviado.cuil as file_sss_detalle_importacion_enviado.cuil',
                    'file_sss_detalle_importacion_enviado.tipo_documento_code as file_sss_detalle_importacion_enviado.tipo_documento_code',
                    'file_sss_detalle_importacion_enviado.numero_documento as file_sss_detalle_importacion_enviado.numero_documento',
                    'file_sss_detalle_importacion_enviado.tipo_sexo_code as file_sss_detalle_importacion_enviado.tipo_sexo_code',
                    'file_sss_detalle_importacion_enviado.estado_civil_code as file_sss_detalle_importacion_enviado.estado_civil_code',
                    'file_sss_detalle_importacion_enviado.fecha_nacimiento as file_sss_detalle_importacion_enviado.fecha_nacimiento',
                    'file_sss_detalle_importacion_enviado.nacionalidad_code as file_sss_detalle_importacion_enviado.nacionalidad_code',
                    'file_sss_detalle_importacion_enviado.calle as file_sss_detalle_importacion_enviado.calle',
                    'file_sss_detalle_importacion_enviado.numero_puerta as file_sss_detalle_importacion_enviado.numero_puerta',
                    'file_sss_detalle_importacion_enviado.piso as file_sss_detalle_importacion_enviado.piso',
                    'file_sss_detalle_importacion_enviado.departamento as file_sss_detalle_importacion_enviado.departamento',
                    'file_sss_detalle_importacion_enviado.localidad as file_sss_detalle_importacion_enviado.localidad',
                    'file_sss_detalle_importacion_enviado.codigo_postal as file_sss_detalle_importacion_enviado.codigo_postal',
                    'file_sss_detalle_importacion_enviado.provincia_code as file_sss_detalle_importacion_enviado.provincia_code',
                    'file_sss_detalle_importacion_enviado.tipo_domicilio_code as file_sss_detalle_importacion_enviado.tipo_domicilio_code',
                    'file_sss_detalle_importacion_enviado.telefono as file_sss_detalle_importacion_enviado.telefono',
                    'file_sss_detalle_importacion_enviado.tipo_situacion_code as file_sss_detalle_importacion_enviado.tipo_situacion_code',
                    'file_sss_detalle_importacion_enviado.tipo_incapacidad_code as file_sss_detalle_importacion_enviado.tipo_incapacidad_code',
                    'file_sss_detalle_importacion_enviado.tipo_beneficiario_code as file_sss_detalle_importacion_enviado.tipo_beneficiario_code',
                    'file_sss_detalle_importacion_enviado.fecha_alta_sistema as file_sss_detalle_importacion_enviado.fecha_alta_sistema',
                    'file_sss_detalle_importacion_enviado.fecha_cierre as file_sss_detalle_importacion_enviado.fecha_cierre_presentacion',
                    'file_sss_detalle_importacion_enviado.tipo as file_sss_detalle_importacion_enviado.tipo',

                    'afiliado.id as afiliado_id',
                    'afiliado.cuil_titular as afiliado_cuil_titular',
                    'afiliado.cuil as afiliado_cuil',
                    'afiliado.alta'
                )
                ->whereNull('file_sss_detalle_aceptado_rechazado.id');

            if ($request->fecha_cierre_presentacion) {
                $fecha = \DateTime::createFromFormat('Y-m', $request->fecha_cierre_presentacion);
                $mes   = $fecha->format('m');
                $anio  = $fecha->format('Y');

                $items = $items
                    ->whereRaw("MONTH(STR_TO_DATE(file_sss_detalle_importacion_enviado.fecha_cierre, '%d%m%Y')) = ?", [$mes])
                    ->whereRaw("YEAR(STR_TO_DATE(file_sss_detalle_importacion_enviado.fecha_cierre, '%d%m%Y')) = ?", [$anio]);
            }

            if ($request->codigo_movimiento) {
                $items = $items->where('file_sss_detalle_importacion_enviado.tipo', '=', $request->codigo_movimiento);
            }

            if ($request->apellido_nombre) {
                $items = $items->where('file_sss_detalle_importacion_enviado.apellido_nombre', 'like', '%' . $request->apellido_nombre . '%');
            }

            if ($request->cuil) {
                $items = $items->whereRaw("
                    TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_importacion_enviado.cuil))
                    LIKE
                    CONCAT('%', TRIM(LEADING '0' FROM LTRIM(?)), '%')
                ", [$request->cuil]);
            }

            //dd($items->get()[0]);
        } else {
            $items = FileSSSDetalleAceptadoRechazado::leftJoin('file_sss_detalle_importacion_enviado', function ($join) {
                // CUIL
                $join->whereRaw("
                    TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_importacion_enviado.cuil))
                    LIKE
                    CONCAT(TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_aceptado_rechazado.cuil)), '%')
                ");

                // CUIL titular
                $join->whereRaw("
                    TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_importacion_enviado.cuil_titular))
                    LIKE
                    CONCAT(TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_aceptado_rechazado.cuil_titular)), '%')
                ");

                // Fecha
                $join->on(
                    DB::raw("DATE_FORMAT(STR_TO_DATE(file_sss_detalle_importacion_enviado.fecha_cierre, '%d%m%Y'), '%Y-%m')"),
                    '=',
                    DB::raw("DATE_FORMAT(file_sss_detalle_aceptado_rechazado.fecha_cierre_prestacion, '%Y-%m')")
                );

                // Movimiento
                $join->on(
                    'file_sss_detalle_importacion_enviado.tipo',
                    '=',
                    'file_sss_detalle_aceptado_rechazado.codigo_movimiento'
                );
            })
            ->leftJoin('file_sss_aceptado_rechazado', 'file_sss_aceptado_rechazado.id', '=', 'file_sss_detalle_aceptado_rechazado.file_id')
            ->leftJoin('afiliado', function ($join) {
                $join->whereRaw("
                TRIM(LEADING '0' FROM LTRIM(afiliado.cuil))
                LIKE
                CONCAT(TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_aceptado_rechazado.cuil)), '%')
            ");

                $join->on(
                    'afiliado.tipo_parentesco_code',
                    '=',
                    'file_sss_detalle_aceptado_rechazado.codigo_parentesco'
                );
            })
            ->select(
                'file_sss_detalle_aceptado_rechazado.*',

                'file_sss_detalle_importacion_enviado.apellido_nombre as file_sss_detalle_importacion_enviado.apellido_nombre',
                'file_sss_detalle_importacion_enviado.cuit_empleador as file_sss_detalle_importacion_enviado.cuit_empleador',
                'file_sss_detalle_importacion_enviado.cuil_titular as file_sss_detalle_importacion_enviado.cuil_titular',
                'file_sss_detalle_importacion_enviado.tipo_parentesco_code as file_sss_detalle_importacion_enviado.tipo_parentesco_code',
                'file_sss_detalle_importacion_enviado.cuil as file_sss_detalle_importacion_enviado.cuil',
                'file_sss_detalle_importacion_enviado.tipo_documento_code as file_sss_detalle_importacion_enviado.tipo_documento_code',
                'file_sss_detalle_importacion_enviado.numero_documento as file_sss_detalle_importacion_enviado.numero_documento',
                'file_sss_detalle_importacion_enviado.tipo_sexo_code as file_sss_detalle_importacion_enviado.tipo_sexo_code',
                'file_sss_detalle_importacion_enviado.estado_civil_code as file_sss_detalle_importacion_enviado.estado_civil_code',
                'file_sss_detalle_importacion_enviado.fecha_nacimiento as file_sss_detalle_importacion_enviado.fecha_nacimiento',
                'file_sss_detalle_importacion_enviado.nacionalidad_code as file_sss_detalle_importacion_enviado.nacionalidad_code',
                'file_sss_detalle_importacion_enviado.calle as file_sss_detalle_importacion_enviado.calle',
                'file_sss_detalle_importacion_enviado.numero_puerta as file_sss_detalle_importacion_enviado.numero_puerta',
                'file_sss_detalle_importacion_enviado.piso as file_sss_detalle_importacion_enviado.piso',
                'file_sss_detalle_importacion_enviado.departamento as file_sss_detalle_importacion_enviado.departamento',
                'file_sss_detalle_importacion_enviado.localidad as file_sss_detalle_importacion_enviado.localidad',
                'file_sss_detalle_importacion_enviado.codigo_postal as file_sss_detalle_importacion_enviado.codigo_postal',
                'file_sss_detalle_importacion_enviado.provincia_code as file_sss_detalle_importacion_enviado.provincia_code',
                'file_sss_detalle_importacion_enviado.tipo_domicilio_code as file_sss_detalle_importacion_enviado.tipo_domicilio_code',
                'file_sss_detalle_importacion_enviado.telefono as file_sss_detalle_importacion_enviado.telefono',
                'file_sss_detalle_importacion_enviado.tipo_situacion_code as file_sss_detalle_importacion_enviado.tipo_situacion_code',
                'file_sss_detalle_importacion_enviado.tipo_incapacidad_code as file_sss_detalle_importacion_enviado.tipo_incapacidad_code',
                'file_sss_detalle_importacion_enviado.tipo_beneficiario_code as file_sss_detalle_importacion_enviado.tipo_beneficiario_code',
                'file_sss_detalle_importacion_enviado.fecha_alta_sistema as file_sss_detalle_importacion_enviado.fecha_alta_sistema',
                'file_sss_detalle_importacion_enviado.fecha_cierre as file_sss_detalle_importacion_enviado.fecha_cierre_presentacion',
                'file_sss_detalle_importacion_enviado.tipo as file_sss_detalle_importacion_enviado.tipo',

                'afiliado.id as afiliado_id',
                'afiliado.cuil_titular as afiliado_cuil_titular',
                'afiliado.cuil as afiliado_cuil'
            )
            ->whereNull('file_sss_aceptado_rechazado.deleted_at');

            if ($request->fecha_cierre_presentacion_desde) {
                $fecha = \DateTime::createFromFormat('Y-m', $request->fecha_cierre_presentacion_desde);
                $items = $items
                    ->whereMonth('file_sss_detalle_aceptado_rechazado.fecha_cierre_prestacion', '>=', $fecha->format('m'))
                    ->whereYear('file_sss_detalle_aceptado_rechazado.fecha_cierre_prestacion', '>=', $fecha->format('Y'));
            }
            if ($request->fecha_cierre_presentacion_hasta) {
                $fecha = \DateTime::createFromFormat('Y-m', $request->fecha_cierre_presentacion_hasta);
                $items = $items
                    ->whereMonth('file_sss_detalle_aceptado_rechazado.fecha_cierre_prestacion', '<=', $fecha->format('m'))
                    ->whereYear('file_sss_detalle_aceptado_rechazado.fecha_cierre_prestacion', '<=', $fecha->format('Y'));
            }

            $codigoError = $request->codigo_error;
            if ($codigoError == '-1') {
                foreach ($items->get() as $key => $value) {
                    if (!isset($codigosError[$value['codigo_error']])) {
                        $codigo = str_pad($value['codigo_error'], 3, '0', STR_PAD_LEFT);
                        $error = CodigoError::where('codigo', $codigo)->first();
                        $codigosError[$codigo] = $error ? $error->toArray() : $value['codigo_error'];
                    }
                    if (!isset($validacionesCuil[$value['validacion_cuil']])) {
                        $codigo = str_pad($value['validacion_cuil'], 3, '0', STR_PAD_LEFT);
                        $error = CodigoError::where('codigo', $codigo)->first();
                        $validacionesCuil[$codigo] = $error ? $error->toArray() : $value['validacion_cuil'];
                    }
                }

                unset($codigosError["000"]);
                //unset($validacionesCuil["000"]);
                $validacionesCuil["000"] = [
                    "campo_validacion" => "Sin error",
                    "codigo" => "000",
                    "descripcion" => "Sin error",
                    "accion_a_seguir" => "",
                ];
                //dd($codigosError);
                //dd($validacionesCuil);
            }

            if ($request->codigo_movimiento) {
                $items = $items->where('file_sss_detalle_aceptado_rechazado.codigo_movimiento', '=', $request->codigo_movimiento);
            }

            if ($request->apellido_nombre) {
                $items = $items->where('file_sss_detalle_aceptado_rechazado.apellido_nombre', 'like', '%' . $request->apellido_nombre . '%');
            }
            if ($request->cuil) {
                $items = $items->whereRaw("
                    TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_aceptado_rechazado.cuil))
                    LIKE
                    CONCAT('%', TRIM(LEADING '0' FROM LTRIM(?)), '%')
                ", [$request->cuil]);
            }

            if ($request->validacion_cuil) {
                $items = $items->where('validacion_cuil', '=', $request->validacion_cuil);
            }

            //dd($items);
        }

        //dd($request->all());
        /*
        $validacionesCuil['000'] = [
            "campo_validacion" => "Sin error",
            "codigo" => "000",
            "descripcion" => "",
            "accion_a_seguir" => "",
        ];
        */
        /*
        $validacionCuil = [
            '100-101' => '100-101 | CUIL pertenece a la persona-Validado por Afip',
            '103' => '103 | Cuil Verificado. Difiere numero de documento',
            '200-201' => '200-201 | CUIL pertenece a la persona-Validado por Anses',
            '300' => '300 | CUIL no pertenece a la personas',
            '400' => '400 | CUIL en proceso de validación',
        ];
        */

        if ($request->b_codigo_error == 'rechazados') {
            $codigoError = $request->codigo_error;
            if ($codigoError == '-1') {
                $items = $items->where('file_sss_detalle_aceptado_rechazado.codigo_error', '!=', '0');
            } else {
                $items = $items->where('file_sss_detalle_aceptado_rechazado.codigo_error', '=', $codigoError);
            }

            $items = $items->paginate(50);

            foreach ($items as $key => $value) {
                if ($request->fecha_cierre_presentacion_hasta) {
                    $fecha = \DateTime::createFromFormat('Y-m', $request->fecha_cierre_presentacion_hasta);
                }

                $items[$key]->aceptacion = FileSSSDetalleAceptadoRechazado::leftJoin('afiliado', function ($join) {
                    $join->on('afiliado.cuil', '=', 'file_sss_detalle_aceptado_rechazado.cuil');
                    $join->on('afiliado.tipo_parentesco_code', '=', 'file_sss_detalle_aceptado_rechazado.codigo_parentesco');
                })
                    ->leftJoin('file_sss_aceptado_rechazado', 'file_sss_aceptado_rechazado.id', '=', 'file_sss_detalle_aceptado_rechazado.file_id')
                    ->where('afiliado.id', $items[$key]->afiliado_id)
                    ->where('file_sss_detalle_aceptado_rechazado.codigo_error', '=', '0')
                    ->whereNull('file_sss_aceptado_rechazado.deleted_at');

                if ($request->fecha_cierre_presentacion_hasta) {
                    $items[$key]->aceptacion = $items[$key]->aceptacion->whereMonth('file_sss_detalle_aceptado_rechazado.fecha_cierre_prestacion', '>', $fecha->format('m'))
                        ->whereYear('file_sss_detalle_aceptado_rechazado.fecha_cierre_prestacion', '>', $fecha->format('Y'));
                }
                $items[$key]->aceptacion = $items[$key]->aceptacion->select([
                    'file_sss_detalle_aceptado_rechazado.*',
                ])
                    ->orderBy('file_sss_detalle_aceptado_rechazado.fecha_cierre_prestacion', 'asc')
                    ->first();

                $items[$key]->rechazados = Afiliado::leftJoin('file_sss_detalle_aceptado_rechazado', function ($join) {
                    $join->on('afiliado.cuil', '=', 'file_sss_detalle_aceptado_rechazado.cuil');
                    $join->on('afiliado.tipo_parentesco_code', '=', 'file_sss_detalle_aceptado_rechazado.codigo_parentesco');
                })
                    ->leftJoin('file_sss_aceptado_rechazado', 'file_sss_aceptado_rechazado.id', '=', 'file_sss_detalle_aceptado_rechazado.file_id')
                    ->where('afiliado.id', '=', $items[$key]->afiliado_id)
                    ->where('file_sss_detalle_aceptado_rechazado.codigo_error', '!=', '0')
                    ->whereNull('file_sss_aceptado_rechazado.deleted_at');

                if ($request->fecha_cierre_presentacion_hasta) {
                    $items[$key]->rechazados = $items[$key]->rechazados->whereMonth('file_sss_detalle_aceptado_rechazado.fecha_cierre_prestacion', '<=', $fecha->format('m'))
                        ->whereYear('file_sss_detalle_aceptado_rechazado.fecha_cierre_prestacion', '<=', $fecha->format('Y'));
                }

                $items[$key]->rechazados = $items[$key]->rechazados->selectRaw('COUNT(file_sss_detalle_aceptado_rechazado.id) AS total_rechazados')
                    ->groupBy('afiliado.id')
                    ->get();

                $items[$key]->rechazados = isset($items[$key]->rechazados[0]) ? $items[$key]->rechazados[0]['total_rechazados'] : 0;

                if ($items[$key]->rechazados > 1) {
                    // Sub-item con las fechas
                    $items[$key]->rechazados_detalle = FileSSSDetalleAceptadoRechazado::leftJoin('afiliado', function ($join) {
                        $join->on('afiliado.cuil', '=', 'file_sss_detalle_aceptado_rechazado.cuil');
                        $join->on('afiliado.tipo_parentesco_code', '=', 'file_sss_detalle_aceptado_rechazado.codigo_parentesco');
                    })
                        ->leftJoin('file_sss_aceptado_rechazado', 'file_sss_aceptado_rechazado.id', '=', 'file_sss_detalle_aceptado_rechazado.file_id')
                        ->where('afiliado.id', $items[$key]->afiliado_id)
                        ->where('file_sss_detalle_aceptado_rechazado.codigo_error', '!=', '0')
                        ->whereNull('file_sss_aceptado_rechazado.deleted_at')
                        ->select([
                            'file_sss_detalle_aceptado_rechazado.*',
                        ])
                        ->get();
                }
            }
        } else if ($request->b_codigo_error == 'sin_respuesta') {
            $items = $items->paginate(50);

            //dd($items);
        } else if ($request->b_codigo_error == 'aceptados' || !$request->b_codigo_error) {
            $items = $items->where('file_sss_detalle_aceptado_rechazado.codigo_error', '=', '0');
            $request->merge([
                'codigo_error' => '0'
            ]);
            $items = $items->paginate(50);
        }

        //dd($items);

        $viewData = [
            'items' => $items,
            'codigo_error' => CodigoError::orderBy('codigo', 'asc')->get(),
            'filtros' => $request->all(),
            'codigos_error' => $codigosError,
            'validaciones_cuil' => $validacionesCuil
        ];

        return view('App.FileSSSExportacion.comparacion', ['viewData' => $viewData]);
    }

    public function deleteEnviado(Request $request)
    {
        try {

            // Create a new MessageBag instance flashed to the session.
            $messageBag = session()->get('messageBag') ?? new MessageBag;
            request()->session()->flash('messageBag', $messageBag);

            $file = FileSssImportacionEnviado::find($request->id);

            $items = FileSssDetalleImportacionEnviado::where('id_file', '=', $request->id)->get();

            foreach ($items as $key => $value) {
                $items[$key]->delete();
            }

            $file->delete();

            $messageBag->add('success', 'Archivo eliminado exitosamente');

            return back();
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
