<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Company;
use App\Models\Admin\EmailCampaign;
use Illuminate\Http\Request;
use JamesDordoy\LaravelVueDatatable\Http\Resources\DataTableCollectionResource;
use TheSeer\Tokenizer\Exception;

class EmailCampaignManualController extends Controller
{
    public function index(Company $company) {
        return view('Admin.EmailCampaign.manual.index', ['company'=>$company]);
    }

     public function api_list(Company $company, Request $request) {
        $length      = $request->input('length');
        $sortBy      = $request->input('column');
        $orderBy     = $request->input('dir');
        $searchValue = $request->input('search');

        $query = EmailCampaign::query()->withCount(['emails'])
            ->where('type_campaign','=', EmailCampaign::MANUAL )
            ->where('company_id', '=', $company->id);
        if( $searchValue != null ) {
            $query->where('name', 'like', '%' . $searchValue . '%' );
        }
        $query->orderBy( $sortBy,$orderBy );

        $data = $query->paginate($length);
        return new DataTableCollectionResource($data);
    }

    public function show_manuals(Company $company){
        $manuals =  EmailCampaign::where('company_id','=',$company->id)
                                  ->where('type_campaign','=','4')
                                  ->withCount(['emails'])->get();
        return $manuals;

    }

    public function store( $company, Request $request) {
        $data = $request->all();
        $data['company_id'] = $company;
        $data['status'] = 'draft';
        $data['email_content'] = array(
            'from_name' => '',
            'from_email' => '',
            'subject' => '',
            'preview' => '',
            'html' => ''
        );

        try{
            $data['email_content'] = json_encode($data['email_content']);
            $email_campaign = EmailCampaign::create($data);
            return response()->json( array('code'=>1, 'data'=>$email_campaign) );
        } catch ( \Exception $e) {
            return response()->json(array('code'=>$e->getCode(), 'data'=>'Es obligatorio ingresar el nombre de la campaña'),500);
        }
    }

     public function edit(Company $company, EmailCampaign $email_campaign) {

        $email_campaign['email_content'] = json_decode($email_campaign['email_content'], true);

        return view('Admin.EmailCampaign.manual.edit', [
           'company'=>$company,
           'email_campaign' => $email_campaign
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