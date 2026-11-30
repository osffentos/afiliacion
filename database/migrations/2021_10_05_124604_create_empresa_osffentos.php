<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmpresaOsffentos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('empresa_osffentos', function (Blueprint $table) {
            $table->id();

            $table->string('cuit')->nullable();
            $table->string('denominacion')->nullable();
            $table->string('fantasia')->nullable();
            $table->string('calle')->nullable();
            $table->string('numero_puerta')->nullable();
            $table->string('piso')->nullable();
            $table->string('departamento')->nullable();
            $table->string('localidad')->nullable();
            $table->string('codigo_postal')->nullable();
            $table->string('observacion')->nullable();
            $table->string('telefono')->nullable();
            $table->string('correo')->nullable();

            $table->date('fecha_alta')->nullable();
            $table->date('fecha_baja')->nullable();
            $table->date('fecha_aprobacion')->nullable();

            $table->string('impganancias')->nullable();
            $table->string('impiva')->nullable();
            $table->string('monotributo')->nullable();
            $table->string('integrantesoc')->nullable();
            $table->string('empleador')->nullable();
            $table->string('actividadmonotributo')->nullable();

            $table->string('codigo_provincia')->nullable();
            $table->string('codigo_provincia_afip')->nullable();
            $table->string('codigo_grupo')->nullable();
            $table->string('codigo_sub_grupo')->nullable();
            $table->string('codigo_filial')->nullable();
            $table->string('codigo_empresa_campo')->nullable();
            $table->boolean('no_afip')->nullable();

            $table->softDeletes();
            $table->timestamps();

            $table->foreign('codigo_provincia')->references('codigo')->on('provincia');
            $table->foreign('codigo_provincia_afip')->references('codigo')->on('provincia_afip');
            $table->foreign('codigo_filial')->references('codigo')->on('filial');
            $table->foreign('codigo_grupo')->references('codigo')->on('grupo');
            $table->foreign('codigo_sub_grupo')->references('codigo')->on('sub_grupo');
            $table->foreign('codigo_empresa_campo')->references('codigo')->on('empresa_campo');

            $table->unique('cuit');
            $table->index('cuit');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('empresa_osffentos');
    }
}
