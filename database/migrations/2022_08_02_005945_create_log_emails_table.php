<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLogEmailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_emails', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lead_id')->nullable();
            $table->unsignedBigInteger('data_source_register_id')->nullable();
            $table->unsignedBigInteger('data_source_id')->nullable();
            $table->unsignedBigInteger('email_campaign_id')->nullable();
            $table->string('message')->nullable();
            $table->string('type')->nullable();
            $table->integer('status')->nullable();
            $table->longText('error')->nullable();
            $table->string('message_id')->nullable();
            $table->timestamps();

            $table->foreign('data_source_id')->references('id')->on('data_sources');
            $table->foreign('lead_id')->references('id')->on('leads');
            $table->foreign('data_source_register_id')->references('id')->on('data_source_registers');
            $table->foreign('email_campaign_id')->references('id')->on('email_campaigns');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('log_emails');
    }
}
