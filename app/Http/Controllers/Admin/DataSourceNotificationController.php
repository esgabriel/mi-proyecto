<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Company;
use App\Models\Admin\DataSource;
use App\Models\Admin\DataSourceNotification;
use Illuminate\Http\Request;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Validator;
use JamesDordoy\LaravelVueDatatable\Http\Resources\DataTableCollectionResource;

class DataSourceNotificationController extends Controller {
    public function index(Company $company)
    {
        return view( 'Admin.DataSourceNotifications.index',
            array(
                'company' => $company
            )
        );
    }

    public function api_list( $company, $data_source, Request $request  ) {
        $length      = $request->input('length');
        $sortBy      = $request->input('column');
        $orderBy     = $request->input('dir');
        $searchValue = $request->input('search');
        $query       = DataSourceNotification::query()->where('data_source_id','=', $data_source);
        if( $searchValue != null ) {
            $query->where('name', 'like', '%' . $searchValue . '%' );
        }

        $query->orderBy( $sortBy,$orderBy );

        $data = $query->paginate($length);
        $data = $data->all();
        foreach ($data as $d){
            $d['rules']     = json_decode($d['rules']);
            $d['email']     = json_decode($d['email']);
            $d['type']      = $d['rules'][0]->type;
            $d['question']  = isset($d['rules'][0]->question) ? $d['rules'][0]->question : '';
            $d['condition'] = isset($d['rules'][0]->condition) ? $d['rules'][0]->condition : '';
            $d['value']     = isset($d['rules'][0]->value) ? $d['rules'][0]->value : '';
            $d['to']        = $d['email']->to;
            $d['subject']   = $d['email']->subject;
        }

        return new DataTableCollectionResource($data);
    }

    public function store($company, $datasource, Request $request)
    {
        $data = $request->all();
        $validator = $this->validator( $data );

        if( $validator->fails() ){
            return response()->json(array('code'=>0, 'messages'=>$validator->messages()), 200);
        }

        $rules = array();
        $rule  = array();
        $email = array();
        $rule['type']      = $data['type'];

        if ( 'question' === $data['type']) {
            $rule['question']  = $data['question'];
            $rule['condition'] = $data['condition'];
            $rule['value']     = $data['value'];
            if ($data['condition'] === 'between') {
                $rule['secondvalue'] = $data['secondvalue'];
            }
        }
        $rules[] = $rule;
            $data['rules'] = json_encode($rules);

        $email['to']      = $data['to'];
        $email['subject'] = $data['subject'];
        //$email['body']    = $data['body'];

        $data['email'] = json_encode($email);

        try {
            $notification = DataSourceNotification::create( $data );
            return response()->json(array('code'=>1, 'data'=>$notification));
        } catch ( \Exception $e ) {
            return response()->json(array('code'=>$e->getCode(), 'data'=>$e->getMessage()),500);
        }
    }

    public function show_notifications(Company $company, DataSource $dataSource, DataSourceNotification $notification){
        $notifications = DataSourceNotification::where('data_source_id', '=', $dataSource->id)
                        ->get();
        return $notifications;
    }


    public function show($company, $datasource, DataSourceNotification $notification) {

        $data = $notification;

            $data['rules']     = json_decode($data['rules']);
            $data['email']     = json_decode($data['email']);
            $data['type']      = $data['rules'][0]->type;
            $data['question']  = isset($data['rules'][0]->question) ? $data['rules'][0]->question : '';
            $data['condition'] = isset($data['rules'][0]->condition) ? $data['rules'][0]->condition : '';
            $data['value']     = isset($data['rules'][0]->value) ? $data['rules'][0]->value : '';
            $data['to']        = $data['email']->to;
            $data['subject']   = $data['email']->subject;

            if ($data['condition'] === 'between') {
                $data['secondvalue'] = $data['rules'][0]->secondvalue;
            } else {
                $data['secondvalue'] = '';
            }

        return response()->json( array(
            'code' => 1,
            'data' => $data->makeHidden('StrRules')
        ) );
    }

    public function update( $company, $datasource, DataSourceNotification $notification, Request $request ) {

        try {
            $data = $request->input();
            $rules = array();
            $rule  = array();
            $email = array();
            $rule['type']      = $data['type'];

            if ( 'question' === $data['type']) {
                $rule['question']  = $data['question'];
                $rule['condition'] = $data['condition'];
                $rule['value']     = $data['value'];

                if ($data['condition'] === 'between') {
                    $rule['secondvalue'] = $data['secondvalue'];
                }
            }
            array_push($rules, $rule);
            $data['rules'] = json_encode($rules);

            $email['to']      = $data['to'];
            $email['subject'] = $data['subject'];
            //$email['body']    = $data['body'];

            $data['email'] = json_encode($email);
            $notification->fill( $data );
            $notification->save();
            return response()->json( array( 'code'=>1, 'data'=>$notification ) );
        } catch ( \Exception $e ) {
            return response()->json( array( 'code'=>$e->getCode(), 'data'=>$e->getMessage() ),500);
        }
    }

    public function destroy(Company $company, $data_source, DataSourceNotification $notification) {
        //Add validate to check if input field is used on any data collector
        try{
            $notification->delete();
            return response()->json( array( 'code'=>1, 'data'=>'Campo eliminado correctamente' ) );
        } catch ( \Exception $e ) {
            return response()->json( array( 'code'=>$e->getCode(), 'data'=>$e->getMessage() ),500);
        }
    }

    public function validator( $data, $method = 'created', $id = null ){
        $rules = array(
            'name'           => 'required',
            'to'             => 'required|email',
            'subject'        => 'required',
            'type'            => 'required',
        );
    
        if( $data['type'] == 'question' ) {
            $rules['question'] = 'required';
            $rules['condition'] = 'required';
            $rules['value'] = 'required';
            $rules['secondvalue'] = [
                'required_if:condition,between',
            ];
        }

        /*if( $method === 'updated' ) {
            $rules['id'] = [
                'required',
                Rule::unique('data_sources')->where(function ($query) use ($data)  {
                    return $query->where('id', $data['id'] );
                })->ignore($id)
            ];
        }*/

        return Validator::make( $data, $rules );
    }
}
