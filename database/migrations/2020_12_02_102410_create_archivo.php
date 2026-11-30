<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArchivo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        
        Schema::create('archivo', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('movimiento_id')->nullable();
            $table->string('item_table',100)->nullable();
            $table->unsignedBigInteger('item_id')->nullable();
            
            $table->string('tipo',100)->nullable();
            $table->unsignedBigInteger('tipo_archivo_id');

            $table->string('name',100);
            $table->string('path');
            $table->boolean('status');
            $table->boolean('ficha_principal');

            $table->date('valido_desde');
            $table->date('valido_hasta');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('movimiento_id')->references('id')->on('movimiento');
            $table->foreign('tipo_archivo_id')->references('id')->on('tipo_archivo');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('archivo');
    }
}
