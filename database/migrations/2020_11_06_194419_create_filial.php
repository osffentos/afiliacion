<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFilial extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('filial', function (Blueprint $table) {
            $table->id();
            $table->string('codigo',4)->unique();
            $table->string('descripcion',100);
            $table->string('calle',100)->nullable();
            $table->string('numero',10)->nullable();
            $table->string('piso',10)->nullable();
            $table->string('cod_postal',10)->nullable();
            $table->string('telefono',100)->nullable();

            $table->string('localidad',100)->nullable();
            $table->string('provincia_code',4)->nullable();
            $table->unsignedBigInteger('responsable_id')->nullable();

            $table->string('sgeneral',100)->nullable();

            $table->softDeletes();
            $table->timestamps();

            $table->foreign('responsable_id')->references('id')->on('users');
            $table->foreign('provincia_code')->references('codigo')->on('provincia');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('filiales');
    }
}
