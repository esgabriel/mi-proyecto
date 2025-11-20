<?php
namespace App\Helpers\Emails;

use App\Models\Admin\EmailCampaign;
use App\Models\Admin\EmailCampaignEmail;
use App\Models\Admin\EmailCampaignEmailData;
use App\Models\Admin\LogEmails;

class ProcessEmailCampaignEnqueueService {

    protected $email_campaign_id_email;

    public function __construct($email_campaign_id_email) {
        $this->email_campaign_id_email = $email_campaign_id_email;
    }

    function build() {
        $email_campaign_email = EmailCampaignEmail::find($this->email_campaign_id_email);
        $log_campaign = array(
            'lead_id' => $email_campaign_email->lead_id,
            'email_campaign_id' => $email_campaign_email->email_campaign_id,
            'message' => 'Process enqueue email',
            'type' => 'job-process',
            'status' => '0',
            'error' => '',
            'message_id' => $email_campaign_email->uuid,
        );


        try {
            $email_data = json_decode( $email_campaign_email->email_detail, true);
            try{
                //Enqueue message
                $mailgun_service = new MailgunEmailService($email_campaign_email->email_campaign->company_id);
                $mailgun_service->send_email($email_data);
                //Set event send status
                EmailCampaignEmailData::create( array(
                    'email_campaign_email_id' => $this->email_campaign_id_email,
                    'message_id' => $email_campaign_email->uuid,
                    'recipient' => $email_data['to'],
                    'event'=> 'send',
                ));
                EmailCampaignEmail::where('id', $email_campaign_email->id)->update(['status' => 'send']);
                $log_campaign['message'] =  'Send message success';
                $log_campaign['status']  = 3;

            }catch (\Exception $e) {
                EmailCampaignEmail::where('id', $email_campaign_email->id)->update(['status'=> 'fail']);
                $error = array(
                    'line' => $e->getLine(),
                    'code' => $e->getCode(),
                    'file' => $e->getFile(),
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                );

                $log_campaign['error']   =  json_encode($error);
                $log_campaign['message'] =  'Fail process enqueue email';
                $log_campaign['status']  = 2;
            }

        } catch (\Exception $e) {
            $error = array(
                'line' => $e->getLine(),
                'code' => $e->getCode(),
                'file' => $e->getFile(),
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            );

            $log_campaign['error']   =  json_encode($error);
            $log_campaign['message'] =  'Fail process enqueue email';
            $log_campaign['status']  = 2;
        }

        return LogEmails::create( $log_campaign );

    }


}
