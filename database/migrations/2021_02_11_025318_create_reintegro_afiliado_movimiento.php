<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReintegroAfiliadoMovimiento extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reintegro_afiliado_movimiento', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('afiliado_id');
            $table->unsignedBigInteger('afiliado_titular_id');
            $table->unsignedBigInteger('movimiento_id');
            $table->unsignedBigInteger('reintegro_afiliado_id')->nullable();

            $table->string('cbu',100);
            $table->string('titular_cuenta',100);
            $table->string('banco',100);
            $table->smallInteger('monto');

            $table->boolean('abonado_sindicato')->defalut(FALSE);
            $table->smallInteger('monto_otorgado');
            $table->smallInteger('mo_scis')->nullable();
            $table->smallInteger('mo_no_autorizado')->nullable();
            $table->smallInteger('mo_20_de_octubre')->nullable();
            $table->smallInteger('mo_prevision_salud')->nullable();
            $table->smallInteger('mo_osffentos')->nullable();
            $table->smallInteger('mo_abonado_sindicato')->nullable();

            $table->string('cp_razon_social_nombre_comercial',100);
            $table->string('cp_cuil_cuit',11);
            $table->date('cp_fecha');
            $table->boolean('cp_ticket');
            $table->boolean('cp_factura');
            $table->string('cp_numero',100);
            $table->string('cp_detalle',100)->nullable();

            $table->dateTime('fecha_solicitud');
            $table->dateTime('fecha_aprobacion');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('movimiento_id')->references('id')->on('movimiento');
            $table->foreign('afiliado_id')->references('id')->on('afiliado');
            $table->foreign('afiliado_titular_id')->references('id')->on('afiliado');
            $table->foreign('reintegro_afiliado_id')->references('id')->on('reintegro_afiliado');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reintegro');
    }
}
