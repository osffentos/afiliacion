<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFileSssDetalleOpcionesMBajasAfip extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('file_sss_detalle_opciones_m_bajas_afip', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('file_id');
            $table->string('status',30)->default('pendiente');

            $table->string('cuit_titular');
            $table->string('obra_social_elegida');
            $table->date('periodo');
            $table->string('cuil_nuevo');
            $table->string('apellido_nombre');
            $table->string('categoria_mtr');
            $table->string('categoria_aut');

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
        Schema::dropIfExists('file_sss_detalle_opciones_m_bajas_afip');
    }
}
