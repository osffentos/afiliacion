<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransferenciasOsde extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transferencias_osde', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('file_id');
            $table->string('cuit');
            $table->string('cuil');
            $table->string('apellido_nombre');
            $table->date('periodo');
            $table->float('importe',15,2);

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
        Schema::dropIfExists('transferencias_osde');
    }
}
