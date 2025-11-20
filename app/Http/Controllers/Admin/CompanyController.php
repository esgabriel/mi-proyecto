<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\FilesUtilsServices;
use App\Http\Controllers\Controller;
use App\Models\Admin\Company;
use Illuminate\Http\Request;
use App\Http\Requests\CompanyRequest;
use Illuminate\Support\Facades\Storage;
use JamesDordoy\LaravelVueDatatable\Http\Resources\DataTableCollectionResource;
use Illuminate\Support\Facades\Validator;

class CompanyController extends Controller
{

    public function index()
    {
        return view('Admin.Company.index');
    }

    public function api_list(Request $request) {

        $length      = $request->input('length');
        $sortBy      = $request->input('column');
        $orderBy     = $request->input('dir');
        $searchValue = $request->input('search');
        $query       = Company::query();

        if( $searchValue != null ) {
            $query->where('name', 'like', '%' . $searchValue . '%' );
        }

        $query->orderBy( $sortBy,$orderBy );

        $data = $query->paginate( $length );

        //$per_page = $request->per_page;
        return new DataTableCollectionResource($data);
    }

    public function create()
    {
        //
    }

    public function store(Request $request) {

        // $validator = $this->validator( $request->all());
        // if( $validator->fails() ){
        //     return response()->json(array('code'=>0, 'messages'=>$validator->messages()), 200);
        // }

        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3|max:200',
            'logo' => [
                'nullable',
                'file',
                'image',
                'mimes:jpeg,png,jpg',
                'max:1536'
            ],
        ]);

        if( $validator->fails() ){
            return response()->json(array('code'=>0, 'messages'=>$validator->messages()), 200);
        }

        try { //catch any error on runtime
            //getting data $request
            $data = $request->input();
            //return response()->json(array('code'=>1, 'data'=>$request->file('logo') ),200);
            if($request->file('logo') != null) { //Validate if logo is parse on request
                $data['logo'] = FilesUtilsServices::s3_save_file($request->file('logo'), 'companies/company-'.uniqid());
            }

            $company = Company::create( $data );
            return response()->json(array('code'=>1, 'data'=>$company ),200);
        } catch ( \Exception $e ) {
            return response()->json(array('code'=>0, 'data'=>$e->getMessage()),500);
        }

    }

      public function show(Company $company) {
        return view('Admin.Company.show', array( 'company' => $company ) );
    }

    public function showJson(){
        $company = Company::all();
        return $company;
    }

    public function edit(Company $company)
    {
        if( null != $company['integrations'] ){
            $company['integrations']  = json_decode($company['integrations']);
            if( ! isset( $company['integrations']->mailgun ) ) {
                $company['integrations']->mailgun = (object) array(
                    'domain' => 'domain',
                    'key'=>'key'
                );
                /*$company['integrations']->mailgun->domain = 'Domain' ;
                $company['integrations']->mailgun->key='secret' ;*/
            }
            if( ! isset( $company['integrations']->type_form ) ) {
                $company['integrations']->type_form = (object) array(
                    'key'=>'key'
                );
            }
        } else {
            $company['integrations'] = (object) array(
              'mailgun' =>   array(
                  'domain' => 'domain',
                  'key'=>'key'
              ),
              'type_form' => array(
                  'key'=>'key'
              )
            );
        }

        return view('Admin.Company.edit', array( 'company' => $company ) );
    }


    public function update(Request $request, Company $company) {
        try { //catch any error on runtime
            //getting data $request

            $data = $request->input();
            if($request->file('logo') != null) { //Validate if logo is parse on request
                //FilesUtilsServices::s3_remove_file($request->file('logo'));
                $data['logo'] = FilesUtilsServices::s3_save_file($request->file('logo'), 'companies/company-'.uniqid());
            }

            if( isset( $data['integrations'] ) ){
                $data['integrations'] = json_encode($data['integrations']);

                //$integrations['type_form']['key'] = $data['type_form'];
               // $data['integrations'] = json_encode($integrations);
                /*$company->fill( $data );
                $company->save();
                return response()->json(array('code'=>1, 'data'=>$company),201);*/
            }
            $company->fill( $data );
            $company->save();
            return response()->json(array('code'=>1, 'data'=>$company));
        } catch ( \Exception $e ) {
            return response()->json( array( 'code'=>$e->getCode(), 'data'=>$e->getMessage() ),500);
        }
    }

    public function destroy(Company $company)
    {
        $url = str_replace('storage', 'public', $company->logo);
        Storage::delete($url);
        $company->delete();
        return response()->json(array('code'=>1, 'data'=>' Company deleted '),200);
    }

    public function validator( $data, $method = 'created', $id = null ){
        $rules = array(
            'name' => [
                'required',
                'alpha',
                'min:3',
                'max:255'
            ],
            'address' => [
                'required',
                'min:3',
                'max:255'
            ],
            'state' => [
                'required',
                'min:3',
                'max:255'
            ],
            'city' => [
                'required',
                'min:3',
                'max:255'
            ],
            'zip_code' => [
                'required',
                'regex:/^([0-9])*$/',
                'min:4',
                'max:10'
            ],
        );
        return Validator::make( $data, $rules );
    }
}
