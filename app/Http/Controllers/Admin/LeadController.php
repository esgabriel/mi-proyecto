<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\CustomFieldService;
use App\Http\Controllers\Controller;
use App\Models\Admin\Company;
use App\Models\Admin\Lead;
use App\Models\Admin\DataSourceRegister;
use App\Models\Admin\DataSourceRegisterDetail;
use Illuminate\Http\Request;
use JamesDordoy\LaravelVueDatatable\Http\Resources\DataTableCollectionResource;
use DB;

class LeadController extends Controller
{

    public function index(Company $company)
    {
        return view( 'Admin.Lead.index',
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
        $query       = Lead::query()->withCount(['registers'])->where('company_id', '=', $company->id);

        if( $searchValue != null ) {
            $query->where('name', 'like', '%' . $searchValue . '%' );
        }

        $query->orderBy( $sortBy,$orderBy );

        $data = $query->paginate($length);

        return new DataTableCollectionResource($data);
    }

    public function show(Company $company, Lead $lead) {

        $registers = DataSourceRegister::where('lead_id',$lead->id)->get();

        $custom_field = [];

        foreach($registers as $register){
            $detalle_preguntas = DataSourceRegisterDetail::where('data_source_register_id', $register->id)->get();
            foreach ( $detalle_preguntas as $detalle_respuesta){
                if(!isset(CustomFieldService::get_input_field_detail($company->id, $detalle_respuesta->id_field)['name'])){
                    $custom_field[] = '';
                }else{
                    $custom_field[] = CustomFieldService::get_input_field_detail($company->id, $detalle_respuesta->id_field)['name'];
                }
            }
        }

        return view('Admin.Lead.show', array(
            'company' => $company,
            'lead' => $lead,
            'registers'=> $registers,
            'detalle_preguntas' => $detalle_preguntas,
            'custom_field' => $custom_field
        ) );
    }

    public function showJson(Company $company){
        $leads = DB::table('leads')
                    ->join('companies','leads.company_id','=','companies.id')
                    ->join('data_source_registers','leads.id','=','data_source_registers.lead_id')
                    ->select([
                        'leads.id',
                        'leads.name',
                        'email',
                        'leads.created_at',
                        DB::raw('(SELECT COUNT(*) FROM data_source_registers WHERE data_source_registers.lead_id = leads.id) as registers')
                        ])
                    ->where('companies.id','=', $company->id)
                    ->get()
                    ->unique('email');
                    return $leads;
    }

}
