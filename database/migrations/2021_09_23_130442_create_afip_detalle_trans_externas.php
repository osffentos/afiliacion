<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAfipDetalleTransExternas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('afip_detalle_trans_externas', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('file_id');

            $table->string('ORGANISMO',4);
            $table->string('NRO_EXPDTE',9);
            $table->date('FECPROC');
            $table->date('FEC_TRANSF',10);
            $table->string('COD_CLAS',2);
            $table->integer('TOT_EXPDTE')->length(15);
            $table->integer('NRO_CUOTA')->length(4);
            $table->float('IMPORTE',15,2);
            $table->string('IND_DBCR',1);
            $table->date('PERIODO');
            $table->integer('NRO_EXPDTE_ORIGINAL')->length(9);
            $table->string('COD_HOSPIT',9);
            $table->string('REF_EXTERNA',29);
            $table->string('OBSERVAC',50);
            $table->string('JUZGADO',100);
            $table->string('SECRETARIA',50);
            $table->string('AUTOS',1024);
            $table->string('DET_FACTURA',200);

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
        Schema::dropIfExists('afip_detalle_trans_externas');
    }
}
