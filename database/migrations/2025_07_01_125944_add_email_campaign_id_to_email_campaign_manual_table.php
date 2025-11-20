<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEmailCampaignIdToEmailCampaignManualTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('email_campaign_manual', function (Blueprint $table) {
            $table->unsignedBigInteger('email_campaign_id')->nullable()->after('company_id');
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
        Schema::table('email_campaign_manual', function (Blueprint $table) {
            $table->dropForeign(['email_campaign_id']);
            $table->dropColumn('email_campaign_id');
        });
    }
}
