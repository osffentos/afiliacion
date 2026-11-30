<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScisEncuadreItems extends Migration
{
    public function up()
    {
        Schema::create('scis_encuadre_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('scis_encuadre_id');
            $table->string('codigo_scis')->nullable();
            $table->string('numero_documento', 20)->nullable();
            $table->unsignedBigInteger('afiliado_id')->nullable();
            $table->boolean('encontrado')->default(false);
            $table->json('datos')->nullable();
            $table->timestamps();

            $table->foreign('scis_encuadre_id')
                ->references('id')
                ->on('scis_encuadre')
                ->onDelete('cascade');

            $table->index('numero_documento');
            $table->index('afiliado_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('scis_encuadre_items');
    }
};