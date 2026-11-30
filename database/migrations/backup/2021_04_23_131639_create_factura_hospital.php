<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFacturaHospital extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('factura_hospital', function (Blueprint $table) {

            $table->id();
            $table->unsignedBigInteger('movimiento_id');
            $table->unsignedBigInteger('entidad_id');            

            $table->string('numero',100);
            $table->timestamp('fecha_factura');
            $table->timestamp('fecha_ingreso');
            $table->timestamp('fecha_vencimiento');
            
            $table->smallInteger('monto_total_acreditar')->default(0);
            $table->smallInteger('monto_total_debitar')->default(0);

            $table->double('scis', 10, 2)->default(0);
            $table->double('20_de_octubre', 10, 2)->default(0);
            $table->double('prevension_salud', 10, 2)->default(0);

            $table->string('status',100);
            $table->string('token',32);

            $table->boolean('checked_contaduria')->default(false);
            $table->boolean('checked_tesoreria_liquidacion')->default(FALSE);

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('entidad_id')->references('id')->on('entidad');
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
        Schema::dropIfExists('factura');
    }
}
