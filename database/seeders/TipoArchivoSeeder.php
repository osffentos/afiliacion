<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipoArchivoSeeder extends Seeder
{
    public function run()
    {
        DB::table('tipo_archivo')->insert([

            ['descripcion' => 'Carta Documento', 'formulario' => 'normal', 'required' => FALSE, 'created_at' => date('Y-m-d')],
            ['descripcion' => 'Factura Hospital', 'formulario' => 'normal', 'required' => FALSE, 'created_at' => date('Y-m-d')],
            ['descripcion' => 'DD JJ', 'formulario' => 'normal', 'required' => FALSE, 'created_at' => date('Y-m-d')],
            ['descripcion' => 'DNI', 'formulario' => 'normal', 'required' => FALSE, 'created_at' => date('Y-m-d')],
            ['descripcion' => 'Recibo de Sueldo', 'formulario' => 'normal', 'required' => FALSE, 'created_at' => date('Y-m-d')],
            ['descripcion' => 'Certificado Laboral', 'formulario' => 'normal', 'required' => FALSE, 'created_at' => date('Y-m-d')],
            ['descripcion' => 'Certificado de Discapacidad o CUD', 'formulario' => 'normal', 'required' => FALSE, 'created_at' => date('Y-m-d')],
            ['descripcion' => 'Constancia de Cuil', 'formulario' => 'normal', 'required' => FALSE, 'created_at' => date('Y-m-d')],

            ['descripcion' => 'Prescripcion Medica', 'formulario' => 'reintegro', 'required' => TRUE, 'created_at' => date('Y-m-d')],
            ['descripcion' => 'Historia Clinica', 'formulario' => 'reintegro', 'required' => TRUE, 'created_at' => date('Y-m-d')],
            ['descripcion' => 'Comprobante de Pago', 'formulario' => 'reintegro', 'required' => TRUE, 'created_at' => date('Y-m-d')],

            ['descripcion' => 'Estudios Anteriores', 'formulario' => 'reintegro', 'required' => FALSE, 'created_at' => date('Y-m-d')],
            ['descripcion' => 'Datos de Cuenta Bancaria', 'formulario' => 'reintegro', 'required' => FALSE, 'created_at' => date('Y-m-d')],

            ['descripcion' => 'Factura', 'formulario' => 'factura', 'required' => TRUE, 'created_at' => date('Y-m-d')],
            ['descripcion' => 'Rendicion', 'formulario' => 'factura', 'required' => TRUE, 'created_at' => date('Y-m-d')],
            ['descripcion' => 'Prescripcion', 'formulario' => 'factura', 'required' => TRUE, 'created_at' => date('Y-m-d')],
            ['descripcion' => 'Comprobante de Atencion', 'formulario' => 'factura', 'required' => TRUE, 'created_at' => date('Y-m-d')],

            ['descripcion' => 'Aviso de Internacion', 'formulario' => 'aviso_internacion', 'required' => TRUE, 'created_at' => date('Y-m-d')],
            ['descripcion' => 'Certificado de Estudio', 'formulario' => 'certificado_estudio', 'required' => TRUE, 'created_at' => date('Y-m-d')],
            ['descripcion' => 'Certificado de Discapacidad', 'formulario' => 'certificado_discapacidad', 'required' => TRUE, 'created_at' => date('Y-m-d')],

            ['descripcion' => 'Certificado de Nacimiento', 'formulario' => 'normal', 'required' => FALSE, 'created_at' => date('Y-m-d')],
            ['descripcion' => 'Certificado de matrimonio/concubinato', 'formulario' => 'normal', 'required' => FALSE, 'created_at' => date('Y-m-d')],
            ['descripcion' => 'Opcion de cambio SSS', 'formulario' => 'normal', 'required' => FALSE, 'created_at' => date('Y-m-d')],
            ['descripcion' => 'Declaracion Jurada de Familiar a cargo', 'formulario' => 'normal', 'required' => FALSE, 'created_at' => date('Y-m-d')],
            ['descripcion' => 'Certificación Negativa', 'formulario' => 'normal', 'required' => FALSE, 'created_at' => date('Y-m-d')],
            ['descripcion' => 'Certificado de Nacimiento', 'formulario' => 'normal', 'required' => FALSE, 'created_at' => date('Y-m-d')],
            ['descripcion' => 'Oficio Judicial', 'formulario' => 'normal', 'required' => FALSE, 'created_at' => date('Y-m-d')],
            ['descripcion' => '075 SSS', 'formulario' => 'normal', 'required' => FALSE, 'created_at' => date('Y-m-d')],
            ['descripcion' => 'Oficio Menor bajo guarda', 'formulario' => 'normal', 'required' => FALSE, 'created_at' => date('Y-m-d')],

            ['descripcion' => 'OTRO', 'formulario' => 'todos', 'required' => FALSE, 'created_at' => date('Y-m-d')]

        ]);
    }
}
