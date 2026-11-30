<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAvisoInternacion extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('aviso_internacion', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('created_by_user_id');
            $table->unsignedBigInteger('afiliado_id')->nullable();

            $table->string('afiliado_numero_documento',100);
            $table->timestamp('fecha_mail');
            $table->timestamp('fecha_internacion');
            $table->text('detalle')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('created_by_user_id')->references('id')->on('users');
            $table->foreign('afiliado_id')->references('id')->on('afiliado');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('aviso_interacion');
    }
}
