<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');
            $table->text('email',40)->comment('Email to principal element');
            $table->text('phone', 250)->nullable();
            $table->text('name', 250)->nullable();
            $table->text('last_name', 250)->nullable();
            $table->date('birthday', 250)->nullable();
            $table->text('city', 250)->nullable();
            $table->text('state', 250)->nullable();
            $table->text('country', 250)->nullable();
            $table->string('mac', 30)->nullable();
            $table->string('gender', 30)->nullable();
            $table->string('postal_code',150)->nullable();
            $table->string('job',150)->nullable();
            $table->string('address',250)->nullable();
            $table->string('industry',200)->nullable();
            $table->string('company',200)->nullable();
            $table->unsignedBigInteger('company_id');
            $table->timestamps();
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
        Schema::dropIfExists('leads');
    }
}
