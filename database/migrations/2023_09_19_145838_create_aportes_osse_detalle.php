<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAportesOsseDetalle extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('aportes_osse_detalle', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('file_id');
            $table->unsignedBigInteger('afiliado_id')->nullable();
            $table->string('concepto')->nullable();
            $table->string('c_i')->nullable();
            $table->string('apellido_nombre')->nullable();
            $table->string('funcion')->nullable();
            $table->string('clases')->nullable();
            $table->string('oficina')->nullable();
            $table->string('cantidad')->nullable();
            $table->string('hab_c_apor')->nullable();
            $table->string('s_apor')->nullable();
            $table->string('desc')->nullable();
            $table->string('aportes')->nullable();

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
        Schema::dropIfExists('aportes_osse_detalle');
    }
}
