<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Support\MessageBag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

use App\Models\Factura;
use App\Models\Mail as Mails;

use App\Mail\MailLayout;
use App\Helpers\HelperNovedad;

class MailController extends Controller
{

    public function send(Request $request) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $user = Auth::user();

        $destinatarios = [];
        for ($index=0; $index <= $request->send_mail_contacto_last_id; $index++) { 
            if ($request->input('contacto_'.$index)) {
                array_push($destinatarios,$request->input('contacto_'.$index));
            }
        }

        $mailData = [
            'token' => $request->token,
            'mensaje' => $request->mensaje,
        ];

        
        $newMail = new Mails();

        $newMail->table = "factura";
        $newMail->table_id = $request->table_id;
        $newMail->mensaje = $request->mensaje;
        $newMail->destinatarios = implode(',',$destinatarios);
        $newMail->created_by_user_id = $user->id;
        $newMail->save();

        Mail::to($destinatarios)->send(new MailLayout($mailData));

        HelperNovedad::novedadStore([
            'afiliado_apellido_nombre' => '',
            'afiliado_filial_code' => '',
            'descripcion' => '',
            'table' => 'factura',
            'reference_id' => $request->table_id,
            'users_id' => [],
            'status' => 'pendiente - auditoria externa',
        ]);

        $messageBag->add('success', 'Mail enviado con exito.');

        return redirect()->route('novedades.get-index',['sub_page'=>'recibidas']);
    }
    
    public function list() {

        $user = Auth::user();

        $items = Mails::where('created_by_user_id','=',$user->id)->get()->toArray();

        foreach ($items as $key => $value) {
            $value['destinatarios'] = explode(',',$value['destinatarios']);

            if ($value['table'] == 'factura') {
                $factura = Factura::find($value['table_id']);
                if ($factura['tipo'] == 'hospital') {
                    $items[$key]['descripcion'] = 'Factura Hospital';
                }
            }
        }

        $viewData = [
            'items' => $items,
        ];

        return view('App.Mail.list',['viewData'=>$viewData]);
    }

}
