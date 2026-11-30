<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFileSssDetalleDesempleoAfiliado extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('file_sss_detalle_desempleo_afiliado', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('file_id');
            $table->string('status',30)->default('pendiente');

            $table->string('cuil','11');
            $table->string('nombre','100');
            $table->date('fecha');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('file_id')->references('id')->on('file_sss_desempleo_afiliado');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('file_sss_detalle_desempleo_afiliado');
    }
}
