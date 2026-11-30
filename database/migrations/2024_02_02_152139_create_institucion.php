<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInstitucion extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('institucion', function (Blueprint $table) {
            $table->id();

            //$table->unsignedBigInteger('id_institucion_rubro')->nullable(); check 2024_07_03_150711_add_institucion
            $table->unsignedBigInteger('id_localidad')->nullable();
            $table->string('provincia_codigo');

            $table->string('cuit');
            $table->string('razon_social');
            $table->string('email');
            $table->string('contacto_nombre');
            $table->string('whatsapp');
            $table->string('cbu');
            $table->string('alias');

            $table->timestamps();
            $table->softDeletes();

            //$table->foreign('id_institucion_rubro')->references('codigo')->on('institucion_rubro');
            $table->foreign('id_localidad')->references('codigo')->on('localidad');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('institucion');
    }
}
