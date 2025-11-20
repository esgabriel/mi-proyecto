<?php
namespace App\Helpers\Leads;

use App\Models\Admin\DataSourceRegister;
use App\Models\Admin\Lead;

class LeadService {


    public static function get_frequency_by_event( int $data_source_id, int $lead_id) {
       return DataSourceRegister::where('lead_id','=',$lead_id)
            ->where('data_source_id','=' ,$data_source_id)->count();
    }

    public static function get_frequency_by_event_between_time( int $data_source_id, int $lead_id, string $date_start, string $date_end) {
       return DataSourceRegister::where('data_source_id','=' ,$data_source_id)
           ->where('lead_id', $lead_id)
           ->whereBetween('created_at',[$date_start,$date_end])
           ->count();
    }
}
