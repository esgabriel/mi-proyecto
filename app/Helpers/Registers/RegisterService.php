<?php

namespace App\Helpers\Registers;

use App\Models\Admin\Lead;

class RegisterService {

    public static function save_or_update_lead( $lead_fields, $company_id, $custom_date = false ) {
        $lead_fields['company_id'] = $company_id;
        //Get email on lead
        if( ! isset( $lead_fields['email'] ) ) {
            $lead_fields['email'] = 'generic@hangar.com';
        }

        if( $custom_date !== false ) {
            $lead_fields['created_at'] = $custom_date;
            $lead_fields['updated_at'] = $custom_date;
        }

        $email = $lead_fields['email'];
        //Find lead with email
        $lead = Lead::where('email','=',$email)->where('company_id','=',$company_id)->first();
        if( !$lead ) {
            return Lead::create($lead_fields);
        }
        $lead->fill( $lead_fields );
        $lead->save();
        return $lead;
    }

    /**
     * Separate response in group: Leads and registers
    **/
    public static function get_responses(array $answers): array {
        $form_answers_processed = array(
            'lead_fields'    => array(),
            'custom_fields'  => array()
        );
        foreach ($answers as $key => $answer) {
            $value_ = '';
            //Getting lead fields
            if( strpos( $key, 'lead_' ) !== false ) {
                $form_answers_processed['lead_fields'][ str_replace('lead_','', $key) ] = $answer;
            } else {
                $form_answers_processed['custom_fields'][$key] = $answer;
            }
        }

        return $form_answers_processed;
    }

}
