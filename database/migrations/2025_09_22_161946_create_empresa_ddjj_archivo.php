<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmpresaDdjjArchivo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('empresa_ddjj_archivo', function (Blueprint $table) {
            $table->id();
             
            $table->string('nombre', 255);        // nombre del archivo original
            $table->string('path', 255);        // nombre del archivo original
            $table->date('fecha_proceso');        // fecha obtenida del header
            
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
        Schema::dropIfExists('empresa_ddjj_archivo');
    }
}
