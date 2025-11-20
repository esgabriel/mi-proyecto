<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmailCampaignEmailDataTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('email_campaign_email_data', function (Blueprint $table) {
            $table->unsignedBigInteger('email_campaign_email_id');
            $table->string('message_id')->nullable();
            $table->string('recipient')->nullable();
            $table->string('event')->nullable();
            $table->longText('client_info')->nullable();
            $table->longText('geolocation')->nullable();
            $table->string('recipient_domain')->nullable();
            $table->timestamps();

            $table->foreign('email_campaign_email_id')->references('id')->on('email_campaign_emails');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('email_campaign_email_data');
    }
}
