<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAportesJustoDaractDetalle extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('aportes_justo_daract_detalle', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('file_id');
            $table->string('apellido_nombre');
            $table->string('cuil');
            $table->float('sueldo_bruto');
            $table->float('aporte');
            $table->float('contribucion');
            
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
        Schema::dropIfExists('aportes_justo_daract_detalle');
    }
}
