<?php

namespace App\Models\Admin;

use App\Helpers\FilesUtilsServices;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;
    protected $appends  = array('UrlLogo');
    protected $fillable = [
        'name',
        'business_name',
        'logo',
        'address',
        'city',
        'state',
        'zip_code',
        'integrations'
    ];
    public function getUrlLogoAttribute(){ //Add logo url attribute
        return FilesUtilsServices::s3_generate_uri ($this->attributes['logo'] );
    }

    public function brands() {
        return $this->hasMany( Brand::class );
    }
    public function InputFields() {
        return $this->hasMany(InputField::class);
    }
    public function DataSources(){
        return $this->hasMany(DataSource::class);
    }
}
