<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDataSourceRegisterDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('data_source_register_details', function (Blueprint $table) {
            $table->unsignedBigInteger('data_source_register_id');
            $table->string('id_field');
            $table->longText('value')->nullable();
            $table->text('meta_data', 254)->nullable();
            $table->foreign('data_source_register_id')->references('id')->on('data_source_registers');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('data_source_register_details');
    }
}
