<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAfiliadoSeguimiento extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('afiliado_seguimiento', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_afiliado');

            $table->string('motivo');
            $table->date('inicio');
            $table->date('fin');
            $table->longText('detalle');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_afiliado')->references('id')->on('afiliado');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('afiliado_seguimiento');
    }
}
