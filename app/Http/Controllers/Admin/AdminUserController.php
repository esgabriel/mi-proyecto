<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\FilesUtilsServices;
use App\Http\Controllers\Controller;
use App\Models\Admin\AdminUser;
use Illuminate\Http\Request;
use App\Http\Requests\AdminUserRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use JamesDordoy\LaravelVueDatatable\Http\Resources\DataTableCollectionResource;

class AdminUserController extends Controller
{

    public function index(){
        return view('Admin.AdminUser.index');
    }

    public function api_list(Request $request) {
        $length      = $request->input('length');
        $sortBy      = $request->input('column');
        $orderBy     = $request->input('dir');
        $searchValue = $request->input('search');
        $query       = AdminUser::query();

        if( $searchValue != null ) {
            $query->where('name', 'like', '%' . $searchValue . '%' );
        }

        $query->orderBy( $sortBy,$orderBy );

        $data = $query->paginate($length);

        return new DataTableCollectionResource($data);
    }

    public function create() {
        //
    }

    public function store( Request $request ) {
        $validator = $this->validator( $request->all());
        if( $validator->fails() ){
            return response()->json(array('code'=>0, 'messages'=>$validator->messages()), 200);
        }
        try{
            //Add validation
            $data = $request->input();
            $data['password'] = Hash::make($data['password']);
            $adminUser = AdminUser::create( $data );
            return response()->json(array('code'=>1, 'data'=>$adminUser),200);
        } catch ( \Exception $e ){
            return response()->json(array('code'=>1, 'data'=>$e->getMessage()),500);
        }
        /*$admin_user = new AdminUser;
        $request = $request->all();
        $request['password'] = Hash::make($request['password']);
        return $admin_user->create( $request );*/
    }

   public function show() {
        $adminUser = AdminUser::all();
        return $adminUser;
    }


    public function edit(AdminUser $admin_users)
    {
        return view('Admin.AdminUser.edit', array( 'admin_users' => $admin_users ) );
    }




    
    public function update(Request $request, AdminUser $admin_user, $id) {
        try{
            $admin_user = AdminUser::find( $id );
            $data = $request->except('_method','_token','submit');
            $data['password'] = Hash::make($data['password']);
            $admin_user->fill( $data );
            $admin_user->save();
            return response()->json( array( 'code'=>1, 'data'=>$admin_user ) );
        } catch ( \Exception $e ) {
            return response()->json( array( 'code'=>$e->getCode(), 'data'=>$e->getMessage() ),500);
        }
    }
    






    public function destroy(AdminUser $admin_user, $id)
    {

        try{
            AdminUser::destroy($id);
            return response()->json( array( 'code'=>1, 'data'=>'Usuario eliminado correctamente' ) );
        } catch ( \Exception $e ) {
            return response()->json( array( 'code'=>$e->getCode(), 'data'=>$e->getMessage() ),500);
        }

    }

    public function validator( $data, $method = 'created', $id = null ){
        $rules = array(
            'first_name' => [
                'required',
                'regex:/^([a-z ñáéíóú]{2,60})$/i',
                'min:3',
                'max:255'
            ],
            'last_name' => [
                'required',
                'regex:/^([a-z ñáéíóú]{2,60})$/i',
                'min:3',
                'max:255'
            ],
            'name' => [
                'required',
                'alpha',
                'unique:admin_users,name'
            ],
            'email' => [
                'required',
                'email',
                'unique:admin_users,email'
            ],
            'password' => [
                'required',
                'min:8' // Agrega la regla 'min' con el valor mínimo de caracteres
            ],
           
        );

        if( $method === 'updated' ) {
            $rules['id'] = [
                'required',
                Rule::unique('data_sources')->where(function ($query) use ($data)  {
                    return $query->where('id', $data['id'] );
                })->ignore($id)
            ];
        }

        return Validator::make( $data, $rules );
    }
}