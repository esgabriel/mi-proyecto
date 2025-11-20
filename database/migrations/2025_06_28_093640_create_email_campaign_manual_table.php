<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmailCampaignManualTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       Schema::create('email_campaign_manual', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->string('nombre')->nullable(); 
            $table->integer('sent')->nullable();               
            $table->integer('delivered')->nullable();           
            $table->integer('bounced')->nullable();             
            $table->integer('unique_opens')->nullable();         
            $table->integer('unique_clicks')->nullable();        
            $table->integer('replied')->nullable();             
            $table->integer('unsubscribed')->nullable();         
            $table->integer('total_clicks')->nullable();        
            $table->integer('total_opens')->nullable();          
            $table->integer('not_opened')->nullable();           
            $table->integer('spam')->nullable();                 
            $table->integer('pc')->nullable();                  
            $table->integer('mobile')->nullable();               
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
        Schema::dropIfExists('email_campaign_manual');
    }
}
