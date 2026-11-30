<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIngresosEspecialesSumaDetalle extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ingresos_especiales_suma_detalle', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_file');

            $table->string('codigo_obra_social')->nullable();
            $table->string('periodo')->nullable();
            $table->string('cantidad_beneficiarios')->nullable();
            $table->string('importe_transferido')->nullable();
            $table->string('capita')->nullable();
            $table->string('articulo_2_inciso_a')->nullable();
            $table->string('articulo_2_inciso_b')->nullable();
            $table->string('articulo_2_inciso_c')->nullable();
            $table->string('articulo_3_ajuste')->nullable();
            $table->string('total_subsidio')->nullable();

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
        Schema::dropIfExists('ingresos_especiales_suma_detalle');
    }
}
