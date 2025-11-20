<?php

namespace App\Helpers\Emails;

use App\Models\Admin\Company;

class MailgunEmailService extends MailgunClient {

    protected $domain = '';
    protected $key = '';
    public function __construct( $company_id ) {
        $company_credentials = $this->get_company_credentials($company_id);
        $this->domain = $company_credentials->mailgun->domain; //config('services.mailgun.domain');
        $this->key = $company_credentials->mailgun->key;
        parent::__construct( $this->key );
    }

    public function get_company_credentials($company_id) {
        $company_credentials = Company::where('id',$company_id)->first();
        return json_decode($company_credentials->integrations);
    }
    public function send_email(array $params){
        //echo '<br>';
        //echo json_encode($params).'<br>';
        $data_to_send = array(
            'from'      => $params['from'],
            'to'        => $params['to'],
            'subject'   => $params['subject'],
            'html'   => $params['html'],
            'o:tag'   => array('{"message_id":"'.$params['message_id'].'"}')
        );
        if(array_key_exists('reply_to',$params))
            $data_to_send['h:Reply-To'] = $params['reply_to'];

        return $this->send($data_to_send);

    }

    public function send_multiple_email(array $params){
        $data_to_send = array(
            'from'                => $params['from'],
            'to'                  => array($params['to']),
            'subject'             => $params['subject'],
            'html'                => $params['html'],
            'recipient-variables' => json_encode($params['recipient-variables']),
            'o:tag'               => array('{"message_id":"'.$params['message_id'].'"}'),
            //'o:testmode'          => true
        );
        if(array_key_exists('reply_to',$params))
            $data_to_send['h:Reply-To'] = $params['reply_to'];

        return $this->send($data_to_send);
    }

    private function send($params){
        return $this->mgClient->messages()->send($this->domain, $params );
    }
}
