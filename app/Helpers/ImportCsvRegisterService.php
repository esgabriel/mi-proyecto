<?php

namespace App\Helpers;

use App\Helpers\Registers\RegisterService;
use App\Models\Admin\DatasourceImport;
use App\Models\Admin\DatasourceImportRegisters;
use App\Models\Admin\DataSourceRegister;
use App\Models\Admin\DataSourceRegisterDetail;
use Illuminate\Support\Str;


class ImportCsvRegisterService {


    protected $data_register;
    protected $datasource_id;
    protected $company_id;
    protected $datasource_import_id;
    protected $is_last;

    public function __construct( $data_register, $datasource_id, $company_id, $datasource_import_id, $is_last ) {
        $this->data_register = $data_register;
        $this->datasource_id = $datasource_id;
        $this->company_id = $company_id;
        $this->datasource_import_id = $datasource_import_id;
        $this->is_last = $is_last;
    }

    function build():bool {
        $objLogRegister = array(
            'status_code' => 0 ,
            'source' => 'csv_file',
            'data_source_id' => null,
            'csv_row' => json_encode( $this->data_register ),
            'lead_id' => null,
            'data_source_register_id' => null,
            'error' => null,
            'datasource_import_id' => $this->datasource_import_id
        );
        try{
            $form_answers_processed = RegisterService::get_responses($this->data_register);
            //Save or update the lead
            $lead_ = RegisterService::save_or_update_lead( $form_answers_processed['lead_fields'], $this->company_id, $this->data_register['created_at'] );
            //Create datasource register
            $register = [
                'uuid' => Str::uuid(),
                'lead_id' => $lead_->id,
                'data_source_id' => $this->datasource_id,
                'source' => 'csv_file'
            ];
            if ( isset($this->data_register['created_at']) ){
                $register['created_at'] = $this->data_register['created_at'];
                $register['updated_at'] = $this->data_register['created_at'];
            }
            $dataSourceRegister = DataSourceRegister::create( $register );

            $objLogRegister['lead_id'] = $lead_->id;
            $objLogRegister['data_source_register_id'] = $dataSourceRegister->id;
            $objLogRegister['data_source_id'] = $this->datasource_id;
            foreach ( $form_answers_processed['custom_fields'] as $custom_field_key => $custom_field_value ) {
                if( ! in_array($custom_field_key, ['created_at','ignore']) ) {
                    DataSourceRegisterDetail::create([
                        'data_source_register_id' => $dataSourceRegister->id,
                        'id_field' => $custom_field_key ,
                        'value' => $custom_field_value
                    ]);
                }
                DataSourceRegisterDetail::create([
                    'data_source_register_id' => $dataSourceRegister->id,
                    'id_field' => 'source' ,
                    'value' => 'csv'
                ]);

            }
            $objLogRegister['status_text'] = 'Procesado correctamente';
            $objLogRegister['status_code'] =  3 ;
            DatasourceImportRegisters::create($objLogRegister);
            if( $this->is_last) {
                DatasourceImport::where('id',$this->datasource_import_id)->update(['status'=>2]);
            }
            return true;
        } catch ( \Exception $e ) {
            $objLogRegister['error'] = json_encode(
                array(
                    'line'    => $e->getLine(),
                    'code'    => $e->getCode(),
                    'file'    => $e->getFile(),
                    'message' => $e->getMessage(),
                )
            );
            $objLogRegister['status_text'] = 'Error al almacenar el registro';
            $objLogRegister['status_code'] =  4 ; //Change this response because generate security issue
            $logRegister_created = DatasourceImportRegisters::create($objLogRegister);
            return false;
        }
    }

}
