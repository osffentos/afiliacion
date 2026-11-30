<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterAfiliado extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('afiliado', function (Blueprint $table) {
            $table->unsignedBigInteger('id_plan_superador')->nullable()->after('id');

            $table->foreign('id_plan_superador')
                  ->references('id')
                  ->on('plan_superador');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('afiliado', function (Blueprint $table) {
            $table->dropForeign(['id_plan_superador']);
            $table->dropColumn('id_plan_superador');
        });
    }
}
