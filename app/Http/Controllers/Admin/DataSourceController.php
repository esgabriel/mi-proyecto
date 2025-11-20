<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Leads\InputFieldService;
use App\Helpers\Leads\LeadsFields;
use App\Http\Controllers\Controller;
use App\Models\Admin\Company;
use App\Models\Admin\DataSource;
use App\Models\Admin\DatasourceImport;
use App\Models\Admin\DatasourceImportRegisters;
use App\Models\Admin\DataSourceNotification;
use App\Models\Admin\DataSourceRegister;
use App\Models\Admin\DataSourceRegisterDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use JamesDordoy\LaravelVueDatatable\Http\Resources\DataTableCollectionResource;

class DataSourceController extends Controller
{

    public function index(Company $company)
    {
        return view( 'Admin.DataSources.index',
            array(
                'company' => $company
            )
        );
    }

    public function api_list( Company $company, Request $request  ) {
        $length      = $request->input('length');
        $sortBy      = $request->input('column');
        $orderBy     = $request->input('dir');
        $searchValue = $request->input('search');
        $query       = DataSource::query()->withCount(['registers'])->where('company_id', '=', $company->id);

        if( $searchValue != null ) {
            $query->where('name', 'like', '%' . $searchValue . '%' );
        }

        $query->with('brand', 'branch');
        $query->orderBy( $sortBy,$orderBy );

        $data = $query->paginate($length);
        return new DataTableCollectionResource($data);
    }

    public function create()
    {
        //
    }

    public function show_imports_by_datasource(Company $company, DataSource $dataSource){
        $imports = DatasourceImport::where('data_source_id','=',$dataSource->id)->get();
        $registersImports = [];
        foreach($imports as $import){
            $registers = DatasourceImportRegisters::where('datasource_import_id','=',$import->id)->get();
            $ok = $registers->where('status_code','=',3)->count();
            $fail = $registers->where('status_code','=',4)->count();
            $registersImports[] =
                [
                    'id' => $import->id,
                    'file_name' => $import->file_name,
                    'created_at' => $import->created_at,
                    'ok' => $ok,
                    'fail' => $fail,
                    'status' => $import->status,
                    'StrStatus' => $import->StrStatus
                ];
        }

        return $registersImports;
    }


    public function show_data_sources_by_company(Company $company){
        $data_sources = DB::table('data_sources')
                        ->join('brands','data_sources.brand_id','=','brands.id')
                        ->join('branches','data_sources.branch_id','=','branches.id')
                        ->select([
                            'data_sources.id',
                            'data_sources.created_at',
                            'data_sources.name',
                            'data_sources.type',
                            'branches.name as branch',
                            'brands.name as brand',
                            DB::raw('(SELECT COUNT(*) FROM data_source_registers WHERE data_source_registers.data_source_id = data_sources.id) as registers')
                            ])
                        ->where('data_sources.company_id','=', $company->id)
                        ->get()
        ;
        return $data_sources;
    }

    public function store(Company $company, Request $request)
    {
        $data = $request->all();
        $data['company_id'] = $company->id;
        $validator = $this->validator( $data );
        $data['uuid'] = (string) Str::uuid();
        $data['wifi_options'] = 'null';
        $data['custom_fields'] = json_encode( array(
            array( "id"=> 'lead_name', "label"=>'Nombre','order' => 0),
            array( "id"=> 'lead_email', "label"=>'Email', 'order'=> 1),
        ));

        if( $validator->fails() ){
            return response()->json(array('code'=>0, 'messages'=>$validator->messages()), 200);
        }

        try {
            $data_source = DataSource::create( $data );
            return response()->json(array('code'=>1, 'data'=>$data_source));
        } catch ( \Exception $e ) {
            return response()->json(array('code'=>$e->getCode(), 'data'=>$e->getMessage()),500);
        }
    }

