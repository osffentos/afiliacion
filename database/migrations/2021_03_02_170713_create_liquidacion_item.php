<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLiquidacionItem extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('liquidacion_item', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('liquidacion_id');
            $table->string('item_table',100);
            $table->unsignedBigInteger('item_id');
            
            $table->boolean('checked_contaduria')->default(FALSE);

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('liquidacion_id')->references('id')->on('liquidacion');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('liquidacion_item');
    }
}
