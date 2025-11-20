<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\EmailCampaign;
use App\Models\Admin\EmailCampaignRules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class EmailCampaignRulesController extends Controller
{
    public function api_list($company,EmailCampaign $email_campaign) {
        $data = EmailCampaignRules::where('email_campaign_id', $email_campaign->id)
            ->with(['email_campaign', 'data_source'])
            ->get();

        return response()->json($data);
    }

    public function show( $company, $email_campaign, EmailCampaignRules $rule ) {
        if( strlen($rule['meta_rules']) ) {
            $rule['meta_rules'] = json_decode( $rule['meta_rules'] , true );
        }
        return response()->json($rule);
    }

    public function update($company, $email_campaign, EmailCampaignRules $rule, Request $request){
        $validator = $this->validator( $request->all(), 'update');
        if( $validator->fails() ){
            return response()->json(array('code'=>0, 'messages'=>$validator->messages()), 400);
        }

        try{
            $data = $request->input();
            $data['meta_rules'] = isset( $data['meta_rules'] ) && count($data['meta_rules']) > 0 ? json_encode( $data['meta_rules']):'';
            $data['email_campaign_id'] = $email_campaign;
            $email_rule = $rule->fill($data);
            $email_rule->save();
            return response()->json(array('code'=>1, 'data'=>$email_rule));
        } catch ( \Exception $e ) {
            return response()->json( array( 'code'=>$e->getCode(), 'data'=>$e->getMessage(), 'line' => $e->getLine() ),500);
        }
    }

    public function delete($company, $email_campaign, EmailCampaignRules $rule) {
        $rule->delete();
        return $rule;
    }

    public function store($company, $email_campaign, Request $request) {
        $validator = $this->validator( $request->all());
        if( $validator->fails() ){
            return response()->json(array('code'=>0, 'messages'=>$validator->messages()), 400);
        }
        try{
            $data = $request->input();
            $data['meta_rules'] = isset( $data['meta_rules'] ) && count($data['meta_rules']) > 0 ? json_encode( $data['meta_rules']):'';
            $data['email_campaign_id'] = $email_campaign;
            $email_rule = EmailCampaignRules::create($data);
            return response()->json(array('code'=>1, 'data'=>$email_rule));
        } catch ( \Exception $e ) {
            return response()->json( array( 'code'=>$e->getCode(), 'data'=>$e->getMessage(), 'line' => $e->getLine() ),500);
        }

    }

    private function validator($data, $method='created', $id = null) {

        $rules = array(
            'type_rule' => 'required',
            //'field_id' => 'required',
           // 'condition' => 'required',
           // 'value' => 'required',
            'data_source_id' => 'required'
        );

        if( $method === 'updated' ) {
            $rules['id'] = [
                'required',
                Rule::unique('email_campaign_rules')->where(function ($query) use ($data)  {
                    return $query->where('id', $data['id'] );
                })->ignore($id)
            ];
        }

        return Validator::make($data, $rules);

    }
}
