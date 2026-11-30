<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFacturaHospitalItem extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('factura_hospital_item', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('factura_hospital_id');
            $table->date('fecha_recepcion')->nullable();
            $table->boolean('exist_sss')->nullable();
            $table->string('documento');
            $table->string('apellido_nombre');
            $table->float('monto');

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
        Schema::dropIfExists('factura_hospital_item');
    }
}
