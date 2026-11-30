<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFileSssDesempleo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('file_sss_desempleo', function (Blueprint $table) {
            $table->id();

            $table->string('name',100);
            $table->string('path');

            $table->string('tipo',50);
            $table->date('periodo');
            $table->date('fecha');
            $table->string('pgm',20)->nullable();
            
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
        Schema::dropIfExists('file_sss_desempleo');
    }
}
