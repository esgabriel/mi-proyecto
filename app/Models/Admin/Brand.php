<?php

namespace App\Models\Admin;

use App\Helpers\FilesUtilsServices;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;
    protected $appends  = array('UrlLogo');

    protected $fillable = [
        'name',
        'logo',
        'company_id',
    ];

    public function company() {
        return $this->belongsTo( Company::class );
    }

    public function branches() {
        return $this->hasMany(Company::class);
    }

    public function getUrlLogoAttribute(){ //Add logo url attribute
        return isset( $this->attributes['logo'] ) ? FilesUtilsServices::s3_generate_uri ($this->attributes['logo'] ) : '';
    }
}
