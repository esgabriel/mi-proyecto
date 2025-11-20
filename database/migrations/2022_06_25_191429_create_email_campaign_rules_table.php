<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmailCampaignRulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('email_campaign_rules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('email_campaign_id');
            $table->unsignedBigInteger('data_source_id');
            $table->string('type_rule')->comment('1) Cumpleaños, 2) Primera Visita, 3) Última visita, 4)Pregunta');
            $table->string('field_id')->nullable();
            $table->string('condition')->nullable();
            $table->string('value')->nullable();
            $table->string('meta_rules')->nullable();
            $table->foreign('data_source_id')->references('id')->on('data_sources');
            $table->foreign('email_campaign_id')->references('id')->on('email_campaigns');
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
        Schema::dropIfExists('email_campaign_rules');
    }
}
