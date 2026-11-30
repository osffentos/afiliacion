<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIngresosEspecialesSumarteDetalle extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ingresos_especiales_sumarte_detalle', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_file');

            $table->string('codigo_obra_social')->nullable();
            $table->string('periodo')->nullable();
            $table->string('cantidad_beneficiarios')->nullable();
            $table->string('area_reservada_1')->nullable();
            $table->string('total_subsidio')->nullable();
            $table->string('area_reservada_2')->nullable();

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
        Schema::dropIfExists('ingresos_especiales_sumarte_detalle');
    }
}
