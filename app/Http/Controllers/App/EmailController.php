<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{
    public function send(Request $request)
    {
        Log::debug(json_encode($request->all()));

        $to = $request->input('to');
        $subject = $request->input('subject', 'Correo de prueba');
        $message = $request->input('message', 'Este es un correo de prueba.');

        try {

            Log::info('Llamando a Mail::html()...');

            Mail::html($message, function ($mail) use ($to, $subject) {
                Log::info('Dentro del callback de Mail');

                $mail->to($to)
                    ->subject($subject);
            });

            Log::info('Mail::html() finalizó.');

            return response()->json([
                'success' => true,
                'message' => 'Correo enviado correctamente.'
            ]);
        } catch (\Throwable $e) {

            Log::error('ERROR ENVIANDO MAIL', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
