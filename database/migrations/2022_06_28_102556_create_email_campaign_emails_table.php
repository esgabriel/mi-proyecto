<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmailCampaignEmailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('email_campaign_emails', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');
            $table->unsignedBigInteger('email_campaign_id');
            $table->unsignedBigInteger('lead_id');
            $table->dateTime('date_time_send')->useCurrent();
            $table->longText('email_detail')->nullable()->comment('Email content on json format');
            $table->string('status')->default(1)->comment('Status for enqueue process 1) Wait, 2)enqueue [add to job send]  3)send, 4)error');
            $table->timestamps();

            $table->foreign('email_campaign_id')->references('id')->on('email_campaigns');
            $table->foreign('lead_id')->references('id')->on('leads');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('email_campaign_emails');
    }
}
