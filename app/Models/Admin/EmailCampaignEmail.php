<?php

namespace App\Models\Admin;

use App\Helpers\Utils;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailCampaignEmail extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'email_campaign_id',
        'lead_id',
        'date_time_send',
        'email_detail',
        'status',
    ];
    protected $appends = array(
        'StrLastEvent',
        'StrStatus'
    );

    public function lead(){
        return $this->belongsTo(Lead::class );
    }
    public function email_campaign(){
        return $this->belongsTo(EmailCampaign::class);
    }
    public function last_event(){
        return $this->hasMany(EmailCampaignEmailData::class)->orderBy('created_at','desc')->first();
    }

    public function getStrLastEventAttribute(){
        return Utils::get_str_email_event($this->last_event()->event);
    }

    public function getStrStatusAttribute(){
        return Utils::get_str_status_email( $this->attributes['status']);
    }

    public function getCreatedAtAttribute($date) {
        return  date('d/m/Y H:i:s', strtotime($date));
    }

    public function getUpdatedAtAttribute($date) {
        return  date('d/m/Y H:i:s', strtotime($date));
    }
}
