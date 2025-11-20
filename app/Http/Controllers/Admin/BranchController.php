<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\FilesUtilsServices;
use App\Http\Controllers\Controller;
use App\Models\Admin\Branch;
use App\Models\Admin\Company;
use Illuminate\Http\Request;
use App\Http\Requests\BranchRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use JamesDordoy\LaravelVueDatatable\Http\Resources\DataTableCollectionResource;

class BranchController extends Controller
{

    public function index( Company $company)
    {
        return view('Admin.Branch.index',
        array(
            'company' => $company
        )
        );
    }

    public function api_list( Company $company, Request $request ){
        $length = $request->input('length');
        $sortBy = $request->input('column');
        $orderBy = $request->input('dir');
        $searchValue = $request->input('search');
        $query = Branch::query()->with('brand')->where('company_id', '=', $company->id);

        if( $searchValue != null ) {
            $query->where('name', 'like', '%' . $searchValue . '%' );
        }

        $query->orderBy( $sortBy,$orderBy );

        $data = $query->paginate($length);

        return new DataTableCollectionResource($data);
    }

    public function create()
    {
        //
    }

    public function store(Company $company, Request $request)
    {
        $data = $request->all();
        $validator = $this->validator( $data );
        if( $validator->fails() ){
            return response()->json(array('code'=>0, 'messages'=>$validator->messages()), 200);
        }

        try{

            if($request->file('logo') != null) { //Validate if logo is parse on request
                $data['logo'] = FilesUtilsServices::s3_save_file($request->file('logo'), 'branchs/branch-'.uniqid());
            }

            $data['company_id'] = $company->id;
            $branch = Branch::create( $data );

            return response()->json(array('code'=>1, 'data'=>$branch),200);

        } catch ( \Exception $e ) {
            return response()->json(array('code'=>1,'line' =>$e->getLine(), 'data'=>$e->getMessage()),500);
        }

    }


    public function show(Company $company, Branch $branch) {
        return response()->json( array(
            'code' => 1,
            'data' => $branch
        ) );
    }

    public function show_branchs_by_company(Company $company){
        $branchs = Branch::where('company_id', '=', $company->id)->with('brand')->get();
        return response()->json($branchs);
    }

    public function edit(Branch $branch)
    {
        //
    }

    public function update(Request $request, $company, $branch)
    {
        try { //catch any error on runtime
            //getting data $request

            $data = $request->input();
            $branch = Branch::find( $branch );
            //return response()->json(array('code'=>1, 'data'=>$company),200);
            if($request->file('logo') != null) { //Validate if logo is parse on request
                $data['logo'] = FilesUtilsServices::s3_save_file($request->file('logo'), 'branchs/branch-'.uniqid());
            }
            //Create and insert on db https://laravel.com/docs/8.x/eloquent#inserts
            $branch->fill($data);
            $branch->save();
        } catch ( \Exception $e ) {
            return response()->json(array('code'=>1, 'data'=>$e->getMessage()),500);
        }

        return response()->json(array('code'=>1, 'data'=>$data),200);
    }

    public function destroy(Company $company, Branch $branch)
    {//$branch = Branch::find($branch);

            $url = str_replace('storage', 'public', $branch->logo);
            Storage::delete($url);
            $branch->delete();

        return response()->json(array('code'=>1, 'data'=>' Branch deleted '),200);
    }

    public function validator( $data, $method = 'created', $id = null ){
        $rules = array(
            'name' => 'nullable|required',
        //  'logo' => 'nullable|required',
        //  'address' => 'nullable|required',
        //  'city' => 'nullable|required',
        //  'state' => 'nullable|required',
        //  'zip_code' => 'nullable|required',
            'brand_id' => 'nullable|required'
        );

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
