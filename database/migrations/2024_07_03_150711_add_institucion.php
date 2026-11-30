<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddInstitucion extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('institucion', function (Blueprint $table) {

            /*
            $table->string('email')->nullable();
            $table->string('contacto_nombre')->nullable();
            $table->string('whatsapp')->nullable();
            $table->unsignedBigInteger('id_institucion_rubro')->nullable();
            $table->unsignedBigInteger('id_localidad')->nullable();
            $table->string('provincia_codigo')->nullable();
            */

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
