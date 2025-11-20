<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDatasourceImportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('datasource_imports', function (Blueprint $table) {
            $table->id();
            $table->string('file_name')->nullable();
            $table->string('fields_details')->nullable();
            $table->longText('preview_data')->nullable();
            $table->integer('status')->default(0)->comment('0) draft, 1)enqueue, 2)processed, 3) Error');
            $table->unsignedBigInteger('data_source_id');
            $table->unsignedBigInteger('company_id');
            $table->longText('info')->nullable();
            $table->timestamps();

            $table->foreign('data_source_id')->references('id')->on('data_sources');
            $table->foreign('company_id')->references('id')->on('companies');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('datasource_imports');
    }
}
