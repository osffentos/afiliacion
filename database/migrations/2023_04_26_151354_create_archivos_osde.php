<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArchivosOsde extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('archivos_osde', function (Blueprint $table) {
            $table->id();

            $table->string('tipo');
            $table->string('name');
            $table->string('path');
            $table->string('fecha');
            $table->float('total',15,2);
            $table->float('pago_efectuado',15,2);
            $table->float('impuesto_cheque',15,2);
            $table->float('saldo_subsidio_desempleo',15,2);
            $table->float('saldo_subsidio_automatico',15,2);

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
        Schema::dropIfExists('archivos_osde');
    }
}
