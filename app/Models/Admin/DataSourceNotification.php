<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataSourceNotification extends Model
{
    use HasFactory;
    protected $appends = array('StrRules');
    protected $fillable = [
        'name',
        'rules',
        'email',
        'data_source_id'
    ];

    public function dataSource() {
        return $this->belongsTo( DataSource::class );
    }

    public function getStrRulesAttribute(){
        return json_decode($this->attributes['rules']);
    }
}
