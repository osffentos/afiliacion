<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFileSssDetalleOpciones extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('file_sss_detalle_opciones', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('file_id');
            $table->string('status',30)->default('pendiente');

            $table->string('numero_formulario',10);
            $table->string('obra_social_elegida',6);
            $table->string('cuil_titular',11);
            $table->string('apellido_nombre',30);
            $table->string('telefono_contacto',20);
            $table->string('telefono_laboral',20);
            $table->string('calle',20);
            $table->string('numero_puerta',5);
            $table->string('piso',4);
            $table->string('departamento',4);
            $table->string('codigo_postal',4);
            $table->string('localidad',50);
            $table->string('provincia',30);
            $table->string('cuit_empleador',11);
            $table->string('razon_social_empleador',30);
            $table->string('obra_social_origen',6);
            $table->date('fecha_eleccion');
            $table->date('periodo_vigencia',6);
            $table->date('fecha_confirmacion',);
            $table->string('correo_electronico',50);

            $table->string('item_table',255)->nullable();
            $table->unsignedBigInteger('item_table_id')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('file_id')->references('id')->on('file_sss_opciones');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('file_sss_detalle_opciones');
    }
}
