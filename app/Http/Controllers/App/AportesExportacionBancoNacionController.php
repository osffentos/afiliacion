<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\MessageBag;
use Symfony\Component\HttpFoundation\StreamedResponse;

use App\Models\CamatranContactos;
use App\Models\AportesBancoNacionTransferencias;
use App\Models\AportesBancoNacionTransferencias2;

class AportesExportacionBancoNacionController extends Controller
{
    function panel(Request $request) {

        try {
            $tm = [];
            $tm2 = [];
            $tmItems = [];
            $tm2Items = [];

            if ($request->type == 1) {
                $tm = AportesBancoNacionTransferencias::
                    selectRaw('DATE_FORMAT(deleted_at, "%Y-%m-%d %H:%i") as formatted_deleted_at, COUNT(*) as count')
                    ->whereNotNull('deleted_at')
                    ->where('bloque','=',true)
                    ->groupBy('formatted_deleted_at')
                    ->orderBy('formatted_deleted_at', 'desc')
                    ->onlyTrashed()
                    ->get();
            }

            if ($request->type == 2) {
                $tm2 = AportesBancoNacionTransferencias2::selectRaw('DATE_FORMAT(deleted_at, "%Y-%m-%d %H:%i") as formatted_deleted_at, COUNT(*) as count')
                    ->whereNotNull('deleted_at')
                    ->where('bloque','=',true)
                    ->groupBy('formatted_deleted_at')
                    ->orderBy('formatted_deleted_at', 'desc')
                    ->onlyTrashed()
                    ->get();
            }

            if ($request->date && $request->type == 1) {
                $tmItems = AportesBancoNacionTransferencias::
                    whereRaw('DATE_FORMAT(deleted_at, "%Y-%m-%d %H:%i") = ?', [$request->date])
                    ->onlyTrashed()
                    ->get();
            }
            if ($request->date && $request->type == 2) {
                $tm2Items = AportesBancoNacionTransferencias2::
                    whereRaw('DATE_FORMAT(deleted_at, "%Y-%m-%d %H:%i") = ?', [$request->date])
                    ->onlyTrashed()
                    ->get();
            }

            //dd($tm2Items);

            $viewData = [
                'tm' => $tm,
                'tm2' => $tm2,
                'tmItems' => $tmItems,
                'tm2Items' => $tm2Items
            ];

            if ($request->type == 1) {
                return view('App.Aportes.BancoNacion.panel', ['viewData' => $viewData]);
            } else {
                return view('App.Aportes.BancoNacion.panel2', ['viewData' => $viewData]);
            }

            
        } catch (\Throwable $th) {
            throw $th;
        }

        
    }

    function contactosPanel() {

        $viewData = [
            'contactos' => CamatranContactos::orderbY('apellido_nombre')->get()->toArray()
        ];
        return view('App.Aportes.BancoNacion.contactos', ['viewData' => $viewData]);
    }

    function contactosUpdateInsert(Request $request) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $item = null;
        if ($request->id) {
            $item = CamatranContactos::find($request->id);
            $messageBag->add('success', 'Contacto actualizado con exito.');
        } else {
            $item = new CamatranContactos();
            $messageBag->add('success', 'Contacto creado con existo.');
        }

        //dd($request->all());
        $item->cbu = $request->cbu;
        $item->apellido_nombre = $request->apellido_nombre;
        $item->banco = $request->banco;
        $item->mail = $request->mail && $request->mail != 'null' && $request->mail != null  ? $request->mail : '' ;
        $item->save();

