<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEntidadContacto extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('entidad_contacto', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('entidad_id');

            $table->string('area',100)->nullable();
            $table->string('contacto',100)->nullable();
            $table->string('mail',100)->nullable();
            $table->string('whatsapp',100)->nullable();
            $table->string('telefono',100)->nullable();
            $table->string('direccion',100)->nullable();


            $table->timestamps();
            $table->softDeletes();

            $table->foreign('entidad_id')->references('id')->on('entidad');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('entidad_contacto');
    }
}
