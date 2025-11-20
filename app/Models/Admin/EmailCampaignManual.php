<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class EmailCampaignManual extends Model
{
    use HasFactory;

    protected $table = 'email_campaign_manual'; 

    protected $fillable = [
        'company_id',
        'date',
        'email_campaign_id',
        'nombre',
        'sent',
        'delivered',
        'bounced',
        'unique_opens',
        'unique_clicks',
        'replied',
        'unsubscribed',
        'total_clicks',
        'total_opens',
        'not_opened',
        'spam',
        'pc',
        'mobile',
    ];

    // Relación con Company
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function campaign()
    {
        return $this->belongsTo(EmailCampaign::class, 'email_campaign_id');
    }


}
