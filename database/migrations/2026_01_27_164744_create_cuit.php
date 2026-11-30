<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCuit extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cuit', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_plan_superador')->nullable();

            $table->string('cuit');
            $table->string('razon_social');
            $table->date('fecha_inicio');
            $table->date('fecha_baja')->nullable();
            $table->boolean('plan_superador')->default(false);

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_plan_superador')->references('id')->on('plan_superador');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cuit');
    }
}
