<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAfipDetalleDdjjPadron extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('afip_detalle_ddjj_padron', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('file_id');

            $table->string('cuit_empleador',11);
            $table->string('apellido_nombre',50);
            $table->string('direccion_calle',20);
            $table->string('direccion_numero',7);
            $table->string('direccion_piso_dpto',5);
            $table->string('localidad',20);
            $table->string('codigo_provincia',3);
            $table->string('codigo_postal',8);
            $table->string('codigo_os',20);

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('file_id')->references('id')->on('afip');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('afip_detalle_ddjj_padron');
    }
}
