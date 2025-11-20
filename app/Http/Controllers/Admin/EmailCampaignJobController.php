<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Leads\LeadsFields;
use App\Http\Controllers\Controller;
use App\Models\Admin\Company;
use App\Models\Admin\EmailCampaign;
use Illuminate\Http\Request;
use JamesDordoy\LaravelVueDatatable\Http\Resources\DataTableCollectionResource;

class EmailCampaignJobController extends Controller {

    public function index(Company $company) {
        return view('Admin.EmailCampaign.Jobs.index', ['company'=>$company]);
    }

    public function api_list(Company $company, Request $request) {
        $length      = $request->input('length');
        $sortBy      = $request->input('column');
        $orderBy     = $request->input('dir');
        $searchValue = $request->input('search');

        $query = EmailCampaign::query()->withCount(['emails'])
            ->where('type_campaign','=', EmailCampaign::AUTOMATIC )
            ->where('company_id', '=', $company->id);
        if( $searchValue != null ) {
            $query->where('name', 'like', '%' . $searchValue . '%' );
        }
        $query->orderBy( $sortBy,$orderBy );

        $data = $query->paginate($length);
        return new DataTableCollectionResource($data);
    }

    public function show_jobs(Company $company){
        $triggers =  EmailCampaign::where('company_id','=',$company->id)
                                  ->where('type_campaign','=','2')
                                  ->withCount(['emails'])->get();
        return $triggers;

    }

    public function store( $company, Request $request) {
        $data = $request->all();
        $data['company_id'] = $company;
        $data['status'] = 'draft';
        $data['meta_rule'] = array(
            'type_rule' =>'',
            'field_id' =>'',
            'condition' =>'',
            'value' =>'',
        );
        $data['when_send'] = '0';
        $data['email_content'] = array(
            'from_name' => '',
            'from_email' => '',
            'subject' => '',
            'preview' => '',
            'html' => ''
        );

        try{
            $data['email_content'] = json_encode($data['email_content']);
            $data['meta_rule'] = json_encode($data['meta_rule']);
            $email_campaign = EmailCampaign::create($data);
            return response()->json( array('code'=>1, 'data'=>$email_campaign) );
        } catch ( \Exception $e) {
            return response()->json(array('code'=>$e->getCode(), 'data'=>'Es obligatorio ingresar el nombre de la compañia'),500);
        }
    }

    public function edit(Company $company, EmailCampaign $email_campaign) {
        $email_campaign['email_content'] = json_decode($email_campaign['email_content'], true);
        $email_campaign['meta_rule'] = json_decode($email_campaign['meta_rule'], true);

        $fields  = LeadsFields::get_all_fields($company->id);

        return view('Admin.EmailCampaign.Jobs.edit', [
            'company'=>$company,
            'email_campaign' => $email_campaign,
            'fields' => $fields
        ]);
    }

    public function update( $company, EmailCampaign $email_campaign, Request $request) {
        /* $validator = $this->validator( $request->all(), 'updated', $email_campaign->id );

        if( $validator->fails() ){
            return response()->json(array('code'=>0, 'messages'=>$validator->messages()), 200);
        }*/

        try{
            $data = $request->input();
            //Add email to html content
            $data['email_content'] = isset( $data['email_content'] ) && count($data['email_content']) > 0 ? json_encode( $data['email_content']):'';
            $data['meta_rule'] = isset( $data['meta_rule'] ) && count($data['meta_rule']) > 0 ? json_encode( $data['meta_rule']):'';
            $email_campaign->fill( $data );
            $email_campaign->save();
            return response()->json( array( 'code'=>1, 'data'=>$email_campaign ) );
        } catch ( \Exception $e) {
            return response()->json( array( 'code'=>$e->getCode(), 'data'=>$e->getMessage() ),500);
        }
    }

    public function destroy(Company $company, EmailCampaign $admin_user, $id)
    {

        try{
            EmailCampaign::destroy($id);
            return response()->json( array( 'code'=>1, 'data'=>'Campaña eliminada correctamente' ) );
        } catch ( \Exception $e ) {
            return response()->json( array( 'code'=>$e->getCode(), 'data'=>$e->getMessage() ),500);
        }

    }

}
