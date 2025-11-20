<?php

namespace App\Http\Controllers;


use App\Helpers\Emails\EmailService;
use App\Helpers\Emails\EmailServiceEnqueue;
use App\Models\Admin\EmailCampaign;
use App\Models\Admin\Lead;
use Illuminate\Support\Facades\DB;

class EmailJobController extends Controller{

    public function run() {
        //Get emails campaigns
        $email_campaigns = EmailCampaign::with(['rules'])->where('type_campaign', 2)->where('status','=','enable')->get();

        echo '******************************************************** START PROCESS ****************************************************';
        $data_source_ids = [];
        foreach ( $email_campaigns as $email_campaign ){
            echo '<h3> ==> Campaign ' . $email_campaign->name . '</h3>';

            //Get rule
            $rule = json_decode( $email_campaign->meta_rule, true);
            echo json_encode( $rule ) . '<br>';
            //getting  datasource related
            foreach ( $email_campaign->rules as $datasource ) {
                $data_source_ids[] = $datasource->data_source_id;
            }

            //getting type
            $type = $rule['type_rule'];

            //add date range
            $day_to_remove = ( isset( $email_campaign['when_send'] ) ) ?  intval($email_campaign['when_send']) : 0 ;
            $date_to_search = date("Y-m-d",strtotime(date('Y-m-d')." - ${day_to_remove} days"));

            echo '<p> Now: ' . date('Y-m-d') . ' - ' . $day_to_remove . ' Date: <b>' . $date_to_search .'</b></p>';
            echo '<h4>Type rule: '. $type.'</h4>';
            $emails_list = [];
            //Set process to execute
            switch ( $type ) {
                case 'question':
                    $emails_list = $this->get_register_by_question_value( $rule, $data_source_ids, $date_to_search);
                break;
                case 'birthday':
                    $future_day = date("m-d",strtotime(date('Y-m-d')." + ${day_to_remove} days"));
                    echo '<p>FUTURE DAY: '.$future_day.'</p>';
                    $emails_list = $this->get_birthday_registers( $data_source_ids, $future_day);
                    break;
                case 'first-visit':
                    $emails_list = $this->get_visit( $data_source_ids, $date_to_search, 'first-visit');
                    break;
                case 'last-visit':
                    $emails_list = $this->get_visit( $data_source_ids, $date_to_search);
                    break;
                default:
                    break;
            }

            echo json_encode( $emails_list );
            foreach( $emails_list as $email_item ) {
                echo '<p>
                      <b>Name: </b> '.$email_item->name .' <br>
                      <b>Email: </b> '.$email_item->email .' <br>
                </p>';
                //Send email
                $result = EmailServiceEnqueue::create_job('job',$email_campaign,$email_item,array());

                echo '<p>Result job process: ' . json_encode($result) . ' </p>';
            }

        }

    }

    function get_visit($datasource_ids, $date_to_search, $type = 'last_visited') {
        $type_query = ( $type === 'last_visited') ? 'max(data_source_registers.created_at)' : 'min(data_source_registers.created_at)';
        $query = DB::table('data_source_registers')
            ->select(DB::raw("leads.email, max(leads.id) id, max(leads.name) name,  ${type_query} visit " ))
            ->join('leads', 'leads.id', '=', 'data_source_registers.lead_id')
            ->whereIn('data_source_registers.data_source_id', $datasource_ids )
            ->groupBy('email')
            ->havingRaw("DATE_FORMAT(visit,'%Y-%m-%d') = '${date_to_search}'");

        return $query->get();

    }

    function get_birthday_registers($datasource_ids, $future_day){
        $query = DB::table('data_source_registers')
            ->select(DB::raw('leads.email email, max(leads.id) id, max(leads.name) name  ' ))
            ->join('leads', 'leads.id', '=', 'data_source_registers.lead_id')
            ->whereIn('data_source_registers.data_source_id', $datasource_ids )
            ->whereRaw("DATE_FORMAT(leads.birthday,'%m-%d') = '${future_day}'")
            ->groupBy('email');

        return $query->get();


    }
    function get_main_query($datasource_ids, $date_to_search){
        return DB::table('data_source_registers')
            ->select(DB::raw('leads.email, leads.email email, max(leads.id) id, max(leads.name) name ' ))
            ->join('data_source_register_details', 'data_source_register_details.data_source_register_id', '=', 'data_source_registers.id')
            ->join('leads', 'leads.id', '=', 'data_source_registers.lead_id')
            ->whereIn('data_source_registers.data_source_id', $datasource_ids )
            ->whereRaw("DATE_FORMAT(data_source_registers.created_at,'%Y-%m-%d') = '${date_to_search}' ");

    }
    public function get_register_by_question_value( $rule, $datasource_ids, $date_to_search ) {
       // DB::enableQueryLog(); // Enable query log

        $query = $this->get_main_query($datasource_ids, $date_to_search);

        switch ( $rule['condition'] ){
            case 'equal':
                if ( strpos( $rule['field_id'], 'lead_' ) !== false ) {
                    $query->where($rule['field_id'], '=', $rule['value'] );
                } else {
                    $query->where('id_field', '=', $rule['field_id'])->where('value','=',$rule['value']);
                }
                break;
            case 'menor':
                if ( strpos( $rule['field_id'], 'lead_' ) !== false ) {
                    $query->where($rule['field_id'], '<', $rule['value'] );
                } else {
                    $query->where('id_field', '=', $rule['field_id'])->where('value','>',$rule['value']);
                }
                break;
            case 'mayor':
                if ( strpos( $rule['field_id'], 'lead_' ) !== false ) {
                    $query->where($rule['field_id'], '>', $rule['value'] );
                } else {
                    $query->where('id_field', '=', $rule['field_id'])->where('value','>',$rule['value']);
                }
                break;
            case 'different':
                if ( strpos( $rule['field_id'], 'lead_' ) !== false ) {
                    $query->where($rule['field_id'], '!=', $rule['value'] );
                } else {
                    $query->where('id_field', '=', $rule['field_id'])->where('value','!=',$rule['value']);
                }
                break;
            case 'in':
                $values = explode(',', $rule['value']);
                if ( strpos( $rule['field_id'], 'lead_' ) !== false ) {
                    $query->whereIn($rule['field_id'], $values );
                } else {
                    $query->where('id_field', '=', $rule['field_id'])->whereIn('value',$values);
                }
                break;
            case 'between':
                $values = explode(',', $rule['value']);
                if ( strpos( $rule['field_id'], 'lead_' ) !== false ) {
                    $query->whereBetween($rule['field_id'], [ $values[0], $values[1] ] );
                } else {
                    $query->where('id_field', '=', $rule['field_id'])->whereBetween('value',[ $values[0], $values[1] ]);
                }
                break;
            case 'contain':
                //Pending to add logic
                break;
        }
        $query->groupBy('email');
        return $query->get();
    }

}
