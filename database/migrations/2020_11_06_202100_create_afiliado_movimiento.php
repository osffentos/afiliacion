<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAfiliadoMovimiento extends Migration
{
    public function up()
    {
        Schema::create('afiliado_movimiento', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('movimiento_id');
            $table->unsignedBigInteger('afiliado_id')->nullable();
            $table->unsignedBigInteger('titular_id')->nullable();

            $table->smallInteger('sub_id')->nullable();
            $table->unsignedBigInteger('item_table')->nullable();
            $table->unsignedBigInteger('item_id')->nullable();
            $table->string('status',100)->nullable();
            $table->string('tipo',100)->nullable();

            $table->string('obra_social_code',6)->nullable();
            $table->string('cuit_empleador',11)->nullable();
            $table->string('cuil_titular',11)->nullable();
            $table->string('tipo_parentesco_code',2)->nullable();
            $table->string('cuil',11)->nullable();
            $table->string('tipo_documento_code',2)->nullable();
            $table->string('numero_documento',8)->nullable();
            $table->string('apellido_nombre')->nullable();
            $table->string('tipo_sexo_code',1)->nullable();
            $table->string('estado_civil_code', 2)->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->string('nacionalidad_code', 3)->nullable();
            $table->string('calle',100)->nullable();
            $table->string('numero_puerta', 5)->nullable();
            $table->string('piso', 4)->nullable();
            $table->string('departamento',4)->nullable();
            $table->string('localidad',100)->nullable();
            $table->string('codigo_postal',8)->nullable();
            $table->string('provincia_code',2)->nullable();
            $table->string('tipo_domicilio_code',2)->nullable();
            $table->string('telefono',100)->nullable();
            $table->string('telefono_celular',100)->nullable();
            $table->string('correo',100)->nullable();
            $table->string('tipo_situacion_code',2)->nullable();
            $table->string('tipo_incapacidad_code',2)->nullable();
            $table->string('tipo_beneficiario_code',2)->nullable();

            $table->string('filial_code',4)->nullable();
            $table->string('grupo_code',4)->nullable();
            $table->string('sub_grupo_code',4)->nullable();
            $table->boolean('prejubilado')->nullable();
            $table->boolean('fallecido')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('movimiento_id')->references('id')->on('movimiento');
            $table->foreign('afiliado_id')->references('id')->on('afiliado');

            $table->foreign('obra_social_code')->references('codigo')->on('obra_social');
            $table->foreign('tipo_parentesco_code')->references('codigo')->on('tipo_parentesco');
            $table->foreign('tipo_documento_code')->references('codigo')->on('tipo_documento');
            $table->foreign('tipo_sexo_code')->references('codigo')->on('tipo_sexo');
            $table->foreign('estado_civil_code')->references('codigo')->on('estado_civil');
            $table->foreign('nacionalidad_code')->references('codigo')->on('nacionalidad');
            $table->foreign('provincia_code')->references('codigo')->on('provincia');
            $table->foreign('tipo_domicilio_code')->references('codigo')->on('tipo_domicilio');
            $table->foreign('tipo_situacion_code')->references('codigo')->on('tipo_situacion');
            $table->foreign('tipo_incapacidad_code')->references('codigo')->on('tipo_incapacidad');
            $table->foreign('tipo_beneficiario_code')->references('codigo')->on('tipo_beneficiario');

            $table->foreign('filial_code')->references('codigo')->on('filial');
            $table->foreign('grupo_code')->references('codigo')->on('grupo');
            $table->foreign('sub_grupo_code')->references('codigo')->on('sub_grupo');
        });
    }

    public function down()
    {
        Schema::dropIfExists('afiliado_movimiento');
    }
}

