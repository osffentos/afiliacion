<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFileSssDetalleDesempleo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('file_sss_detalle_desempleo', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('file_id');

            $table->string('tipo',5);

            $table->float('masculino_cantidad',10,2)->default(0);
            $table->float('masculino_capitas',10,2)->default(0);
            
            $table->float('femenino_cantidad',10,2)->default(0);
            $table->float('femenino_capitas',10,2)->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('file_id')->references('id')->on('file_sss_desempleo');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('file_sss_detalle_desempleo');
    }
}
