<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Company;
use App\Models\Admin\LogRegisters;
use Illuminate\Http\Request;
use JamesDordoy\LaravelVueDatatable\Http\Resources\DataTableCollectionResource;
use DB;

class LogRegistersController extends Controller {
    
    public function index() {
        return view( 'Admin.LogRegister.index');
    }
    
    public function api_list( Company $company, Request $request ){
        $length = $request->input('length');
        $sortBy = $request->input('column');
        $orderBy = $request->input('dir');
        $searchValue = $request->input('search');
        $query = LogRegisters::query()->with(['data_source','lead']);
        
        if( $searchValue != null ) {
            $query->where('name', 'like', '%' . $searchValue . '%' );
        }

        $query->orderBy( $sortBy,$orderBy );

        $data = $query->paginate($length);

        return new DataTableCollectionResource($data);
    }

    public function show(){
        $log_registers = DB::table('log_registers')
                        ->join('data_sources','log_registers.data_source_id','=','data_sources.id')
                        ->join('leads','log_registers.lead_id','=','leads.id')
                        ->orderByDesc('log_registers.created_at')
                        ->take(10000)
                        ->get(['status_code','source','status_text','data_sources.name as dataName','request','leads.name','data_source_register_id']);
        return $log_registers;
    }
}