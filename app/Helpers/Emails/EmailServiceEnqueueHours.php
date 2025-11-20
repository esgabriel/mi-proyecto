<?php

namespace App\Helpers\Emails;

use App\Jobs\EmailCampaignSendEmail;
use App\Models\Admin\EmailCampaignEmail;
use App\Models\Admin\EmailCampaignEmailData;
use App\Models\Admin\LogEmails;

/**
 * Class created to prepare Email queue to send email
 */

class EmailServiceEnqueueHours {

    /**
     * Construct object using the params
     * @param $campaign //Object with the campaign to send
     * @param $lead //Object with de Lead to send
     * @param $params_fields // Array with fields data to replace into email body
     */

    public static function create_job( $type, $campaign, $lead, $params_fields ) {

        $log_campaign = array(
            'lead_id' => $lead->id,
            'email_campaign_id' => $campaign->id,
            'message' => 'Enqueue email... ',
            'type' => $type,
            'status' => '0',
            'error' => '',
            'message_id' => ''
        );

        try {
            $name       = $campaign->name;
            $email_data = json_decode( $campaign->email_content, true);
            $id_message = uniqid('',true);
            /* Code for replace fields with email body params*/
            $convert = array(
                '[[fullName]]' => $name,
                //'[[folio]]'    => $coupon
            );
            $html_str    = strtr($email_data['html'], $convert);
            $email = array(
                'from'        => $email_data['from_name'].' <'.$email_data['from_email'].'>',
                'to'          => $lead->email,
                'subject'     => $email_data['subject'],
                'html'        => $html_str,
                'message_id'  => $id_message
            );

            if(isset($email_data['reply_to']))
                $email['reply_to'] = $email_data['reply_to'];


            // Create new email register
            $email_campaign_email = EmailCampaignEmail::create(array(
                'uuid' => $id_message,
                'email_campaign_id' => $campaign->id,
                'lead_id' => $lead->id ,
                'date_time_send' => date('Y-m-d H:i:s', strtotime(" +$campaign->when_send_meta hours ")),
                'email_detail' => json_encode($email),
                'status' => 'enqueue',
            ));

            //Create enqueue
            //EmailCampaignSendEmail::dispatch($email_campaign_email->id);
            //Set event send status
            EmailCampaignEmailData::create( array(
                'email_campaign_email_id' => $email_campaign_email->id,
                'message_id' => $email_campaign_email->uuid,
                'recipient' => $lead->email,
                'event'=> 'enqueue',
            ));

            $log_campaign['message'] =  'Enqueue success';
            $log_campaign['status']  = 3;
            $log_campaign['message_id']  = $id_message;

        } catch(\Exception $e){
            $error = array(
                'line' => $e->getLine(),
                'code' => $e->getCode(),
                'file' => $e->getFile(),
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            );

            $log_campaign['error']   =  json_encode($error);
            $log_campaign['message'] =  'Fail process to enqueue email';
            $log_campaign['status']  = 2;
        }

        return LogEmails::create( $log_campaign );
    }

}
