<?php
namespace App\Helpers\Leads;

use App\Models\Admin\InputField;

class InputFieldService {

    public static function get_field( $id_field, $id_company ) {
        $custom_field = InputField::where('company_id','=',$id_company)->where('id_field',$id_field)->first();

        return $custom_field;
    }

}
