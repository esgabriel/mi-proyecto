<?php

namespace App\Helpers\Emails;
use App\Helpers\CustomFieldService;
use App\Helpers\Leads\LeadService;
use App\Models\Admin\EmailCampaign;
use App\Models\Admin\LogEmails;

class EmailTriggersServices {

    /**
     * Get all triggers rules group by campaign
     * @param string $data_source_id Data source id
     * @return array Data rules with campaign enabled.
     */
    public static function get_campaigs_and_rules( string $data_source_id ) {
        return EmailCampaign::whereHas('rules', function($query) use($data_source_id) {
            $query->where('data_source_id','=',$data_source_id);
        })->with(['rules'])->where('status','=','enable')->get();
    }

    public static function process_triggers( $company_id, $data_source_id,$lead, $register_id, $lead_responses = array()){
        $campaigns = self::get_campaigs_and_rules($data_source_id);
        if ( count($campaigns) > 0 ) {
            foreach ($campaigns as $campaign) {
                $log_campaign = array(
                    'data_source_id' => $data_source_id,
                    'lead_id' => $lead->id,
                    'data_source_register_id' => $register_id,
                    'campaign_id' => $campaign->id,
                    'message' => 'Starting process... ',
                    'type' => 'trigger',
                    'status' => '0',
                    'error' => '',
                    'message_id' => ''
                );
                try {
                    //analyze each campaign and their rules
                    if (self::execute_rules($company_id, $campaign->rules, $data_source_id, $lead->id, $lead_responses)) {
                        //echo '<h1>===== CAMPAIGN TO SEND =====</h1> ' . '<h3>Campaign: ' . $campaign->name . '</h3>';

                        //Campaign programmatically
                        if ($campaign->when_send === 'hours') {
                            $result = EmailServiceEnqueueHours::create_job('trigger', $campaign, $lead, $lead_responses );
                            // Run job each minute
                        }
                        if ($campaign->when_send === 'days') {
                            $result = EmailServiceEnqueueDays::create_job('trigger', $campaign, $lead, $lead_responses );
                            //run job each day
                        }
                        if ($campaign->when_send === 'now') {
                            $result = EmailServiceEnqueue::create_job('trigger', $campaign, $lead, $lead_responses );
                            //$result_process = EmailService::prepare_and_send_email($campaign, $lead_responses, $lead); Sen email in real time
                            //add email to enqueue
                        }

                       /* if( $result_process['status'] === 3 ) {
                            $log_campaign['message'] =  'Process success';

                        } else {
                            $log_campaign['error'] = $result_process['error'];
                        }
                        $log_campaign['status']  = $result_process['status'];
                        $log_campaign['message_id'] = $result_process['message_id'];
                        LogEmails::create( $log_campaign );*/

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
                    $log_campaign['message'] =  'Fail process on create enqueue';
                    $log_campaign['status']  = 2;
                    LogEmails::create( $log_campaign );
                }
            }
        }
    }

    static function execute_rules($company_id, $campaigns_rules, $data_source_id, $lead_id, $lead_responses ) {
        $validate_rule = false;
        foreach ($campaigns_rules as $campaign_rule ) {
            /*echo '<br>=========== EMAIL CAMPAIGN ===============<br>';
            echo json_encode($campaign_rule);*/
            //If rule is type question, the value will be integer

            switch ($campaign_rule['type_rule']) {
                case 'question':
                    //Check if the response has the rule question
                    if ( isset( $lead_responses[ $campaign_rule['field_id'] ] ) ) {
                        $type_data_values = 'string'; //Set type value to compare
                        $field_data = CustomFieldService::get_input_field_detail($company_id, $campaign_rule['field_id']);
                        if( $field_data !== false ) { //Execute only if field exist
                            if(in_array($field_data['type'],['integer', 'rating'])){
                                $type_data_values = 'integer';
                            }elseif($field_data['type'] === 'date') {
                                $type_data_values = 'date';
                            }
                        }
                        /*echo '<p> ';
                        echo "Question id: ${field_data['id_field']} <br>";
                        echo "Type value to compare: ${type_data_values} <br>";
                        echo "Question: " . $lead_responses[ $campaign_rule['field_id'] ];
                        echo '</p>';*/
                        $validate_rule = self::get_conditional_( $lead_responses[ $campaign_rule['field_id'] ] ,$campaign_rule, $type_data_values );
                    }
                break;
                case 'frequency':
                    $current_frequency = LeadService::get_frequency_by_event( $data_source_id, $lead_id );
                    /*echo '<p> ';
                    echo "Frequency rule: ${campaign_rule['value']} <br>";
                    echo "Current frequency: ${current_frequency} <br>";
                    echo '</p>';*/
                    $validate_rule = self::get_conditional_($current_frequency,$campaign_rule,'integer');
                    break;
                case 'frequency_time':
                    $meta_rules        = json_decode($campaign_rule['meta_rules'], true ); //Get meta values node
                    $current_frequency = self::get_frequency_time( intval($meta_rules['time']), $lead_id, $data_source_id );
                    $validate_rule     = self::get_conditional_( $current_frequency ,$campaign_rule,'integer');

                 break;
                case 'frequency_recurrent':
                    $current_frequency = LeadService::get_frequency_by_event( $data_source_id, $lead_id );
                    $validate_rule = self::is_frecuent($current_frequency, $campaign_rule);
                    break;
               case 'frequency_recurrent_time':
                   $meta_rules        = json_decode($campaign_rule['meta_rules'], true ); //Get meta values node
                   $current_frequency = self::get_frequency_time( intval($meta_rules['time']), $lead_id, $data_source_id );
                   $validate_rule     = self::is_frecuent($current_frequency, $campaign_rule);
                break;
                default:

                break;
            }

            if( $validate_rule === false ){ //if some rule result false, so the process is break
                return false;
                break;
            }

        }

        return $validate_rule;
    }

    static function get_frequency_time( $days_back, $lead_id, $data_source_id ) {
        $date_end   = date('Y-m-d');
        $date_start = date('Y-m-d', strtotime('-'.$days_back.' day',strtotime($date_end)));
        return LeadService::get_frequency_by_event_between_time( $data_source_id, $lead_id, $date_start, $date_end  );
    }

    private static function is_frecuent($frequency, $rule): bool {
        $ret_ = false;
        if(($frequency % $rule['value']) === 0) {
            $ret_ = true;
            if(isset($rule['start']))
                $ret_ = $frequency >= $rule['start'];
            if (isset($rule['end']))
                $ret_ = $frequency <= $rule['end'];
        }

        return $ret_;
    }

    /**
     * @param string $value  register value to compare
     * @param array|object $rule  rule tu compare
     * @param string|int $type  Data type to compare
     * @return boolean
     * */
    public static function get_conditional_(string $value, $rule,  $type): bool
    {
        $rule_value = $rule['value'];
        if($type === 'integer'){
            $value      = intval($value);
            $rule_value = intval($rule['value']);
        } elseif ($type === 'date') {
            $value      = strtotime(date('Y-m-d',$value->sec));
            $rule_value = strtotime($rule['value']." 00:00:00");
        }

        if ( is_bool( $value ) ) {
            if( $value === true ){
                $value = 'Si';
            } else {
                $value = 'No';
            }
        }

        //echo '<p>Valor registro: '.json_encode($value).' Valor de regla: '.json_encode($rule_value).'</p>';

        $__ret = false;
        switch ($rule['condition']){
            case 'equal':
                $__ret = $value == $rule_value;
                break;
            case 'menor':
                $__ret = $value < $rule_value;
                break;
            case 'mayor':
                $__ret = $value > $rule_value;
                break;
            case 'different':
                $__ret = $value != $rule_value;
                break;
            case 'in':
                $list_ = explode(',', trim($rule['value']));
                if($type === 1){
                    $list_ = array_map('intval',$list_);
                }elseif($type === 2){
                    $list_ = array_map('strtotime',$list_);
                }
                $__ret = in_array($value,$list_);
                break;
            case 'between':
                $list_ = explode(',', trim($rule['value']));
                if($type === 1){
                    $start  = intval($list_[0]);
                    $end    = intval($list_[1]);
                }elseif ($type === 2){
                    $start = strtotime($list_[0]." 00:00:00");
                    $end   = strtotime($list_[1]." 23:59:59");
                }
                $__ret = ($value >= $start) && ($value <= $end);
                break;
            case 'contain':
                $list_ = explode(',', trim($rule['value']));//recibe los parametros separados por ,
                foreach ($list_ as $word_){
                    if(strripos($value,$word_) !== false ) {
                        $__ret = true;
                        break;
                    }
                }
                break;
        }

        return $__ret;
    }

}
