<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Company;
use App\Models\Admin\EmailCampaign;
use App\Models\Admin\EmailCampaignEmail;
use Illuminate\Http\Request;
use JamesDordoy\LaravelVueDatatable\Http\Resources\DataTableCollectionResource;

class EmailCampaignController extends Controller
{

  
    public function emails(Company $company, EmailCampaign $email_campaign) {
        $emails = $email_campaign->emails();
        return view('Admin.EmailCampaign.index', compact('emails', 'company', 'email_campaign'));
    }


    public function emails_by_id(Company $company, EmailCampaign $email_campaign ){
        $emails = EmailCampaignEmail::where('email_campaign_id','=',$email_campaign->id)
                                    ->with(['lead'])->get();
        return $emails;

    }

    public function api_list($company, $email_campaign, Request $request) {
        $length      = $request->input('length');
        $sortBy      = $request->input('column');
        $orderBy     = $request->input('dir');
        $searchValue = $request->input('search');

        $query = EmailCampaignEmail::query()->with(['lead'])
            ->where('email_campaign_id', '=', $email_campaign);

        /*
         * if( $searchValue != null ) {
            $query->where('name', 'like', '%' . $searchValue . '%' );
        }
         * */
        $query->orderBy( $sortBy,$orderBy );

        $data = $query->paginate($length);
        return new DataTableCollectionResource($data);

    }


}
