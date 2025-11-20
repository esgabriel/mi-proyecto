<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Models\Admin\EmailCampaignEmail;
use App\Models\Admin\EmailCampaignEmailData;
use App\Models\Admin\MailgunLogs;
use Illuminate\Http\Request;

class MailgunController extends Controller{

    public function process_request(Request $request){
        $request = $request->input();
        $log = array(
            'status' => 'init' ,
            'mailgun_request' => json_encode($request),
        );

        try{
            $data_mailgun = $request['event-data'];
            $x_mailgun_tag = null;
            if(isset($data_mailgun['X-Mailgun-Tag'])){
                $x_mailgun_tag = $data_mailgun['X-Mailgun-Tag'];
            }elseif(isset($data_mailgun['tags'])){
                $x_mailgun_tag = $data_mailgun['tags'];
            }

            if($x_mailgun_tag != null){
                //Add to Black list
                if(isset($data_mailgun['severity'])) {
                    $data_mailgun['event'] = $data_mailgun['event'] . '_' . $data_mailgun['severity'];
                    try{
                        if ($data_mailgun['event'] === 'failed_permanent') { //if is failed_permanent the contact adding to black list
                            DB::collection('email_black_lists')->insert(array(
                                'email' => $data_mailgun['recipient'],
                                'event' => 'failed_permanent',
                                'data'=>$data_mailgun
                            ));
                        }
                    }catch (\Exception $e){
                        DB::collection('email_black_lists')->insert(array(
                                'error' => $e->getMessage(),
                                'line'=>$e->getLine(),
                            'data'=>$data_mailgun
                        ));

                    }
                }

                $tags_mailgun    = json_decode($x_mailgun_tag[0], true);
                $message_id      = $tags_mailgun['message_id'];

                //Search email related
                $email = EmailCampaignEmail::where('uuid','=',$message_id)->first();
                //Storage event on email_data
                if( $email ){
                    $event_data = array(
                        'email_campaign_email_id' => $email->id,
                        'message_id' => $message_id,
                        'recipient' => $data_mailgun['recipient'] ,
                        'event'=> $data_mailgun['event'],
                        'client_info' => (isset($data_mailgun['client-info'])) ? json_encode($data_mailgun['client-info']):null ,
                        'geolocation' => (isset($data_mailgun['geolocation'])) ? json_encode($data_mailgun['geolocation']):null
                    );
                    EmailCampaignEmailData::create( $event_data );
                    $log['status'] = 'success';
                } else {
                    $log['status'] = 'no_email_found';
                }
//                return $message_id;

            } else{
                $log['status']  = 'undefined';
            }



        }catch ( \Exception $e){
            $log['status']  = 'Error';
            $log['detail_error']=  json_encode( array(
                'line'    => $e->getLine(),
                'code'    => $e->getCode(),
                'file'    => $e->getFile(),
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ));
        }

        $mailgun_log = MailgunLogs::create( $log );

        return response()->json($mailgun_log);

    }

}
