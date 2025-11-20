<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\LogEmails;
use Illuminate\Http\Request;
use JamesDordoy\LaravelVueDatatable\Http\Resources\DataTableCollectionResource;
use DB;

class LogEmailsController extends Controller
{

    public function index() {

        return view( 'Admin.LogEmails.index');
    }

    public function api_list( Request $request ){
        $length = $request->input('length');
        $sortBy = $request->input('column');
        $orderBy = $request->input('dir');
        $searchValue = $request->input('search');
        $query = LogEmails::query()->with(['data_source','lead']);

        /*if( $searchValue != null ) {
            $query->where('name', 'like', '%' . $searchValue . '%' );
        }*/

        $query->orderBy( $sortBy,$orderBy );

        $data = $query->paginate($length);

        return new DataTableCollectionResource($data);
    }

    public function show(){
        $log_emails = DB::table('log_emails')
                            ->join('data_sources','log_emails.data_source_id','=','data_sources.id')

                            ->join('leads','log_emails.lead_id','=','leads.id')

                            ->get(['status','log_emails.created_at','leads.name as lead','log_emails.type','message_id','data_source_register_id','data_sources.name as data_source','email_campaign_id','error'])
                            ;
        return $log_emails;
    }
}
