<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScisSemanalItems extends Migration
{
    public function up()
    {
        Schema::create('scis_semanal_items', function (Blueprint $table) {

            $table->bigIncrements('id');

            $table->unsignedBigInteger('scis_semanal_id');

            $table->integer('afiliado_id')->nullable();
            $table->string('cuil')->nullable();
            $table->string('parentesco_codigo')->nullable();
            $table->string('tipo_parentesco_descripcion')->nullable();
            $table->string('numero_documento')->nullable();
            $table->string('numero_socio')->nullable();
            $table->string('apellido_nombre_afiliado')->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->string('incapacidad')->nullable();
            $table->string('localidad')->nullable();
            $table->string('provincia')->nullable();
            $table->string('filial')->nullable();
            $table->string('grupo')->nullable();
            $table->date('fecha_alta')->nullable();


            $table->softDeletes();
            $table->timestamps();

            $table->foreign('scis_semanal_id')
                ->references('id')
                ->on('scis_semanal')
                ->onDelete('cascade');

            $table->index('cuil');
            $table->index('scis_semanal_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('scis_semanal_items');
    }
}