<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmpresaCampo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('empresa_campo', function (Blueprint $table) {
            $table->id();

            $table->string('codigo')->unique();
            $table->string('descripcion')->nullable();
            $table->date('fecha_alta')->nullable();
            $table->date('fecha_aprobacion')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('empresa_campo');
    }
}
