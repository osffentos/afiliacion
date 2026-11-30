<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAportesBancoNacionTransferencias extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('aportes_banco_nacion_transferencias', function (Blueprint $table) {
            $table->id();

            $table->string('CBU_DEBITO');
            $table->string('CBU_CREDITO');
            $table->string('ALIAS_CBU_DEBITO');
            $table->string('ALIAS_CBU_CREDITO');
            $table->string('IMPORTE');
            $table->string('CONCEPTO');
            $table->string('MOTIVO');
            $table->string('REFERENCIA');
            $table->string('EMAIL');
            $table->string('TITULARES');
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
        Schema::dropIfExists('aportes_banco_nacion_transferencias');
    }
}
