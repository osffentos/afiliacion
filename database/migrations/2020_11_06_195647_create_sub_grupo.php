<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubGrupo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sub_grupo', function (Blueprint $table) {
            $table->id();
            $table->string('codigo',4)->unique();
            $table->string('grupo_code');
            $table->string('descripcion',100);
            $table->float('porcentaje',6,2)->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('grupo_code')->references('codigo')->on('grupo');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sub_grupo');
    }
}
