<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAfiliadoPlan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('afiliado_plan', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_afiliado');
            $table->unsignedBigInteger('id_plan_superador');
            $table->string('path');
            $table->date('fecha_inicio');
            $table->date('fecha_final')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('id_afiliado');
            $table->index('id_plan_superador');

            $table->foreign('id_afiliado')
                ->references('id')
                ->on('afiliado')
                ->onDelete('cascade');

            $table->foreign('id_plan_superador')
                ->references('id')
                ->on('plan_superador')
                ->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('afiliado_plan');
    }
}
