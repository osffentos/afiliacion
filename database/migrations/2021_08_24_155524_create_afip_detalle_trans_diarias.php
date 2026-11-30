<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAfipDetalleTransDiarias extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('afip_detalle_trans_diarias', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('file_id');

            $table->string('ORGAN',4);
            $table->string('CODCONC',3);
            $table->float('IMPORTE',15,2);
            $table->string('INDDBCR',1);
            $table->date('FECPROC',10);
            $table->date('FECREC',10);
            $table->string('CUITCONT',11);
            $table->date('PERIODO',4);
            $table->string('ID_TRANSFER',15);
            $table->string('CUITAPO',11);
            $table->string('BANCO',3);
            $table->string('CODSUC',3);
            $table->string('ZONA',2);
            $table->string('USOFUTURO1',2);
            $table->string('USOFUTURO2',1);
            $table->string('USOFUTURO3',1);
            $table->string('USOFUTURO4',2);
            $table->string('TIPOPAGO',1);
            $table->string('MARCAPR',1);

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
        Schema::dropIfExists('afip_detalle_trans_diarias');
    }
}
