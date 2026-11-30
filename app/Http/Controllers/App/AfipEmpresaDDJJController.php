<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\EmpresaDdjjArchivo;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Models\EmpresaRegistro;
use Carbon\Carbon;

class AfipEmpresaDDJJController extends Controller
{

    /**
     * Mostrar panel con búsqueda.
     */
    public function panel(Request $request)
    {
        $query = EmpresaRegistro::query();

        // Columnas con búsqueda por texto
        $columns = ['razon_social', 'fantasia', 'cuit', 'localidad', 'cp', 'id_grupo'];
        foreach ($columns as $col) {
            if ($request->filled($col)) {
                $query->where($col, 'like', '%' . $request->input($col) . '%');
            }
        }

        // Filtro booleano organismo_publico
        if ($request->filled('organismo_publico')) {
            $query->where('organismo_publico', $request->input('organismo_publico'));
        }

        $registros = $query->orderBy('id', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('App.Afip.empresa_registro.panel', [
            'registros' => $registros,
            'filters'   => $request->only(array_merge($columns, ['organismo_publico'])),
        ]);
    }


    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $registro = EmpresaRegistro::findOrFail($id);
        $registro->delete();

        return back()->with('success', 'Registro eliminado correctamente.');
    }

    /**
     * Formulario de create.
     */
    public function create()
    {
        return view('App.Afip.empresa_registro.updateStore');
    }

    /**
     * Formulario de edición.
     */
    public function edit($id)
    {
        $registro = EmpresaRegistro::findOrFail($id);
        return view('App.Afip.empresa_registro.updateStore', compact('registro'));
    }

    /**
     * Guardar cambios.
     */
    public function updateStore(Request $request)
    {
        // Validación básica (opcional)
        $request->validate([
            'razon_social' => 'required|string|max:255',
            'fantasia'     => 'nullable|string|max:255',
            'cuit'         => 'nullable|string|max:20',
            'organismo_publico' => 'required|in:0,1', // nuevo campo
            // agrega más reglas según tus necesidades
        ]);

        if ($request->id) {
            // Editar
            $registro = EmpresaRegistro::findOrFail($request->id);
            $mensaje = 'Registro actualizado correctamente.';
        } else {
            // Crear
            $registro = new EmpresaRegistro();
            $registro->origen_importacoin = 'creado';
            $mensaje = 'Registro creado correctamente.';
        }

        // Asignación explícita
        $registro->razon_social   = $request->razon_social;
        $registro->fantasia       = $request->fantasia;
        $registro->cuit           = $request->cuit;
        $registro->calle_fan      = $request->calle_fan;
        $registro->numero_fan     = $request->numero_fan;
        $registro->piso_fan       = $request->piso_fan;
        $registro->depto_fan      = $request->depto_fan;
        $registro->localidad_fan  = $request->localidad_fan;
        $registro->cp_fan         = $request->cp_fan;
        $registro->telefono       = $request->telefono;
        $registro->calle          = $request->calle;
        $registro->numero         = $request->numero;
        $registro->piso           = $request->piso;
        $registro->depto          = $request->depto;
        $registro->localidad      = $request->localidad;
        $registro->cp             = $request->cp;
        $registro->email          = $request->email;
        $registro->organismo_publico = $request->organismo_publico; // nuevo campo


        $registro->save();

        return redirect()->route('afip.empresa-ddjj.panel')->with('success', $mensaje);
    }

    /**
     * Muestra la vista con los archivos importados.
     */
    public function archivos(Request $request)
    {
        $items = EmpresaDdjjArchivo::orderByDesc('created_at')->paginate(10);

        return view('App.Afip.empresa_registro.archivos', [
            'viewData' => [
                'tipo'  => $request->get('tipo', ''), // si necesitas el tipo
                'items' => $items,
            ],
        ]);
    }

