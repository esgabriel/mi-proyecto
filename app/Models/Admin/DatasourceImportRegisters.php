<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class DatasourceImportRegisters extends Model
{
    use HasFactory;
    protected $fillable = [
        'status_code',
        'source',
        'status_text',
        'data_source_id',
        'request',
        'lead_id',
        'data_source_register_id',
        'error',
        'datasource_import_id'
    ];


    protected $appends = array('JsonRequest');



    protected function getJsonRequestAttribute() {
        return json_decode( $this->attributes['error'] ,true );
    }




}