    public function show(Company $company, DataSource $dataSource) {

        $columns = [];

        foreach ( json_decode( $dataSource['custom_fields'], true ) as $question_item ) {
            $columns[] = array(
              'data' => $question_item['id'],
               'label' => $question_item['label'],
            );
        }

        $registersData = DB::table('data_source_registers')
            ->join('data_source_register_details','data_source_registers.id','=','data_source_register_details.data_source_register_id')
            ->join('data_sources','data_source_registers.data_source_id','=','data_sources.id')
            ->join('leads','data_source_registers.lead_id','=','leads.id')
            ->where('data_sources.id','=', $dataSource['id'])
            ->get([
                'data_source_registers.created_at',
                'leads.name',
                'leads.email',
                'leads.birthday',
                'leads.gender',
                'leads.phone',
                'data_source_register_id'
            ])->unique('data_source_register_id');

        $registersValue = DB::table('data_source_register_details')
            ->join('data_source_registers','data_source_register_details.data_source_register_id','=','data_source_registers.id')
            ->join('data_sources','data_source_registers.data_source_id','=','data_sources.id')
            ->join('leads','data_source_registers.lead_id','=','leads.id')
            ->where('data_sources.id','=', $dataSource['id'])
            ->get([
                'data_source_register_id',
                'id_field',
                'value'
            ]);

        $data_source = $dataSource;

        $registers = [];

        $records = count($registersData);

        if($records >= 8000){
            foreach ($registersData as $register){
                set_time_limit(60);
                $data = array(
                    'Fecha'=> $register->created_at,
                    'Nombre'=> $register->name,
                    'Email' => $register->email,
                    'Phone' => $register->phone,
                    'Cumpleaños' => $register->birthday,
                    'Género' => $register->gender,
                );
                $registers[] = $data;
            }
        }else{
            foreach ($registersData as $register){
                set_time_limit(60);
                $data = array(
                    'Fecha'=> $register->created_at,
                    'Nombre'=> $register->name,
                    'Email' => $register->email,
                    'Phone' => $register->phone,
                    'Cumpleaños' => $register->birthday,
                    'Género' => $register->gender,
                );
                foreach ($registersValue as $value){
                    if($register->data_source_register_id == $value->data_source_register_id){
                        foreach($columns as $column){
                            if($column['data'] == $value->id_field){
                                $data[$column['label']] = (
                                $value->value
                                );
                            }elseif (!array_key_exists($column['label'],$data)){
                                $data[$column['label']] = (
                                null
                                );
                            }
                        }
                    }
                }
                $registers[] = $data;
            }
        }
        if(!isset($data)){
            $keys = array_values($columns);
            $columns = [];
            foreach ($keys as $column){
                $columns[] = $column['label'];
            }
        }else{
            $columns = array_keys($data);
        }
        return view('Admin/DataSources/show',compact('columns','registersData','data_source','company','registersValue','registers'));
    }

