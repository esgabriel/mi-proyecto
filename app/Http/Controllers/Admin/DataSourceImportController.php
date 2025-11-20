<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\CustomFieldService;
use App\Helpers\Registers\RegisterService;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessCsvImport;
use App\Jobs\ProcessCsvImportRegisters;
use App\Models\Admin\Company;
use App\Models\Admin\DatasourceImport;
use App\Models\Admin\DatasourceImportRegisters;
use App\Models\Admin\DataSourceRegister;
use App\Models\Admin\DataSourceRegisterDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use JamesDordoy\LaravelVueDatatable\Http\Resources\DataTableCollectionResource;

class DataSourceImportController extends Controller {

    public function store( $company, $data_source, Request $request) {
        $file = $request->file('csv_file');
        $path = $file->getRealPath();
        $filename =  time().'_'.$file->getClientOriginalName();
        Storage::disk('local')->put( DatasourceImport::PATH_TO_FILES . $filename, $file->getContent() );

       $data_source_import = DatasourceImport::create(array(
           'file_name' => $filename,
           'data_source_id' => $data_source,
           'company_id' => $company,
           'preview_data'=> json_encode(array_slice(array_map('str_getcsv', file($path)), 0, 5))
       ));

       $data_source_import['preview_data'] = json_decode($data_source_import['preview_data'], true);

        return response()->json( $data_source_import );
        //return response()->json( ['data_source_import' => $data_source_import, 'data' => $preview_data ] );
    }

    public function api_show($company, $data_source, Request $request){
        $length      = $request->input('length');
        $sortBy      = $request->input('column');
        $orderBy     = $request->input('dir');
        $searchValue = $request->input('search');
        $query = DatasourceImport::query()->withCount(['import_success', 'import_fail'])->where('company_id','=',$company)->where('data_source_id', '=', $data_source);
        if( $searchValue != null ) {
            $query->where('name', 'like', '%' . $searchValue . '%' );
        }

        $query->orderBy( $sortBy,$orderBy );

        $data = $query->paginate($length);
        $data = $data->all();

        return new DataTableCollectionResource($data);
    }


    public function api_list( Company $company, Request $request, DatasourceImport $datasource_imports){

        $length = $request->input('length');
        $sortBy = $request->input('column');
        $orderBy = $request->input('dir');
        $searchValue = $request->input('search');
      //  $query = DatasourceImport::query()->withCount(['import_success', 'import_fail'])->where('company_id','=',$company)->where('data_source_id', '=', $data_source);
      $query = DatasourceImportRegisters::query()->where('datasource_import_id','=', $datasource_imports->id);

       // $query = Branch::query()->with('brand')->where('company_id', '=', $company->id);

        if( $searchValue != null ) {
            $query->where('name', 'like', '%' . $searchValue . '%' );
        }

        $query->orderBy( $sortBy,$orderBy );

        $data = $query->paginate($length);
        

        return new DataTableCollectionResource($data);
    }
    
   
    public function detail_data(Company $company, $data_source,  DatasourceImport $datasourceImport ){

        return view('Admin.DataSources.import_detail', ['registers'=>$datasourceImport->import_registers, 'company' => $company, 'datasource_imports' => $datasourceImport]);//response()->json($datasourceImport);
    }



    public function show($company, $data_source, DatasourceImport $datasource_import){
        $datasource_import['preview_data'] = json_decode($datasource_import['preview_data'], true);
        return response()->json($datasource_import);
    }

    public function destroy($company, $data_source, DatasourceImport $datasource_import){

        if( Storage::disk('local')->exists(DatasourceImport::PATH_TO_FILES . $datasource_import['file_name'] )){
            Storage::disk('local')->delete(DatasourceImport::PATH_TO_FILES . $datasource_import['file_name'] );
        }
        $registers = DatasourceImportRegisters::where('datasource_import_id', $datasource_import->id)->delete();

        $datasource_import->delete();

        return response()->json($datasource_import);

    }

    public function update($company, $data_source, DatasourceImport $datasource_import, Request $request){
        $fields   = $request->input('fields_detail');
        ProcessCsvImport::dispatch($datasource_import->id, $fields);

        return response()->json(array(
            'status' => 'ok'
        ));

    }



}
