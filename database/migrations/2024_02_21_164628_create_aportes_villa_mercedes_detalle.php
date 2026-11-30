<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAportesVillaMercedesDetalle extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('aportes_villa_mercedes_detalle', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_file');

            $table->string('legajo');
            $table->string('apellido_nombre');
            $table->string('cuil');
            $table->float('brutos',12,2);
            $table->float('aportes',12,2);
            $table->float('contribucion',12,2);
            $table->float('adicional_1_5',12,2);
            $table->float('s_soc_mutual',12,2);
            $table->float('prest_turismo',12,2);
            $table->float('total',12,2);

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
        Schema::dropIfExists('aportes_villa_mercedes_detalle');
    }
}
