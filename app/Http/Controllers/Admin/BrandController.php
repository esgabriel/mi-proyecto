<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\FilesUtilsServices;
use App\Http\Controllers\Controller;
use App\Models\Admin\Branch;
use App\Models\Admin\Brand;
use App\Models\Admin\Company;
use Illuminate\Http\Request;
use App\Http\Requests\BrandRequest;
use Illuminate\Support\Facades\Storage;
use JamesDordoy\LaravelVueDatatable\Http\Resources\DataTableCollectionResource;

class BrandController extends Controller
{

    public function index(Company $company)
    {
        return view('Admin.Brand.index',
            array(
                'company' => $company
            )
        );
    }

    public function api_list( Company $company, Request $request) {
        $length      = $request->input('length');
        $sortBy      = $request->input('column');
        $orderBy     = $request->input('dir');
        $searchValue = $request->input('search');

        $query  = Brand::where('company_id', '=', $company->id);

        if( $searchValue != null ) {
            $query->where('name', 'like', '%' . $searchValue . '%' );
        }

        $query->orderBy( $sortBy,$orderBy );
        $data = $query->paginate( $length );
        /*if( $request->input('get_all') === null ) {
            $brands = $brands->paginate( $per_page );
        } else{
            $brands = $brands->get();
        }*/


        return new DataTableCollectionResource($data);
    }

    public function brand_list( Company $company, Request $request) {
        $per_page = $request->per_page;

        $brands = Brand::where('company_id', '=', $company->id);
        if( $request->input('get_all') === null ) {
            $brands = $brands->paginate( $per_page );
        } else{
            $brands = $brands->get();
        }


        return $brands;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    public function store(Company $company, Request $request)
    {
        $data = $request->input();
        try{
            $data['company_id'] = $company->id;
            if($request->file('logo_file') != null) { //Validate if logo is parse on request
                $data['logo'] = FilesUtilsServices::s3_save_file($request->file('logo_file'), 'brands/brand-'.uniqid());
            }

            $brand = Brand::create( $data );
            return $brand;
        } catch( \Exception $e ) {
            return response()->json(array('code'=>0, 'message'=>$e->getMessage() ),500);
        }

        //Old code
        //echo json_encode( $request->all() );
       /* try{
            $data = $request->input();
            if($request->file('logo') != null) { //Validate if logo is parse on request
                $data['logo'] = FilesUtilsServices::s3_save_file($request->file('logo'), 'brands/brand-'.uniqid());
            }
            $brand = Brand::create( $data );
        } catch( \Exception $e ) {
           // return redirect()->back()->with( 'error',$e->getMessage() );
            return response()->json(array('code'=>0, 'message'=>$e->getMessage() ),500);
        }*/

        //return response()->json( array('code'=>1, 'data'=>$brand) );
        //return redirect()->route('console.brands')->with('success', 'Marca agregada satisfactoriamente' );

        /*if($validator->fails()){
            return response()->json(array('code'=>0, 'messages'=>$validator->messages()), 200);
        }
        $create = ProductBrand::create($request->input());
        return response()->json(array('code'=>1, 'data'=>$create),200);*/

    }

    /**
     * Display the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request)
    {

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Brand  $brand
     * @return \Illuminate\Http\Response
     */
    public function edit(Brand $brand)
    {
        //
    }

    public function update( Company $company, Brand $brand, Request $request)
    {
        try { //catch any error on runtime
            //getting data $request
            $data = $request->input();
            if($request->file('logo_file') != null) { //Validate if logo is parse on request
                $data['logo'] = FilesUtilsServices::s3_save_file($request->file('logo_file'), 'brands/brand-'.uniqid());
            }
            //Create and insert on db https://laravel.com/docs/8.x/eloquent#inserts
            $brand->fill( $data);
            $brand->save();
        } catch ( \Exception $e ) {
            return response()->json(array('code'=>1, 'data'=>$e->getMessage()),500);
        }

        return response()->json(array('code'=>1, 'data'=>$data),200);
    }


    public function destroy(Company $company, Brand $brand)
    {
        //$url = str_replace('storage', 'public', $brand->logo);
        //Storage::delete($url)
        FilesUtilsServices::s3_remove_file( $brand->logo );
        $brand->delete();

        return response()->json( array('code' => 1, 'data' => $brand ));
    }

    public function  list_branches_by_brand(Company $company, Brand $brand){
        //return $brand->id;
        $branches = Branch::where('brand_id', '=', $brand->id)->get();
        return response()->json($branches);
    }

    public function show_brands_by_company(Company $company){
        $brands = Brand::where('company_id', '=', $company->id)->get();
        return response()->json($brands);
    }
}
