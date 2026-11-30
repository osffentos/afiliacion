<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLiquidacion extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('liquidacion', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('movimiento_id');
            $table->boolean('finalizada')->default(false);
            $table->string('tipo',100);

            $table->dateTime('fecha')->nullable();
            $table->string('monto_acreditar',100)->nullable();
            $table->string('monto_debitar',100)->nullable();
            $table->boolean('anulada')->default(FALSE);
            $table->boolean('pagado')->default(FALSE);
            $table->boolean('checked_contaduria')->default(FALSE);

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('movimiento_id')->references('id')->on('movimiento');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('liquidacion');
    }
}
