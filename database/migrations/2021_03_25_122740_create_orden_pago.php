<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdenPago extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orden_pago', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('liquidacion_id');

            $table->boolean('checked_contaduria')->default(FALSE);
            $table->string('banco',100);
            $table->date('fecha');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('liquidacion_id')->references('id')->on('liquidacion');
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orden_pago');
    }
}
