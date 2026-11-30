<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAltaBajaAfiliadoSssRecive extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alta_baja_afiliado_sss_recive', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('movimiento_id')->nullable();
            $table->unsignedBigInteger('afiliado_id');
            $table->string('tipo',100);
            $table->string('motivo')->nullable();
            $table->date('fecha');

            $table->string('status',100);
            $table->boolean('anulado')->default(FALSE);

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('movimiento_id')->references('id')->on('movimiento');
            $table->foreign('afiliado_id')->references('id')->on('afiliado');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('alta_baja_afiliado_sss_recive');
    }
}
