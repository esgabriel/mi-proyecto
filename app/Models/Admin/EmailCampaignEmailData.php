<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailCampaignEmailData extends Model
{
    use HasFactory;

    protected $fillable = [
        'email_campaign_email_id',
        'message_id',
        'recipient',
        'event',
        'client_info',
        'geolocation',
    ];
}
