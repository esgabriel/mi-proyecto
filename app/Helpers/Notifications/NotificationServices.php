<?php

namespace App\Helpers\Notifications;

use App\Helpers\CustomFieldService;
use App\Helpers\Emails\EmailTriggersServices;
use App\Models\Admin\DataSourceNotification;
use Illuminate\Support\Facades\Mail;

class NotificationServices {

    public static function process( $company_id, $data_source_id, $lead_responses, $data_source_name ) {
        //Get notifications related
        $notifications = DataSourceNotification::where('data_source_id','=',$data_source_id)->get();
        foreach ( $notifications as $notification ) {
            try {
                 self::execute_rules( $company_id, $notification, $lead_responses, $data_source_name );
            } catch ( \Exception $e ) {

            }
        }
    }

    private static function send_email( $notification, $lead_responses, $data_source_name ) {
        $objEmail = json_decode( $notification, true);
        try {

            Mail::send("Notifications.new_register", ['data'=>$lead_responses, 'data_source_name'=>$data_source_name],
                function ($m) use ($objEmail ) {
                    $m->from('postmaster@loyaltyprofit.com', "QUAXAR CUSTOMER HANGAR");
                    $m->to($objEmail['to'])->subject($objEmail['subject']);
                });

        }catch (\Exception $e) {

        }
    }

    static function execute_rules( $company_id, $notification, $lead_responses, $data_source_name ) {
        $rules = json_decode( $notification->rules, true);
        foreach ( $rules as $rule ) {
            switch ( $rule['type'] ) {
                case 'question':
                    if ( isset( $lead_responses[ $rule['question'] ] ) ) {
                        $type_data_values = 'string';
                        $field_data = CustomFieldService::get_input_field_detail($company_id, $rule['question']);
                        if ($field_data !== false) { //Execute only if field exist
                            if (in_array($field_data['type'], ['integer', 'rating'])) {
                                $type_data_values = 'integer';
                            } elseif ($field_data['type'] === 'date') {
                                $type_data_values = 'date';
                            }
                        }
                        /*echo '<p> ';
                        echo "Question id: ${field_data['id_field']} <br>";
                        echo "Type value to compare: ${type_data_values} <br>";
                        echo "Question: " . $lead_responses[ $rule['question'] ];
                        echo '</p>';*/
                        if( EmailTriggersServices::get_conditional_($lead_responses[$rule['question']], $rule, $type_data_values) ) {
                            self::send_email($notification->email, $lead_responses, $data_source_name );
                        }
                    }
                break;

                case 'register':
                    self::send_email($notification->email, $lead_responses, $data_source_name );
                break;

                default:
                break;
            }

        }

    }

}
