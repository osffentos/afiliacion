<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCertificadoDiscapacidad extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('certificado_discapacidad', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('movimiento_id');
            $table->unsignedBigInteger('afiliado_id')->nullable();
            $table->unsignedBigInteger('archivo_id')->nullable();

            $table->date('fecha_carga')->nullable();
            $table->date('fecha_emision')->nullable();
            $table->date('fecha_vencimiento');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('afiliado_id')->references('id')->on('afiliado');
            $table->foreign('archivo_id')->references('id')->on('archivo');
            $table->foreign('movimiento_id')->references('id')->on('movimiento');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('certificado_discapacidad');
    }
}
