<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLogRegistersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_registers', function (Blueprint $table) {
            $table->id();
             $table->integer('status_code')->nullable(); //0:started, 1:queue, 2:processing, 3:success, 4:fail,
             $table->string('source')->nullable();
             $table->string('status_text')->nullable();
             $table->unsignedBigInteger('data_source_id')->nullable();
             $table->longText('request')->nullable();
             $table->unsignedBigInteger('lead_id')->nullable();
             $table->unsignedBigInteger('data_source_register_id')->nullable();
             $table->longText('error')->nullable();
            $table->timestamps();

            $table->foreign('data_source_id')->references('id')->on('data_sources');
            $table->foreign('lead_id')->references('id')->on('leads');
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
        Schema::dropIfExists('log_registers');
    }
}
