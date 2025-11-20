<?php

namespace App\Helpers;

use App\Helpers\Leads\LeadsFields;
use App\Models\Admin\InputField;

class CustomFieldService {

    /**
     * Return input file data related, if is custom will search into database, if is lead_ return the static data related
     * @param string $field_id  id in string of the field id
     * @param integer $company_id Company id to search field
     * @return array|bool with field value
    **/
    public static function get_input_field_detail( int $company_id, string $field_id ) {

        if('created_at' === $field_id) {
            return array(
                'name'=>'created',
                'id_field'=>'created_at',
                'label'=>'Creación',
                'type'=>'date',
                'options'=>'',
            );
        }
        if ( strpos( $field_id, 'lead_' ) !== false ) { //is lead field
            return LeadsFields::get_field_data($field_id);
        }

        $custom_field = InputField::where('id_field','=',$field_id)->where('company_id',$company_id)->first();
        if( $custom_field ) {
            return $custom_field;
        }

        return false;

    }

}
