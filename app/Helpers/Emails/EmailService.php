<?php

namespace App\Helpers\Emails;

use App\Models\Admin\EmailCampaignEmail;
use App\Models\Admin\EmailCampaignEmailData;

class EmailService {

    public static function prepare_and_send_email( $campaign, $lead, $lead_responses) {
        try{
            $name       = $lead->name;
            $email_data = json_decode( $campaign->email_content, true);
            $id_message = uniqid('',true);

            $convert = array(
                '[[fullName]]' => $name,
                //'[[folio]]'    => $coupon
            );
            $html_str = strtr($email_data['html'], $convert);
            $mailgun = new MailgunEmailService( $campaign->company_id );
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
                'date_time_send' => date('Y-m-d H:i:s'),
                'email_detail' => json_encode($email),
                'status' => 'enqueue',
            ));
            //dispach to enqueue

            try {
                $sendEmail = $mailgun->send_email($email);
                EmailCampaignEmailData::create( array(
                    'email_campaign_email_id' => $email_campaign_email->id,
                    'message_id' => $id_message,
                    'recipient' => $lead->email ,
                    'event'=> 'send',
                ));
                EmailCampaignEmail::where('id', $email_campaign_email->id)->update(['status' => 'send']);
                return array(
                  'status' => 3,
                  'message_id' => $id_message
                );
            } catch (\Exception $e) {
                EmailCampaignEmail::where('id', $email_campaign_email->id)->update(['status'=> 'fail']);
                $error = array(
                    'line' => $e->getLine(),
                    'code' => $e->getCode(),
                    'file' => $e->getFile(),
                    'message' => $e->getMessage()
                );
                return array(
                    'status' => 2,
                    'message_id' => $id_message,
                    'error' => json_encode($error)
                );
            }
        } catch(\Exception $e){
            $error = array(
                'line' => $e->getLine(),
                'code' => $e->getCode(),
                'file' => $e->getFile(),
                'message' => $e->getMessage()
            );
            return array(
                'status' => 2,
                'message_id' => $id_message,
                'error' => json_encode($error)
            );
        }

    }

}
