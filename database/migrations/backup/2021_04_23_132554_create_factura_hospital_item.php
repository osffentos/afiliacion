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
            $table->unsignedBigInteger('entidad_id')->nullable();
            $table->string('status',100);

            $table->timestamp('fecha');
            $table->text('detalle')->nullable();
            $table->smallInteger('monto_total')->nullable();
            $table->string('tipo',100);

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('factura_hospital_id')->references('id')->on('factura_hospital');
            $table->foreign('entidad_id')->references('id')->on('entidad');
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
