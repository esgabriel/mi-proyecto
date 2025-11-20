<?php

namespace App\Helpers\Leads;

use App\Models\Admin\Company;
use App\Models\Admin\InputField;

class LeadsFields {

    const LEADS_FIELDS = array(
        'lead_email' => array(
            'name'=>'email',
            'id_field'=>'lead_email',
            'label'=>'Email',
            'type'=>'Email',
            'options'=>''
        ),
        'lead_phone' => array(
            'name'=>'Teléfono',
            'id_field'=>'lead_phone',
            'label'=>'',
            'type'=>'text',
            'options'=>'',
        ),
        'lead_name' => array(
            'name'=>'Nombre',
            'id_field'=>'lead_name',
            'label'=>'Nombre',
            'type'=>'text',
            'options'=>'',
        ),
        'lead_last_name' => array(
            'name'=>'Apellido',
            'id_field'=>'lead_last_name',
            'label'=>'Apellido',
            'type'=>'text',
            'options'=>'',
        ),
        'lead_birthday' => array(
            'name'=>'Cumpleaños',
            'id_field'=>'lead_birthday',
            'label'=>'Cumpleaños',
            'type'=>'date',
            'options'=>'',
        ),
        'lead_city' => array(
            'name'=>'Ciudad',
            'id_field'=>'lead_city',
            'label'=>'Cuidad',
            'type'=>'text',
            'options'=>'',
        ),
        'lead_state' => array(
            'name'=>'Estado',
            'id_field'=>'lead_state',
            'label'=>'Estado',
            'type'=>'text',
            'options'=>'',
        ),
        'lead_country' => array(
            'name'=>'PaisCompañia',
            'id_field'=>'lead_country',
            'label'=>'PaisCompañia',
            'type'=>'text',
            'options'=>'',
        ),
        'lead_company_id' => array(
            'name'=>'Compañia',
            'id_field'=>'lead_company_id',
            'label'=>'Compañia',
            'type'=>'text',
            'options'=>'',
        ),
        'lead_mac' => array(
            'name'=>'MAC',
            'id_field'=>'lead_mac',
            'label'=>'MAC',
            'type'=>'text',
            'options'=>'',
        ),
        'lead_gender' => array(
            'name'=>'Genero',
            'id_field'=>'lead_gender',
            'label'=>'Genero',
            'type'=>'text',
            'options'=>'',
        ),
        'lead_postal_code' => array(
            'name'=>'Código Postal',
            'id_field'=>'lead_postal_code',
            'label'=>'Código Postal',
            'type'=>'text',
            'options'=>'',
        ),
        'lead_job' => array(
            'name'=>'Empleo',
            'id_field'=>'lead_job',
            'label'=>'Empleo',
            'type'=>'text',
            'options'=>'',
        ),
        'lead_address' => array(
            'name'=>'Dirección',
            'id_field'=>'lead_address',
            'label'=>'Dirección',
            'type'=>'text',
            'options'=>'',
        ),
        'lead_industry' => array(
            'name'=>'Industria',
            'id_field'=>'lead_industry',
            'label'=>'Industria',
            'type'=>'text',
            'options'=>'',
        ),
        'lead_company' => array(
            'name'=>'Compañia',
            'id_field'=>'lead_company',
            'label'=>'Compañia',
            'type'=>'text',
            'options'=>'',
        ),
    );

    /**
     * Return lead field data like custom field
     * @param $id_field
     * @return string[]
     */
    public static function get_field_data( $id_field ) {

        return self::LEADS_FIELDS[$id_field];

    }

    public static function get_all_fields( $id_company ){
        $fields_arr = [];
        $custom_fields = InputField::where('company_id','=',$id_company)->get();
        foreach ( self::LEADS_FIELDS as $lead_field ) {
            $fields_arr[] = $lead_field;
        }

        foreach ( $custom_fields as $custom_field ) {
            $fields_arr[] = $custom_field;
        }

        return $fields_arr;
    }

}
