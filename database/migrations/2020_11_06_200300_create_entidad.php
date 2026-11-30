<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEntidad extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('entidad', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('entidad_tipo_id')->nullable();
            $table->unsignedBigInteger('entidad_sub_tipo_id')->nullable();

            $table->string('numero_expediente',100)->unique()->nullable();
            $table->string('cuil_cuit',11)->nullable();
            $table->string('numero_documento',8)->nullable();
            $table->string('nombre',100);
            $table->string('direccion',100)->nullable();


            $table->timestamps();
            $table->softDeletes();

            $table->foreign('entidad_tipo_id')->references('id')->on('entidad_tipo');
            $table->foreign('entidad_sub_tipo_id')->references('id')->on('entidad_sub_tipo');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('entidad');
    }
}
