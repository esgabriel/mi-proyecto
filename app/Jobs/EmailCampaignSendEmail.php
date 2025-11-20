<?php

namespace App\Jobs;

use App\Helpers\Emails\MailgunServiceForQueue;
use App\Helpers\Emails\ProcessEmailCampaignEnqueueService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class EmailCampaignSendEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $email_campaign_id_email;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct( $email_campaign_id_email ) {
        $this->email_campaign_id_email = $email_campaign_id_email;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle() {
       $email_enqueue_service = new  ProcessEmailCampaignEnqueueService($this->email_campaign_id_email);
       $email_enqueue_service->build();
    }
}
