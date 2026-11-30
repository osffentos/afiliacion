<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAfipDetalleSubsidioSano extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('afip_detalle_subsidio_sano', function (Blueprint $table) {
            $table->id();

            $table->string('tiporeg');
            $table->string('filler');
            $table->string('file_id');
            $table->string('codosoc');
            $table->string('fecproc');
            $table->string('filler');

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
        Schema::dropIfExists('afip_detalle_subsidio_sano');
    }
}
