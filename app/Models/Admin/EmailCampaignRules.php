<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailCampaignRules extends Model
{
    use HasFactory;

    protected $fillable = [
        'type_rule',
        'field_id',
        'condition',
        'value',
        'meta_rules',
        'data_source_id',
        'email_campaign_id'
    ];

    public function email_campaign(){
        return $this->belongsTo(EmailCampaign::class);
    }

    public function data_source(){
        return $this->belongsTo(DataSource::class);
    }

}
