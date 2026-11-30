<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAportesEmpresa extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('aportes_empresa', function (Blueprint $table) {
            $table->id();

            $table->string('cuit');
            $table->string('denominacion');
            $table->string('cuil');
            $table->string('apellido_nombre');
            $table->date('fecha');
            $table->decimal('aporte',12,2)->nullable();
            $table->decimal('contribucion',12,2)->nullable();
            $table->decimal('nomina',12,2)->nullable();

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
        Schema::dropIfExists('aportes_empresa');
    }
}
