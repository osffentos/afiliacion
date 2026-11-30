<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAportesRio4EmosDetalle extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('aportes_rio_4_emos_detalle', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('id_file');
            $table->string("legajo");
            $table->string("categoria");
            $table->string("apellido_nombre");
            $table->string("tipo_documento")->nullable();
            $table->string("numero_documento");
            $table->string("cantidad");
            $table->string("total_sujeto_retencion");
            $table->string("monto");
            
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
        Schema::dropIfExists('aportes_rio_4_emos_detalle');
    }
}
