<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCuentaCorriente extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cuenta_corriente', function (Blueprint $table) {
            $table->id();

            $table->string('type')->nullable();
            $table->date('fecha_emision')->nullable();
            $table->date('fecha_recepcion')->nullable();
            $table->date('fecha_vencimiento')->nullable();
            $table->string('cuit')->nullable();
            $table->string('apellido_nombre')->nullable();
            $table->string('factura_punto_venta')->nullable();
            $table->string('factura_numero')->nullable();
            $table->string('importe')->nullable();
            $table->date('periodo')->nullable();
            $table->longText('concepto')->nullable();
            $table->string('tipo_facura')->nullable();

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
        Schema::dropIfExists('cuenta_corriente');
    }
}