    /**
     * Importa los archivos TXT con el diseño de registro.
     */
    public function importar(Request $request)
    {
        $request->validate([
            'archivos.*' => 'required|file|mimes:txt,text|max:5120' // 5 MB por archivo
        ]);

        try {
            foreach ($request->file('archivos') as $file) {
                $lines = file($file->getRealPath(), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

                if (count($lines) < 2) {
                    continue;
                }

                // -------- Cabecera --------
                $header = $lines[0];
                $fechaProcesoRaw = substr($header, 23, 10); // posiciones 24-33
                if (preg_match('/^\d{8}$/', trim($fechaProcesoRaw))) {
                    $fechaProceso = Carbon::createFromFormat('Ymd', trim($fechaProcesoRaw))->format('Y-m-d');
                } else {
                    $fechaProceso = Carbon::parse(trim($fechaProcesoRaw))->format('Y-m-d');
                }

                // Guardar archivo en storage/app/ddjj
                $storedPath = $file->store('empresaDdjj');

                $archivo = new EmpresaDdjjArchivo();
                $archivo->nombre = $file->getClientOriginalName();
                $archivo->fecha_proceso = $fechaProceso;
                $archivo->path = $storedPath; // agrega esta columna si deseas abrir el archivo
                $archivo->save();

                // -------- Detalles --------
                for ($i = 1; $i < count($lines) - 1; $i++) {
                    $line = $lines[$i];

                    $detalle = new EmpresaRegistro();
                    $detalle->empresa_ddjj_archivo_id = $archivo->id;
                    $detalle->cuit               = trim(substr($line, 0, 11));
                    $detalle->razon_social       = trim(substr($line, 11, 50)); // mapeamos apellido_nombre
                    $detalle->calle_fan          = trim(substr($line, 61, 20)); // o calle según prefieras
                    $detalle->numero_fan         = trim(substr($line, 81, 7));
                    $detalle->piso_fan           = trim(substr($line, 88, 5));
                    $detalle->localidad_fan      = trim(substr($line, 93, 20));
                    $detalle->id_provincia       = trim(substr($line, 113, 3));  // mapeado de codigo_provincia
                    $detalle->cp_fan             = trim(substr($line, 116, 8));
                    $detalle->codigo_os          = trim(substr($line, 124, 6));
                    $detalle->fecha_proceso      = $archivo->fecha_proceso;    // opcional, si quieres copiar la fecha del archivo
                    $detalle->origen_importacion = 'importacion';                // opcional para identificar la fuente
                    $detalle->save();
                }
            }

            return back()->with('success', 'Archivo(s) importado(s) correctamente.');
        } catch (\Throwable $e) {
            throw $e;
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Abre o descarga el archivo original.
     */
    public function openFile(Request $request)
    {
        $path = $request->get('path');
        if (!$path || !Storage::exists($path)) {
            abort(404);
        }
        return Storage::download($path);
    }

    /**
     * Elimina un archivo y sus detalles.
     */
    public function deleteFile($id)
    {
        $archivo = EmpresaDdjjArchivo::findOrFail($id);

        // borrar archivo físico si existe
        if (!empty($archivo->path) && Storage::exists($archivo->path)) {
            Storage::delete($archivo->path);
        }

        $archivo->delete();
        return back()->with('success', 'Archivo eliminado correctamente.');
    }



    public function exportXlsx()
    {
        ini_set('memory_limit', '512M');
        set_time_limit(300);


        // Columnas a exportar
        $columns = [
            'razon_social',
            'fantasia',
            'calle_fan',
            'numero_fan',
            'puerta_fan',
            'piso_fan',
            'depto_fan',
            'localidad_fan',
            'cp_fan',
            'calle',
            'numero',
            'puerta',
            'piso',
            'depto',
            'telefono',
            'localidad',
            'cp',
            'email',
            'fecha_alta',
            'fecha_baja',
            'cantidad',
            'cuit',
            'observacion',
            'id_provincia',
            'id_filial',
            'fechan_insp',
            'id_grupo',
            'empresa_ddjj_archivo_id',
            'codigo_os',
            'origen_importacion',
            'fecha_proceso',
            'organismo_publico'
        ];

        // Obtener los registros
        $registros = EmpresaRegistro::select($columns)->orderBy('id')->get();

        // Crear la planilla
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Encabezados
        $colIndex = 1;
        foreach ($columns as $colName) {
            $sheet->setCellValueByColumnAndRow($colIndex, 1, $colName);
            $colIndex++;
        }

        // Datos
        $rowIndex = 2;
        foreach ($registros as $registro) {
            $colIndex = 1;
            foreach ($columns as $colName) {
                $sheet->setCellValueByColumnAndRow($colIndex, $rowIndex, $registro->$colName);
                $colIndex++;
            }
            $rowIndex++;
        }

        // Generar respuesta para descargar
        $writer = new Xlsx($spreadsheet);
        $fileName = 'empresa_registros_' . date('Ymd_His') . '.xlsx';

        return new StreamedResponse(function () use ($writer) {
            $writer->save('php://output');
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
