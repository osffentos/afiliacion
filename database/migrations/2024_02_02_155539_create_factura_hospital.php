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

            $table->unsignedBigInteger('institucion_id');
            $table->unsignedBigInteger('hospital_id')->nullable();
            $table->float('monto_total');
            $table->string('numero_factura')->nullable();
            $table->date('fecha_recepcion')->nullable();
            $table->date('fecha_registracion')->nullable();
            $table->date('fecha_vencimiento')->nullable();
            $table->string('observacion')->nullable();
            $table->boolean('finalizado')->default(0);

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
        Schema::dropIfExists('factura_hospital');
    }
}