        return back();
    }


    public function camatranV5Panel()
    {
        $viewData = [
            'contactos' => CamatranContactos::
                select(
                    'cbu',
                    'apellido_nombre',
                    'mail',
                    'updated_at',
                    'created_at'
                )
                ->orderBy('apellido_nombre')
                ->get(),
            'transferencias' => AportesBancoNacionTransferencias::all()
        ];
        return view('App.Aportes.BancoNacion.camatran_v5', ['viewData' => $viewData]);
    }

    public function transferenciaMasiva2Panel()
    {
        $viewData = [
            'contactos' => CamatranContactos::
                select(
                    'cbu',
                    'apellido_nombre',
                    'mail',
                    'updated_at',
                    'created_at'
                )
                ->orderBy('apellido_nombre')
                ->get(),
                'transferencias' => AportesBancoNacionTransferencias2::all()
        ];
        return view('App.Aportes.BancoNacion.transferencia_masiva_2', ['viewData' => $viewData]);
    }

    public function camatranV5Export(Request $request, $action)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        //dd($request->all());

        $fileName = 'camatranv5_'. date('Y-m-d_H.i.s') . '.txt';
        $path = '/bancoNacion' . '/' . $fileName;

        Storage::disk('local')->put($path, '');

        $importeTotal = 0;

        $textFile = '';

        if ($action == 'guardar') {
            $transferencias = AportesBancoNacionTransferencias::all();
            $transferencias->each->delete();
        }        

        foreach ($request->CBU_DEBITO as $key => $item) {

            $CBU_DEBITO = $this->completeTruncateString($request->CBU_DEBITO[$key],22);
            $CBU_CREDITO = $this->completeTruncateString($request->CBU_CREDITO[$key],22);
            $ALIAS_CBU_DEBITO = $this->completeTruncateString($request->ALIAS_CBU_DEBITO[$key],22);
            $ALIAS_CBU_CREDITO = $this->completeTruncateString($request->ALIAS_CBU_CREDITO[$key],22);
            
            $aux = number_format($request->IMPORTE[$key],2,'.','') . "";
            $aux = str_replace(".","",$aux);
            $IMPORTE = $this->completeTruncateStringLeft($aux,12,'0');
            $CONCEPTO = $this->completeTruncateString($request->CONCEPTO[$key],50);
            $MOTIVO = $this->completeTruncateString($request->MOTIVO[$key],3);
            $REFERENCIA = $this->completeTruncateString($request->REFERENCIA[$key],12);
            $EMAIL = $this->completeTruncateString($request->EMAIL[$key],50);
            $TITULARES = $this->completeTruncateString($request->TITULARES[$key],1);

            if ($action == 'guardar') {
                $newTransferencia = new AportesBancoNacionTransferencias();
                $newTransferencia->CBU_DEBITO = $CBU_DEBITO;
                $newTransferencia->CBU_CREDITO = $CBU_CREDITO;
                $newTransferencia->ALIAS_CBU_DEBITO = $ALIAS_CBU_DEBITO;
                $newTransferencia->ALIAS_CBU_CREDITO = $ALIAS_CBU_CREDITO;
                $newTransferencia->IMPORTE = $IMPORTE;
                $newTransferencia->CONCEPTO = $CONCEPTO;
                $newTransferencia->MOTIVO = $MOTIVO;
                $newTransferencia->REFERENCIA = $REFERENCIA;
                $newTransferencia->EMAIL = $EMAIL;
                $newTransferencia->TITULARES = $TITULARES;
                $newTransferencia->save();
            }

            $importeTotal += $request->IMPORTE[$key];

            $stringFile = $CBU_DEBITO . $CBU_CREDITO . $ALIAS_CBU_DEBITO . $ALIAS_CBU_CREDITO . $IMPORTE . $CONCEPTO . $MOTIVO . $REFERENCIA . $EMAIL . $TITULARES;
            //$stringFile = mb_strtoupper($stringFile);
            $stringFile = $stringFile . "\r\n";

            $textFile .= $stringFile;

            //$stringFile = mb_convert_encoding($stringFile, "Windows-1252");
            //Storage::disk('local')->put($path, $stringFile);
        }

        if ($action == 'exportar') {
            $CANT_REGISTROS = $this->completeTruncateStringLeft(count($request->CBU_DEBITO)+1,5,'0');
            $aux = number_format($importeTotal,2,'.','') . "";
            $aux = str_replace(".","",$aux);
            $TOTAL_IMPORTES = $this->completeTruncateStringLeft($aux,17,'0');
            $RELLENO = $this->completeTruncateString('',194);

            $stringFile = $CANT_REGISTROS . $TOTAL_IMPORTES . $RELLENO . "\r\n";

            Storage::disk('local')->put($path, $textFile);

            Storage::disk('local')->append($path, $stringFile, null);
            //Storage::disk('local')->append($path, $this->completeTruncateString(chr(13),1), null);

            return Response::download(storage_path('app' . $path));
        } else {
            $messageBag->add('success', 'Transferencias guardadas con exito.');
            return back();
        }
    }

    public function transferenciaMasiva2Export(Request $request, $action)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        //dd($request->all());

        $fileName = 'transferenciamasiva_2_'. date('Y-m-d_H.i.s') . '.csv';
        $path = '/bancoNacion' . '/' . $fileName;

        Storage::disk('local')->put($path, '');

        if ($action == 'guardar') {
            $transferencias = AportesBancoNacionTransferencias2::all();
            $transferencias->each->delete();
        }        

        $arrayToExport = [
            ['CBU_CREDITO',
            'IMPORTE',
            'CONCEPTO',
            'REFERENCIA',
            'EMAIL']
        ];

        foreach ($request->CBU_CREDITO as $key => $item) {

            $CBU_CREDITO = $this->completeTruncateString($request->CBU_CREDITO[$key],22);
            
            $aux = number_format($request->IMPORTE[$key],2,',','') . "";
            //$aux = str_replace(".","",$aux);
            $IMPORTE = $this->completeTruncateStringLeft($aux,12,'0');
            $CONCEPTO = $this->completeTruncateString($request->CONCEPTO[$key],3);
            
            $REFERENCIA = $this->completeTruncateString($request->REFERENCIA[$key],12);
            $EMAIL = $this->completeTruncateString($request->EMAIL[$key],50);            

            if ($action == 'guardar') {
                $newTransferencia = new AportesBancoNacionTransferencias2();
                $newTransferencia->CBU_CREDITO = $CBU_CREDITO;
                $newTransferencia->IMPORTE = $IMPORTE;
                $newTransferencia->CONCEPTO = $CONCEPTO;
                $newTransferencia->REFERENCIA = $REFERENCIA;
                $newTransferencia->EMAIL = $EMAIL;
                $newTransferencia->save();
            }
            array_push($arrayToExport, [$CBU_CREDITO, $IMPORTE, $CONCEPTO, $REFERENCIA, $EMAIL]);

        }

        //dd($arrayToExport);

        if ($action == 'exportar') {

            $response = new StreamedResponse(function () use ($arrayToExport) {
                $handle = fopen('php://output', 'w');
                foreach ($arrayToExport as $row) {
                    fputcsv($handle, $row, ';');
                }
                fclose($handle);
            });
    
            $response->headers->set('Content-Type', 'text/csv');
            $response->headers->set('Content-Disposition', 'attachment; filename="'.$fileName.'"');
    
            return $response;
        } else {
            $messageBag->add('success', 'Transferencias guardadas con exito.');
            return back();
        }
    }

    public function camatranV5Delete() {
        $items = AportesBancoNacionTransferencias::all();
        AportesBancoNacionTransferencias::query()->update(['bloque' => true]);
        $items->each->delete();

        return back();
    }

    public function transferenciaMasiva2Delete() {
        $items = AportesBancoNacionTransferencias2::all();
        AportesBancoNacionTransferencias2::query()->update(['bloque' => true]);
        $items->each->delete();

        return back();
    }

    public function camacredPanel()
    {
        return view('App.Aportes.BancoNacion.camacred');
    }

    public function camacredExport(Request $request)
    {
        //dd($request->all());

        $fileName = 'camacred_' . date('Y-m-d') . '.txt';
        $path = '/bancoNacion' . '/' . $fileName;

        Storage::disk('local')->put($path, '');

        $importeTotal = 0;

        foreach ($request->CBU_CREDITO as $key => $item) {

            $CBU_CREDITO = $this->completeTruncateString($request->CBU_CREDITO[$key], 22);
            $ALIAS_CBU_CREDITO = $this->completeTruncateString($request->ALIAS_CBU_CREDITO[$key], 22);
            $ID_TIPO_CLAVE = $this->completeTruncateString($request->ID_TIPO_CLAVE[$key], 1);
            $CUIT_CUIL_CDI = $this->completeTruncateString($request->CUIT_CUIL_CDI[$key], 11);
            $TIPO_CUENTA = $this->completeTruncateString($request->TIPO_CUENTA[$key], 2);
            $REFERENCIA = $this->completeTruncateString($request->REFERENCIA[$key], 30);
            $EMAIL = $this->completeTruncateString($request->EMAIL[$key], 50);
            $TITULARES = $this->completeTruncateString($request->TITULARES[$key], 1);

            $stringFile = $CBU_CREDITO . $ALIAS_CBU_CREDITO . $ID_TIPO_CLAVE . $CUIT_CUIL_CDI . $TIPO_CUENTA . $REFERENCIA . $EMAIL . $TITULARES;
            $stringFile = mb_strtoupper($stringFile);
            $stringFile = mb_convert_encoding($stringFile, "Windows-1252");
            Storage::disk('local')->append($path, ($key ? chr(13) : '').$stringFile, null);
        }
        $CANT_REGISTROS = $this->completeTruncateString(count($request->CBU_CREDITO),5);
        $RELLENO = $this->completeTruncateString('',134);

        $stringFile = $CANT_REGISTROS . $RELLENO;

        Storage::disk('local')->append($path, chr(13).$stringFile.chr(13), null);

        return Response::download(storage_path('app' . $path), $fileName);
    }

    function completeTruncateString($str, $maxLength, $char = ' ') {
        $length = strlen($str);
        if ($length < $maxLength) {
            $str .= str_repeat($char, $maxLength - $length);
        } else {
            $str = substr($str, 0, $maxLength);
        }
        return $str;
    }

    function completeTruncateStringLeft($str, $maxLength, $char = ' ') {
        $length = strlen($str);
        if ($length < $maxLength) {
            $str = str_repeat($char, $maxLength - $length) . $str;
        } else {
            $str = substr($str, -$maxLength); // Obtener los últimos $maxLength caracteres
        }
        return $str;
    }

    public function deleteContact($id) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $item = CamatranContactos::find($id);
        $item->delete();

        $messageBag->add('success', 'Contacto eliminado con exito.');

        return back();

    }
}
