<?php

namespace App\Models\Admin;

use App\Helpers\FilesUtilsServices;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;
    protected $appends  = array('UrlLogo');

    protected $fillable = [
        'name',
        'logo',
        'address',
        'city',
        'state',
        'zip_code',
        'brand_id',
        'company_id',
    ];

    public function company() {
        return $this->belongsToOne( Company::class );
    }

    public function brand() {
        return $this->belongsTo( Brand::class );
    }

    public function getUrlLogoAttribute(){ //Add logo url attribute
        return FilesUtilsServices::s3_generate_uri ($this->attributes['logo'] );
    }
}
