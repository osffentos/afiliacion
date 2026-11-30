<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCodigoPostal extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('codigo_postal', function (Blueprint $table) {
            $table->id();

            $table->string('codigo');
            $table->string('distrito')->nullable();
            $table->string('provincia');
            $table->string('provincia_codigo')->nullable();
            $table->string('localidad');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('provincia_codigo')->references('codigo')->on('provincia');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('codigo_postal');
    }
}
