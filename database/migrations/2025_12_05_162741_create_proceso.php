<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProceso extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proceso', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_afiliado');
            $table->unsignedBigInteger('id_user');
            $table->string('origen'); // SSS / APORTES / ETC
            $table->longText('observacion')->nullable(); // editable by UW
            $table->longText('accion')->nullable(); // editable by UW
            $table->timestamp('desde')->nullable();
            $table->timestamp('hasta')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Foreign keys si es necesario
            $table->foreign('id_afiliado')->references('id')->on('afiliado');
            $table->foreign('id_user')->references('id')->on('users');
        });
    }

    public function down()
    {
        Schema::dropIfExists('proceso');
    }
};
