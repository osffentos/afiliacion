<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAportesBancoNacionTransferencias2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('aportes_banco_nacion_transferencias_2', function (Blueprint $table) {
            $table->id();

            $table->string('CBU_CREDITO');
            $table->string('IMPORTE');
            $table->string('CONCEPTO');
            $table->string('REFERENCIA');
            $table->string('EMAIL');
            $table->boolean('bloque')->defeualt(false);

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
        Schema::dropIfExists('aportes_banco_nacion_transferencias_2');
    }
}
