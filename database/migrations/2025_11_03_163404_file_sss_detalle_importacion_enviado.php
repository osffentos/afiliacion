<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FileSssDetalleImportacionEnviado extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
            Schema::create('file_sss_detalle_importacion_enviado', function (Blueprint $table) {

                $table->id();
                $table->string('obra_social_code', 255)->nullable();
                $table->string('cuit_empleador', 255)->nullable();
                $table->string('cuil_titular', 255)->nullable();
                $table->string('tipo_parentesco_code', 255)->nullable();
                $table->string('cuil', 255)->nullable();
                $table->string('tipo_documento_code', 255)->nullable();
                $table->string('numero_documento', 255)->nullable();
                $table->string('apellido_nombre', 255)->nullable();
                $table->string('tipo_sexo_code', 255)->nullable();
                $table->string('estado_civil_code', 255)->nullable();
                $table->string('fecha_nacimiento', 255)->nullable();
                $table->string('nacionalidad_code', 255)->nullable();
                $table->string('calle', 255)->nullable();
                $table->string('numero_puerta', 255)->nullable();
                $table->string('piso', 255)->nullable();
                $table->string('departamento', 255)->nullable();
                $table->string('localidad', 255)->nullable();
                $table->string('codigo_postal', 255)->nullable();
                $table->string('provincia_code', 255)->nullable();
                $table->string('tipo_domicilio_code', 255)->nullable();
                $table->string('telefono', 255)->nullable();
                $table->string('tipo_situacion_code', 255)->nullable();
                $table->string('tipo_incapacidad_code', 255)->nullable();
                $table->string('tipo_beneficiario_code', 255)->nullable();
                $table->string('fecha_alta_sistema', 255)->nullable();
                $table->string('fecha_cierre', 255)->nullable();
                $table->string('tipo', 255)->nullable();

                $table->timestamps();
                $table->softDeletes();
            });


    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('file_sss_detalle_importacion_enviado');
    }
}
