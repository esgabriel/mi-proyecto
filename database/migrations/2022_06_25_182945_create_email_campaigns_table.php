<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmailCampaignsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('email_campaigns', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');
            $table->string('name');
            $table->string('status')->comment(' Enable,  Disable, Send, Scheduled, Draft');
            $table->integer('type_campaign')->comment(' Define where list this 1) Programado, 2) Automatico, 3) Trigger');
            $table->string('when_send')->comment('now, days, hours')->default('now');
            $table->string('when_send_meta')->nullable()->comment('Json format send before: n days or minutes');
            $table->longText('email_content')->nullable()->comment('Json with email structure, HTML, FROM, TO, SUBJECT, PREVIEW');
            $table->dateTime('schedule')->nullable()->comment('Date time for schedule send ( only or Schedule types)');
            $table->unsignedBigInteger('company_id');
            $table->foreign('company_id')->references('id')->on('companies');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('email_campaigns');
    }
}
