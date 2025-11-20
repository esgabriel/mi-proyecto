<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class LogEmails extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_id',
        'data_source_register_id',
        'data_source_id',
        'email_campaign_id',
        'message',
        'type',
        'status',
        'error',
        'message_id',
    ];


    public function data_source(){
        return $this->belongsTo(DataSource::class);
    }

    public function lead(){
        return $this->belongsTo(Lead::class);
    }

   
    protected $appends = array('JsonRequest');

    protected function getJsonRequestAttribute() {
        return json_decode( $this->attributes['error'] ,true );
    }

}
