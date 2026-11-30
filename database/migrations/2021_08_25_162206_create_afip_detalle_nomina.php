<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAfipDetalleNomina extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('afip_detalle_nomina', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('file_id');

            $table->string('CODOSOC',6);
            $table->date('PERIODO',4);
            $table->string('CUIT',11);
            $table->string('CUIL',11);
            $table->float('REMOSIMP');
            $table->float('IMPOSAD',8);
            $table->string('ZONA',2);
            $table->string('GRPFAM',2);
            $table->string('NOGRPFAM',2);
            $table->string('SECOBLIG',3);
            $table->string('CONDCUIL',2);
            $table->string('SITCUIL',2);
            $table->string('ACTIVDES',3);
            $table->string('MODALIDAD',3);
            $table->string('CODSINI',2);
            $table->float('APADIOS',8);
            $table->string('VERSION',2);
            $table->float('REM5',11);
            $table->string('ESPOSA',1);
            $table->float('EXCOSAPO',12);
            $table->string('INDRET',1);
            $table->string('INDEXCCON',1);
            $table->date('FECPRESENT',10);
            $table->date('FECPROC',10);
            $table->string('ORIGRECT',1);
            $table->string('FILLER',34);
            $table->float('REMCONT',11);
            $table->string('RELEASE_VER',2);
            $table->string('USOFUT',23);

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('file_id')->references('id')->on('afip');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('afip_detalle_nomina');
    }
}
