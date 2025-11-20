<?php

namespace App\Models\Admin;

use App\Helpers\Utils;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DatasourceImport extends Model
{
    use HasFactory;

    protected $fillable = [
        'file_name',
        'fields_details',
        'status',
        'data_source_id',
        'company_id',
        'preview_data',
        'datasource_import_id',

    ];
    protected $appends = array(
        'StrStatus'
    );

    public function import_registers(){
        return $this->hasMany(DatasourceImportRegisters::class);
    }
    public function import_success(){
        return $this->hasMany(DatasourceImportRegisters::class)->where('status_code','=', 3);
    }
    public function import_fail(){
        return $this->hasMany(DatasourceImportRegisters::class)->where('status_code','=', 4);
    }

    public function getStrStatusAttribute(){
        if( isset( $this->attributes['status'] ) )
            return Utils::get_status_number( $this->attributes['status']);

        return  Utils::get_status_number( 0 );
    }

    const PATH_TO_FILES = '/data_sources/imports/';
}
