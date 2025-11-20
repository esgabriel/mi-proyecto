<?php

namespace App\Models\Admin;

use App\Helpers\InputFieldsHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InputField extends Model
{
    use HasFactory;
    protected $appends  = array('StrType');
    protected $fillable = [
        'name',
        'id_field',
        'label',
        'type',
        'options',
        'company_id',
    ];

    public function getStrTypeAttribute() {
        return InputFieldsHelper::getInputFieldNameString( $this->attributes['type'] );
    }



}
