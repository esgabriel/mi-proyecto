<?php
/**
 * This controller was created to organize the main page from the admin dash bard
 */
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Admin\Company;
use Illuminate\Http\Request;
use JamesDordoy\LaravelVueDatatable\Http\Resources\DataTableCollectionResource;

class AdminController extends Controller {

    /**
     *  Display admin dashbard page
     */
    public function dashboard(){
        return view('Admin.Dashboard.index');
    }

    public function companies_data( Request $request ) {
        $length = $request->input('length');
        $sortBy      = $request->input('column');
        $orderBy     = $request->input('dir');
        $searchValue = $request->input('search');
        $query = Company::query();

        if( $searchValue != null ) {
            $query->where('name', 'like', '%' . $searchValue . '%' );
        }

        $query->orderBy( $sortBy,$orderBy );

        $data = $query->paginate($length);

        return new DataTableCollectionResource($data);
    }
}
