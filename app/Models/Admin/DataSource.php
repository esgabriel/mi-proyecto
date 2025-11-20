<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataSource extends Model
{
    use HasFactory;
    protected $appends = array('StrCreated');
    protected $fillable = [
        'uuid',
        'name',
        'type',
        'wifi_options',
        'company_id',
        'brand_id',
        'branch_id',
        'custom_fields',
        'integrations'
    ];

    public function company() {
        return $this->belongsTo( Company::class );
    }

    public function brand() {
        return $this->belongsTo( Brand::class );
    }

    public function branch() {
        return $this->belongsTo( Branch::class );
    }

    public function registers() {
        return $this->hasMany(DataSourceRegister::class);
    }

    public function getStrCreatedAttribute() {
        $date = date('d/m/Y H:i', strtotime($this->attributes['created_at']));
        return $date ;
    }

    public function notifications() {
        return $this->hasMany(DataSourceNotification::class);
    }

    public function dataSourceRegisters()
    {
        return $this->hasMany(DataSourceRegister::class, 'data_source_id');
    }
}
