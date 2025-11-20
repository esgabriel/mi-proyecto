<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\InputFieldsHelper;
use App\Http\Controllers\Controller;
use App\Models\Admin\Company;
use App\Models\Admin\InputField;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use JamesDordoy\LaravelVueDatatable\Http\Resources\DataTableCollectionResource;
use Illuminate\Support\Facades\Validator;
class InputFieldController extends Controller
{

    public function index(Company $company)
    {
        return view( 'Admin.InputField.index',
            array(
                'company' => $company
            )
        );
    }

    public function api_list( Company $company, Request $request ) {
        $length = $request->input('length');
        $sortBy = $request->input('column');
        $orderBy = $request->input('dir');
        $searchValue = $request->input('search');
        $query = InputField::query()->where('company_id', '=', $company->id);

        if( $searchValue != null ) {
            $query->where('name', 'like', '%' . $searchValue . '%' );
        }

        $query->orderBy( $sortBy,$orderBy );

        $data = $query->paginate($length);

        return new DataTableCollectionResource($data);
    }

    public function store(Company $company, Request $request) {
        //Add validation to request fields
        $data = $request->all();
        $data['company_id'] = $company->id;
        $validator = $this->validator( $data );
        if( $validator->fails() ){
            return response()->json(array('code'=>0, 'messages'=>$validator->messages()), 200);
        }

        try {
            if(  'select' ===  $data['type'] ) {
                $data['options'] = InputFieldsHelper::convertOptionsToJson($data['options']);
            }


            $inputField = InputField::create( $data );
            return response()->json(array('code'=>1, 'data'=>$inputField));
        } catch ( \Exception $e ) {
            return response()->json(array('code'=>$e->getCode(), 'data'=>$e->getMessage()),500);
        }
    }

    public function show(Company $company, InputField $inputField) {

        $data = $inputField;
        if('select' === $inputField['type']){
            $inputField['options'] = InputFieldsHelper::convertJsonToString($inputField['options']);
        }

        return response()->json( array(
            'code' => 1,
            'data' => $inputField
        ) );
    }

    public function edit(InputField $inputField)
    {
        //
    }

    public function show_inputs_by_company(Company $company){
        $inputs = InputField::where('company_id','=',$company->id)->get();
        return $inputs;
    }

    public function update(Company $company, InputField $input_field, Request $request ) {
        $validator = $this->validator( $request->all(), 'updated', $input_field->id);
        if( $validator->fails() ){
            return response()->json(array('code'=>0, 'messages'=>$validator->messages()), 200);
        }

        try {
            $data = $request->input();
            if( ('select' === $data['type']) && ( isset( $data['options'] ) && ( isset( $data['options'] ) != '' ) ) ){
                $data['options'] = InputFieldsHelper::convertOptionsToJson($data['options']);
            }
            $input_field->fill( $data );
            $input_field->save();
            return response()->json( array( 'code'=>1, 'data'=>$input_field ) );
        } catch ( \Exception $e ) {
            return response()->json( array( 'code'=>$e->getCode(), 'data'=>$e->getMessage() ),500);
        }
    }

    public function destroy(Company $company, InputField $inputField) {
        //Add validate to check if input field is used on any data collector
        try{
            $inputField->delete();
            return response()->json( array( 'code'=>1, 'data'=>'Campo eliminado correctamente' ) );
        } catch ( \Exception $e ) {
            return response()->json( array( 'code'=>$e->getCode(), 'data'=>$e->getMessage() ),500);
        }
    }

    public function validator( $data, $method = 'created', $id = null ){
        $rules = array(
            'name' => [
                'required',
                'min:3',
                'max:30'
            ],
            'id_field' => [
                'required',
                'min:3',
                'max:30',
                Rule::unique('input_fields')->where(function ($query) use ( $data )  {
                    return $query->where('company_id', $data['company_id'] );
                })
            ],
            'label' => [
                'required',
                'min:3'
            ],
            'type' => [
                'required',
                Rule::in( InputFieldsHelper::getInputFieldsKeyArray() ),
            ],
            'company_id' => 'required',
        );
        if( $method === 'updated' ) {
            $rules['id_field'] = [
                'required',
                Rule::unique('input_fields')->where(function ($query) use ($data)  {
                    return $query->where('company_id', $data['company_id'] );
                })->ignore($id)
            ];
        }

        return Validator::make( $data, $rules );
    }

}
