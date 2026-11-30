<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScisSemanal extends Migration
{
    public function up()
    {
        Schema::create('scis_semanal', function (Blueprint $table) {

            $table->id();

            $table->string('path');
            $table->date('desde');
            $table->date('hasta');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('scis_semanal');
    }
}