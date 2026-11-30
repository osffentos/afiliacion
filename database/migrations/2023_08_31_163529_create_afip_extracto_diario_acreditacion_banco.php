<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAfipExtractoDiarioAcreditacionBanco extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('afip_extracto_diario_acreditacion_banco', function (Blueprint $table) {
            $table->id();

            $table->date('fecha');
            $table->string('acreditacion_banco');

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
        Schema::dropIfExists('afip_extracto_diario_acreditacion_banco');
    }
}
