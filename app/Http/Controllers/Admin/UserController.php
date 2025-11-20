<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Company;

class UserController extends Controller
{
    public function index(Company $company)
    {
        return view('Admin.User.index', [
            'company' => $company
        ]);
    }

    public function store(Company $company, Request $request)
    {
        $data = $request->input();
        try{
            $data['company_id'] = $company->id;
            $data['password'] = Hash::make($data['password']);
            $user = User::create( $data );
            return $user;
        } catch( \Exception $e ) {
            return response()->json(array('code'=>0, 'message'=>$e->getMessage() ),500);
        }

    }

    public function update( Company $company, User $user, Request $request)
    {
        try { //catch any error on runtime
            //getting data $request
            $data = $request->input();

            $user->fill( $data);
            $user->save();
        } catch ( \Exception $e ) {
            return response()->json(array('code'=>1, 'data'=>$e->getMessage()),500);
        }

        return response()->json(array('code'=>1, 'data'=>$data),200);
    }

    public function destroy(Company $company, User $user)
    {
        //$url = str_replace('storage', 'public', $brand->logo);
        //Storage::delete($url)
        $user->delete();

        return response()->json( array('code' => 1, 'data' => $user ));
    }

    public function show_users_by_company(Company $company){
        $users = User::where('company_id', '=', $company->id)->get();
        return response()->json($users);
    }
}
