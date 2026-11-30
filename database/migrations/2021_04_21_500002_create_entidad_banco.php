<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEntidadBanco extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('entidad_banco', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('entidad_id');

            $table->string('cbu',100)->nullable();
            $table->string('alias',100)->nullable();
            $table->string('nombre',100)->nullable();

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
        Schema::dropIfExists('entidad_banco');
    }
}
