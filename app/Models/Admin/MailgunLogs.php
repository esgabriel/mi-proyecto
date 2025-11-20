<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class MailgunLogs extends Model
{
    use HasFactory;

  /*  protected $casts = [
        'status' => 'boolean',
        'mailgun_request' => 'array',
    ];*/

    protected $appends = array('JsonRequest');



    protected $fillable = [
        'status',
        'detail_error',
        'mailgun_request',
    ];

    protected function getJsonRequestAttribute() {
        return json_decode( $this->attributes['mailgun_request'] ,true );
    }

}
