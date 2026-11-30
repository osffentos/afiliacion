<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFileSssDetalleAceptadoRechazado extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('file_sss_detalle_aceptado_rechazado', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('file_id');
            $table->boolean('padron_sss')->default(true);
            $table->string('status',30)->default('pendiente');

            $table->string('obra_social');
            $table->string('cuit_empleador');
            $table->string('cuil_titular');
            $table->string('codigo_parentesco');
            $table->string('cuil');
            $table->string('tipo_documento');
            $table->string('numero_documento');
            $table->string('apellido_nombre');
            $table->string('sexo');
            $table->string('estado_civil');
            $table->string('fecha_nacimiento');
            $table->string('nacionalidad');
            $table->string('calle');
            $table->string('numero_puerta');
            $table->string('piso');
            $table->string('departamento');
            $table->string('localidad');
            $table->string('codigo_postal');
            $table->string('provincia');
            $table->string('tipo_domicilio');
            $table->string('telefono');
            $table->string('situacion_revista');
            $table->string('incapacidad');
            $table->string('tipo_beneficiario');
            $table->date('fecha_alta_obra_social');
            $table->date('fecha_cierre_prestacion');
            $table->string('codigo_movimiento');
            $table->string('codigo_error');
            $table->string('validacion_cuil');
            $table->string('cuil_distinto');

            $table->softDeletes();
            $table->timestamps();

            $table->foreign('file_id')->references('id')->on('file_sss_aceptado_rechazado');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('file_sss_detalle_aceptado_rechazado');
    }
}