    public function api_show( Company $company, DataSource $dataSource, Request $request) {
        $query_questions = "";
        $query_lead_fields = "";

        $request = $request->input();
        $columns = $request['columns'];
        $order   = $request['order'];
        $search  = $request['search'];
        $length  = $request['length'];
        $start   = $request['start'];
        $drawn   = intval($request['draw']);

        $recordsTotal = DataSourceRegister::where('data_source_id','=', $dataSource->id)->count();//Total registers

       //Get columns custom fields
        foreach ( json_decode( $dataSource['custom_fields'], true ) as $question_item ) {

            //Separate leads fields and custom_fields
            //$question_id = $question_item['id'];
            if ( strpos( $question_item['id'], 'lead_' ) === false ) {
                //echo '<p>'.json_encode($question_item['id']).'</p>';
                $field_ = InputFieldService::get_field($question_item['id'],$company->id);


                    //echo '<p>'. json_encode($field_).'</p>';
                    //echo '<p>'. json_encode($field_->type).'</p>';

                     if ( in_array($field_->type,array('boolean')) ) {
                         $query_questions .= " MAX(CASE WHEN data_source_register_details.id_field  = '${question_item['id']}' THEN CASE WHEN data_source_register_details.value = '0' THEN 'No' WHEN data_source_register_details.value = '1' THEN 'Si' END  END)  as '${question_item['id']}',  ";
                        /* $options = json_decode( $field_['options']);
                         echo json_encode($options). '<hr>';*/
                     } else {
                         $query_questions .= " MAX(CASE WHEN data_source_register_details.id_field  = '${question_item['id']}' THEN data_source_register_details.value  END)  as '${question_item['id']}',  ";

                }
            } else {
                $question_id = str_replace('lead_','', $question_item['id']);
                $query_lead_fields .= " MAX( leads.${question_id} ) as ${question_item['id']},   ";
            }

        }

         $query = DB::table('data_source_registers')
            ->join('data_source_register_details', 'data_source_register_details.data_source_register_id', '=', 'data_source_registers.id')
            ->join('leads', 'leads.id', '=', 'data_source_registers.lead_id')
             ->where('data_source_registers.data_source_id', $dataSource->id)
            ->select(DB::raw(
                "data_source_registers.id as id,
                       " . $query_lead_fields . "
                       MAX(data_source_registers.lead_id) lead_id,
                       MAX(data_source_registers.uuid) uuid,"
                . $query_questions . " MAX( data_source_registers.created_at) created_at"
            ))
            ->groupBy( 'data_source_registers.id');

        if(count($order)>0){
           $query = $query->orderBy($columns[$order[0]['column']]['data'], $order[0]['dir']);
        }

        //echo $query->toSql();
        $recordsFiltered = $query->get();

        $data_model = $query->take($length);
        if($start > 0){
            $data_model = $data_model->skip($start);
        }

        $data_model = $data_model->get();
        //echo '<p>'. json_encode($columns) . '</p>';
        $dataTableRows = array();
        foreach ($data_model as $data_row) {
            $row_ = array();
            //echo json_encode($data_row->lead_name . ' - ' . $data_row->wifi_brandName).'<br>';
            //echo '<hr>';
            foreach ($columns as $dataTableColumn) {
                $value_row = $data_row->{$dataTableColumn['data']};
                $row_[$dataTableColumn['data']] = $value_row;
                //echo $dataTableColumn['data'] . ':' . $value_row.'<br>';
            }
            $dataTableRows[]=$row_;
        }

        $return = array(
            'draw'=>$drawn,
            "recordsTotal"=>$recordsTotal,
            "recordsFiltered"=> sizeof($recordsFiltered),
            "data"=>$dataTableRows
        );

        return response()->json($return);

    }

    public function edit(Company $company, DataSource $dataSource) {

        $dataSource['custom_fields'] = json_decode($dataSource['custom_fields']);
        $notifications = $dataSource->notifications()->get();
        $dataSource['integrations'] = json_decode($dataSource['integrations']);

        $dataSource['type_form'] = $dataSource['integrations'] !== null ? $dataSource['integrations']->type_form : '' ;


        return view( 'Admin.DataSources.edit',
            array(
                'company'       => $company,
                'data_source'   => $dataSource,
                'notifications' => $notifications
            )
        );
    }

    public function update(Company $company, Request $request, DataSource $dataSource) {
        $validator = $this->validator( $request->all(), 'updated', $dataSource->id );
        if( $validator->fails() ){
            return response()->json(array('code'=>0, 'messages'=>$validator->messages()), 200);
        }
        try {
            $data = $request->input();
            $json_integrations = array(
                "type_form" => !empty($data['type_form']) ? $data['type_form'] : '',
            );
            $data['integrations'] = json_encode($json_integrations);
            $data['custom_fields'] = json_encode($data['custom_fields']);
            //return $data['custom_fields'];
            $dataSource->fill( $data );
            $dataSource->save();
            return response()->json( array( 'code'=>1, 'data'=>$dataSource ) );
        } catch ( \Exception $e ) {
            return response()->json( array( 'code'=>$e->getCode(), 'data'=>$e->getMessage() ),500);
        }
    }

    public function destroy(DataSource $dataSource)
    {
        //
    }

    public function validator( $data, $method = 'created', $id = null ){
        $rules = array(
            'name' => 'required',
            'type' => 'required',
            'company_id' => 'required',
            'brand_id' => 'required',
            'branch_id' => 'required'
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

    public function fields( $company_id, DataSource $dataSource) {
        $data_source_fields = json_decode($dataSource->custom_fields,true);
        return response()->json($data_source_fields);
    }





}
