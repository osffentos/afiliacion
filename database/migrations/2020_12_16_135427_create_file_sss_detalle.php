<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFileSssDetalle extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('file_sss_detalle', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('file_id');
            $table->string('status',30)->default('pendiente');

            $table->string('obra_social',6);
            $table->string('cuit_empleador',11);
            $table->string('cuil_titular',11);
            $table->string('tipo_parentesco_code',2);
            $table->string('cuil',11);
            $table->string('tipo_documento_code',2);
            $table->string('numero_documento',8);
            $table->string('apellido_nombre',30);
            $table->string('tipo_sexo_code',1);
            $table->string('estado_civil_code',2);
            $table->string('fecha_nacimiento',8);
            $table->string('nacionalidad_code',3);
            $table->string('calle',20);
            $table->string('numero_puerta',5);
            $table->string('piso',4);
            $table->string('departamento',4);
            $table->string('localidad',20);
            $table->string('codigo_postal',8);
            $table->string('provincia_code',2);
            $table->string('tipo_domicilio_code',2);
            $table->string('telefono',20);
            $table->string('tipo_situacion_code',2);
            $table->string('tipo_incapacidad_code',2);
            $table->string('tipo_beneficiario_code',2);
            $table->date('fecha_alta_obra_social');
            $table->date('fecha_cierre_presentacion');
            $table->string('codigo_movimiento',2);
            $table->string('detalle_novedad',11);

            $table->string('item_table',255)->nullable();
            $table->unsignedBigInteger('item_table_id')->nullable();

            $table->softDeletes();
            $table->timestamps();

            $table->foreign('file_id')->references('id')->on('file_sss');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('file_sss_detalle');
    }
}
