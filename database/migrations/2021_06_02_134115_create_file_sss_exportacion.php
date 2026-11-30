<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFileSssExportacion extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('file_sss_exportacion', function (Blueprint $table) {
            $table->id();

            $table->boolean('anulado')->default(false);
            $table->string('tipo',100);

            $table->string('cuit_empleador',11);
            $table->string('cuil_titular',11);
            $table->string('tipo_parentesco_code',2);
            $table->string('cuil',11);
            $table->string('tipo_documento_code',2);
            $table->string('numero_documento',8);
            $table->string('apellido_nombre');
            $table->string('tipo_sexo_code',1);
            $table->string('estado_civil_code', 2)->nullable();
            $table->date('fecha_nacimiento');
            $table->string('nacionalidad_code', 3)->nullable();
            $table->string('calle',100)->nullable();
            $table->string('numero_puerta', 5)->nullable();
            $table->string('piso', 4)->nullable();
            $table->string('departamento',4)->nullable();
            $table->string('localidad',100)->nullable();
            $table->string('codigo_postal',8)->nullable();
            $table->string('provincia_code',2);
            $table->string('tipo_domicilio_code',2);
            $table->string('telefono',100)->nullable();
            $table->string('tipo_situacion_code',2);
            $table->string('tipo_incapacidad_code',2);
            $table->string('tipo_beneficiario_code',2);
            $table->date('periodo');
            
            $table->date('fecha_alta_sistema');
            $table->date('fecha_cierre_presentacion')->nullable();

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
        Schema::dropIfExists('file_sss_exportacion');
    }
}
