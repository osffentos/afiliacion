<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;

use App\Models\Afiliado;
use App\Models\ScisDesregulado;
use App\Models\ScisDesreguladoItem;
use App\Models\ScisEncuadre;
use App\Models\ScisEncuadreItem;
use App\Models\ScisSemanal;
use App\Models\ScisSemanalItem;
use Illuminate\Support\Facades\Log;

class ScisController extends Controller
{
    public function panel()
    {
        $archivos = ScisSemanal::orderBy('desde', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view('App.Scis.panel', compact('archivos'));
    }

    public function panelGeneral()
    {
        $archivos = ScisEncuadre::select('id', 'path', DB::raw("'encuadre' as tipo"), 'created_at')
            ->get()
            ->concat(
                ScisDesregulado::select('id', 'path', DB::raw("'desregulados' as tipo"), 'created_at')
                    ->get()
            )
            ->sortByDesc('desde')
            ->sortByDesc('id')
            ->values();

        return view('App.Scis.panelGeneral', compact('archivos'));
    }

    public function importarScisDesregulados(Request $request)
    {
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        $request->session()->flash('messageBag', $messageBag);

        $request->validate([
            'archivo' => 'required|file|mimes:xlsx,xls',
        ]);

        DB::beginTransaction();

        try {
            $path = $request->file('archivo')->store('scis_desregulados');

            $importacion = ScisDesregulado::create([
                'path' => $path,
            ]);

            $spreadsheet = IOFactory::load($request->file('archivo')->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();

            $actualizados = 0;
            $noEncontrados = 0;
            $items = 0;

            foreach ($sheet->getRowIterator(2) as $row) {
                $fila = $row->getRowIndex();

                // A - Código de afiliado (número SCIS)
                $codigoScis = trim((string) $sheet->getCell('A' . $fila)->getFormattedValue());

                // AZ - CUIT
                $cuit = preg_replace('/[^0-9]/', '', trim((string) $sheet->getCell('AZ' . $fila)->getFormattedValue()));

                if ($cuit === '' || $codigoScis === '') {
                    continue;
                }

                // Obtener los 8 dígitos centrales del CUIT.
                $numeroDocumento = substr($cuit, 2, 8);

                // Guardar todos los datos originales de la fila.
                $datos = [];
                foreach (range('A', 'Z') as $columna) {
                    $datos[$columna] = $sheet->getCell($columna . $fila)->getFormattedValue();
                }
                foreach (range('A', 'Z') as $columna) {
                    $datos['A' . $columna] = $sheet->getCell('A' . $columna . $fila)->getFormattedValue();
                }

                $afiliado = Afiliado::whereRaw(
                    'SUBSTRING(cuil, 3, 8) = ?',
                    [$numeroDocumento]
                )->first();

                ScisDesreguladoItem::create([
                    'scis_desregulado_id' => $importacion->id,
                    'codigo_scis' => $codigoScis,
                    'cuit' => $cuit,
                    'numero_documento' => $numeroDocumento,
                    'afiliado_id' => $afiliado ? $afiliado->id : '',
                    'encontrado' => $afiliado ? 1 : 0,
                    'datos' => $datos,
                ]);

                $items++;

                if ($afiliado) {
                    $afiliado->codigo_scis = $codigoScis;
                    $afiliado->save();
                    $actualizados++;
                } else {
                    $noEncontrados++;
                }
            }

            DB::commit();

            $messageBag->add(
                'success',
                "Archivo de desregulados importado con éxito. Filas: {$items}. Actualizados: {$actualizados}. No encontrados: {$noEncontrados}."
            );

            return back();
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function importarScisEncuadre(Request $request)
    {
        try {

            $messageBag = session()->get('messageBag') ?? new MessageBag;
            $request->session()->flash('messageBag', $messageBag);

            ini_set('max_execution_time', 0);
            set_time_limit(0);

            $path = $request->file('archivo')->store('scis_encuadre');
            $importacion = ScisEncuadre::create(['path' => $path]);

            $spreadsheet = IOFactory::load($request->file('archivo')->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();

            $filas = [];
            $documentos = [];

            $columnas = ['codigo', 'apellidos', 'nombres', 'tipo', 'plan', 'os', 'sexo', 'edad', 'cp', 'cuil', 'tdoc', 'ndoc', 'capitas', 'afi'];

            foreach ($sheet->getRowIterator(2) as $row) {
                $fila = $row->getRowIndex();

                $datosFila = [];

                foreach (range('A', 'N') as $indice => $columna) {
                    $datosFila[$columnas[$indice]] = trim((string) $sheet->getCell($columna . $fila)->getFormattedValue());
                }

                $codigoScis = $datosFila['codigo'];
                $numeroDocumento = preg_replace('/[^0-9]/', '', $datosFila['ndoc']);

                if ($numeroDocumento === '' || $codigoScis === '') {
                    continue;
                }

                $filas[] = [
                    'codigo_scis' => $codigoScis,
                    'numero_documento' => $numeroDocumento,
                    'datos' => json_encode($datosFila, JSON_UNESCAPED_UNICODE),
                ];

                $documentos[] = $numeroDocumento;
            }

            $documentos = array_unique($documentos);

            // Buscar todos los afiliados de una sola vez
            $afiliados = Afiliado::where(function ($query) use ($documentos) {
                foreach (array_chunk($documentos, 1000) as $chunk) {
                    $query->orWhere(function ($q) use ($chunk) {
                        $q->whereIn(DB::raw('SUBSTRING(cuil, 3, 8)'), $chunk);
                    });
                }
            })->get(['id', 'cuil']);

            // Indexar por documento
            $afiliadosPorDocumento = [];

            foreach ($afiliados as $afiliado) {
                $documento = substr($afiliado->cuil, 2, 8);
                $afiliadosPorDocumento[$documento] = $afiliado;
            }

            $items = [];
            $actualizados = 0;
            $noEncontrados = 0;

            foreach ($filas as $fila) {
                $afiliado = $afiliadosPorDocumento[$fila['numero_documento']] ?? null;

                $items[] = [
                    'scis_encuadre_id' => $importacion->id,
                    'codigo_scis' => $fila['codigo_scis'],
                    'numero_documento' => $fila['numero_documento'],
                    'afiliado_id' => $afiliado ? $afiliado->id : null,
                    'encontrado' => $afiliado ? 1 : 0,
                    'datos' => $fila['datos'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                if ($afiliado) {
                    $actualizados++;
                } else {
                    $noEncontrados++;
                }
            }

            // Insertar los items de a 1000
            foreach (array_chunk($items, 1000) as $chunk) {
                ScisEncuadreItem::insert($chunk);
            }

            // Actualizar afiliados de a lote
            foreach ($filas as $fila) {
                if (isset($afiliadosPorDocumento[$fila['numero_documento']])) {
                    Afiliado::where('id', $afiliadosPorDocumento[$fila['numero_documento']]->id)
                        ->update([
                            'codigo_scis' => $fila['codigo_scis'],
                            'updated_at' => now(),
                        ]);
                }
            }

            $messageBag->add(
                'success',
                "Archivo de encuadre importado con éxito. Filas: " . count($filas) . ". Actualizados: {$actualizados}. No encontrados: {$noEncontrados}."
            );

            return back();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function importarNumeroScis(Request $request)
    {
        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $request->validate([
            'archivo' => 'required|file|mimes:xlsx,xls',
            'fecha_desde' => 'required|date',
            'fecha_hasta' => 'required|date|after_or_equal:fecha_desde',
        ]);

        DB::beginTransaction();

        try {

            /*
         * Guardar archivo
         */
            $path = $request->file('archivo')->store('scis');


            /*
         * Guardar registro de la importación
         */
            $scisSemanal = ScisSemanal::create([
                'path' => $path,
                'desde' => $request->fecha_desde,
                'hasta' => $request->fecha_hasta,
            ]);


            /*
         * Leer Excel
         */
            $spreadsheet = IOFactory::load(
                $request->file('archivo')->getRealPath()
            );

            $sheet = $spreadsheet->getActiveSheet();

            $actualizados = 0;
            $noEncontrados = 0;
            $items = 0;


            /*
         * Recorrer filas
         *
         * La fila 1 contiene los encabezados.
         */
            foreach ($sheet->getRowIterator(2) as $row) {

                $fila = $row->getRowIndex();


                /*
             * Leer columnas
             */

                // A - afiliado_id
                $afiliadoId = trim(
                    (string) $sheet->getCell('A' . $fila)->getValue()
                );

                // B - cuil
                $cuil = trim(
                    (string) $sheet->getCell('B' . $fila)->getValue()
                );

                // C - parentesco_codigo
                $parentescoCodigo = trim(
                    (string) $sheet->getCell('C' . $fila)->getValue()
                );

                // D - tipo_parentesco_descripcion
                $tipoParentescoDescripcion = trim(
                    (string) $sheet->getCell('D' . $fila)->getValue()
                );

                // E - numero_documento
                $numeroDocumento = trim(
                    (string) $sheet->getCell('E' . $fila)->getValue()
                );

                // F - numero de socio
                $numeroSocio = trim(
                    (string) $sheet->getCell('F' . $fila)->getValue()
                );

                // G - apellido_nombre_afiliado
                $apellidoNombreAfiliado = trim(
                    (string) $sheet->getCell('G' . $fila)->getValue()
                );

                // H - fecha_nacimiento
                $fechaNacimiento = $sheet->getCell(
                    'H' . $fila
                )->getValue();

                // I - incapacidad
                $incapacidad = trim(
                    (string) $sheet->getCell('I' . $fila)->getValue()
                );

                // J - localidad
                $localidad = trim(
                    (string) $sheet->getCell('J' . $fila)->getValue()
                );

                // K - provincia
                $provincia = trim(
                    (string) $sheet->getCell('K' . $fila)->getValue()
                );

                // L - filial
                $filial = trim(
                    (string) $sheet->getCell('L' . $fila)->getValue()
                );

                // M - grupo
                $grupo = trim(
                    (string) $sheet->getCell('M' . $fila)->getValue()
                );

                // N - fecha_alta
                $fechaAlta = $sheet->getCell(
                    'N' . $fila
                )->getValue();


                /*
             * Saltear filas sin CUIL
             */
                if ($cuil === '') {
                    continue;
                }


                /*
             * Normalizar DNI
             *
             * El DNI del SCIS se utiliza para machear
             * contra los 8 dígitos centrales del CUIL.
             *
             * Ejemplo:
             *
             * CUIL: 20222055785
             * DNI:  22205578
             */
                $numeroDocumento = preg_replace(
                    '/[^0-9]/',
                    '',
                    $numeroDocumento
                );


                /*
             * Convertir fechas del Excel
             */
                $fechaNacimientoMysql = null;

                if ($fechaNacimiento !== null && $fechaNacimiento !== '') {

                    if (is_numeric($fechaNacimiento)) {

                        $fechaNacimientoMysql =
                            \PhpOffice\PhpSpreadsheet\Shared\Date
                            ::excelToDateTimeObject($fechaNacimiento)
                            ->format('Y-m-d');
                    } else {

                        $fechaNacimientoMysql =
                            \Carbon\Carbon::createFromFormat(
                                'd/m/Y',
                                trim($fechaNacimiento)
                            )->format('Y-m-d');
                    }
                }


                /*
             * Fecha de alta
             */
                $fechaAltaMysql = null;

                if ($fechaAlta !== null && $fechaAlta !== '') {

                    if (is_numeric($fechaAlta)) {

                        $fechaAltaMysql =
                            \PhpOffice\PhpSpreadsheet\Shared\Date
                            ::excelToDateTimeObject($fechaAlta)
                            ->format('Y-m-d');
                    } else {

                        $fechaAltaMysql =
                            \Carbon\Carbon::createFromFormat(
                                'd/m/Y',
                                trim($fechaAlta)
                            )->format('Y-m-d');
                    }
                }


                /*
             * Guardar item del archivo
             */
                ScisSemanalItem::create([

                    'scis_semanal_id' => $scisSemanal->id,

                    'afiliado_id' => $afiliadoId !== ''
                        ? $afiliadoId
                        : null,

                    'cuil' => $cuil,

                    'parentesco_codigo' => $parentescoCodigo !== ''
                        ? $parentescoCodigo
                        : null,

                    'tipo_parentesco_descripcion' => $tipoParentescoDescripcion !== ''
                        ? $tipoParentescoDescripcion
                        : null,

                    'numero_documento' => $numeroDocumento !== ''
                        ? $numeroDocumento
                        : null,

                    'numero_socio' => $numeroSocio !== ''
                        ? $numeroSocio
                        : null,

                    'apellido_nombre_afiliado' => $apellidoNombreAfiliado !== ''
                        ? $apellidoNombreAfiliado
                        : null,

                    'fecha_nacimiento' => $fechaNacimientoMysql,

                    'incapacidad' => $incapacidad !== ''
                        ? $incapacidad
                        : null,

                    'localidad' => $localidad !== ''
                        ? $localidad
                        : null,

                    'provincia' => $provincia !== ''
                        ? $provincia
                        : null,

                    'filial' => $filial !== ''
                        ? $filial
                        : null,

                    'grupo' => $grupo !== ''
                        ? $grupo
                        : null,

                    'fecha_alta' => $fechaAltaMysql,
                ]);

                $items++;


                /*
             * Buscar afiliado por DNI
             *
             * CUIL:
             * 20 + DNI (8 dígitos) + dígito verificador
             *
             * SQL SUBSTRING comienza en posición 1:
             *
             * SUBSTRING(cuil, 3, 8)
             */
                $afiliado = Afiliado::whereRaw(
                    'SUBSTRING(cuil, 3, 8) = ?',
                    [$numeroDocumento]
                )->first();


                if ($afiliado) {

                    /*
                 * Actualizar código SCIS
                 */
                    $afiliado->codigo_scis = $numeroSocio;
                    $afiliado->save();

                    $actualizados++;
                } else {

                    $noEncontrados++;
                }
            }


            /*
         * Confirmar transacción
         */
            DB::commit();


            /*
         * Mensaje
         */
            $messageBag->add(
                'success',
                'Archivo importado con éxito.'
            );

            return back();
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function divergenciasScis()
    {
        $items = ScisSemanalItem::orderBy('id', 'desc')
            ->get()
            ->unique('numero_documento');

        $divergencias = collect();

        foreach ($items as $item) {

            /*
         * El DNI del SCIS se machea contra el DNI
         * contenido dentro del CUIL del afiliado.
         *
         * CUIL: 20 + DNI (8 dígitos) + 5
         */
            $dniScis = trim(
                (string) $item->numero_documento
            );

            if ($dniScis === '') {
                continue;
            }

            /*
         * Buscar afiliado cuyo DNI esté dentro del CUIL
         */
            $afiliado = Afiliado::select(
                'afiliado.*',
                DB::raw("IF(alta < baja, baja, NULL) as fecha_baja")
            )->whereRaw(
                'SUBSTRING(cuil, 3, 8) = ?',
                [$dniScis]
            )->orderByRaw('alta IS NULL, alta DESC')->first();

            if (!$afiliado) {
                continue;
            }

            /*
         * Parentesco
         */
            $parentescoAfiliado = trim(
                (string) $afiliado->tipo_parentesco_code
            );

            $parentescoScis = trim(
                (string) $item->parentesco_codigo
            );

            /*
         * Incapacidad
         */
            $incapacidadAfiliado = trim(
                (string) $afiliado->tipo_incapacidad_code
            );

            $incapacidadScis = trim(
                (string) $item->incapacidad
            );

            /*
         * Apellido y nombre
         */
            $nombreAfiliado = trim(
                (string) $afiliado->apellido_nombre
            );

            $nombreScis = trim(
                (string) $item->apellido_nombre_afiliado
            );

            /*
         * Solo mostrar si hay alguna divergencia
         */
            if (
                $parentescoAfiliado !== $parentescoScis ||
                $incapacidadAfiliado !== $incapacidadScis ||
                $nombreAfiliado !== $nombreScis
            ) {

                $divergencias->push([
                    'afiliado' => $afiliado,
                    'scis' => $item,
                ]);
            }
        }

        return view(
            'App.Scis.divergencias',
            compact('divergencias')
        );
    }

    public function divergenciasScisGeneral()
    {
        $encuadre = ScisEncuadreItem::whereNull('afiliado_id')->get();
        $desregulados = ScisDesreguladoItem::whereNull('afiliado_id')->get();

        $items = $encuadre->concat($desregulados);

        $divergencias = collect();

        foreach ($items as $item) {
            $datos = is_string($item->datos)
                ? json_decode($item->datos, true)
                : $item->datos;

            $divergencias->push([
                'origen' => $item instanceof ScisEncuadreItem ? 'Encuadre' : 'Desregulado',
                'datos' => $datos ?? [],
            ]);
        }

        return view('App.Scis.divergenciasGeneral', compact('divergencias'));
    }

    public function afiliados(Request $request)
    {
        $scisSemanal = ScisSemanal::findOrFail($request->scis_semanal_id);

        $afiliados = ScisSemanalItem::select(
            'scis_semanal_items.*',
            DB::raw('IF(afiliado.cuil IS NOT NULL, true, false) as existe_afiliado'),
            DB::raw('(SELECT COUNT(*) FROM afiliado a WHERE SUBSTRING(a.cuil, 3, 8) = scis_semanal_items.numero_documento) > 1 as repetido'),
            DB::raw('MAX(IF(afiliado.baja IS NOT NULL AND afiliado.alta <= afiliado.baja, 1, 0)) as tiene_baja')
        )
            ->leftJoin('afiliado', DB::raw('SUBSTRING(afiliado.cuil, 3, 8)'), '=', 'scis_semanal_items.numero_documento')
            ->where('scis_semanal_items.scis_semanal_id', $request->scis_semanal_id)
            ->groupBy('scis_semanal_items.numero_documento')
            ->orderBy('apellido_nombre_afiliado')
            ->get();

        return view('App.Scis.Afiliados', compact('afiliados', 'scisSemanal'));
    }

    public function descargarArchivoScis(Request $request)
    {
        $scisSemanal = ScisSemanal::findOrFail($request->id);

        if (!Storage::exists($scisSemanal->path)) {
            abort(404, 'El archivo no existe.');
        }

        $extension = pathinfo($scisSemanal->path, PATHINFO_EXTENSION);
        $nombre = 'importacion_scis_' . \Carbon\Carbon::parse($scisSemanal->desde)->format('Y-m-d') . '_' . \Carbon\Carbon::parse($scisSemanal->hasta)->format('Y-m-d') . '.' . $extension;

        return Storage::download($scisSemanal->path, $nombre);
    }
}
