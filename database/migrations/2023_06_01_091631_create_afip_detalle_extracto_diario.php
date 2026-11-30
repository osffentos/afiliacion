<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAfipDetalleExtractoDiario extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('afip_detalle_extracto_diario', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('file_id');
            $table->string('indicador_db_cr');
            $table->string('concepto');
            $table->string('organismo');
            $table->string('transferencia');
            $table->string('error');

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
        Schema::dropIfExists('afip_detalle_extracto_diario');
    }
}
