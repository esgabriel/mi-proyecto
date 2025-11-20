<?php
namespace App\Helpers;


use App\Jobs\ProcessCsvImportRegisters;
use App\Models\Admin\DatasourceImport;
use App\Models\Admin\DatasourceImportRegisters;
use Illuminate\Support\Facades\Storage;

class ImportCsvService {

    protected $fields;
    protected $datasource_import_id;
    public function __construct($datasource_import_id, $fields) {
        $this->fields = $fields;
        $this->datasource_import_id = $datasource_import_id;
    }

    function build(){
        $datasource_import = DatasourceImport::find($this->datasource_import_id);
        try{
            $csv_path = Storage::disk('local')->path(DatasourceImport::PATH_TO_FILES . $datasource_import['file_name']);
            $csv_data = array_map(function($row) {
                return array_map(function($cell) {
                    return mb_convert_encoding($cell, 'UTF-8', 'auto');
                }, $row);
            }, array_map('str_getcsv', file($csv_path)));
            //$csv_data = array_slice(array_map('str_getcsv', file($csv_path)), 0, 3);
            //Prepare fields
            $fields_data = array();
            foreach ($this->fields as $field ) {
                if( $field === 'ignore' || $field === null || $field === '' ) {
                    $fields_data[] = array(
                        'name'=>'ignore',
                        'id_field'=>'ignore',
                        'label'=>'Ignore',
                        'type'=>'ignore'
                    );
                    continue;
                }
                $field_data = CustomFieldService::get_input_field_detail($datasource_import->company_id, $field);
                if( $field_data ){
                    $fields_data[] = $field_data;
                }
            }

            array_shift($csv_data);//Se elimina el header.
            $totals = array( 'success' => 0, "errors" => 0);
            $iterator = 0;
            $datasource_import->status = 1;
            $datasource_import->save();
            foreach ($csv_data as $key => $row){
                $is_last = false;
                $iterator ++;
                if( $iterator === count($csv_data) ) {
                    $is_last = true;
                }
                try {
                    $lead_data = array();
                    foreach ( $fields_data as $key_ => $field_ ) {
                        if( ( $field_['id_field'] !== 'ignore' ) && ( $row[$key_] !== '' ) ) {
                            $lead_data[$field_['id_field']] = $row[$key_];
                        }
                    }
                    ProcessCsvImportRegisters::dispatch( $lead_data, $datasource_import->data_source_id, $datasource_import->company_id, $datasource_import->id, $is_last);
                }catch ( \Exception $e){
                    $error = json_encode(
                        array(
                            'line'    => $e->getLine(),
                            'code'    => $e->getCode(),
                            'file'    => $e->getFile(),
                            'message' => $e->getMessage(),
                        )
                    );
                    self::store_fail_row($row,$this->datasource_import_id, $error, $is_last );
                }

                $totals['success'] ++;
            }


        }catch (\Exception $e) {
            $objLogRegister = json_encode(
                array(
                    'line'    => $e->getLine(),
                    'code'    => $e->getCode(),
                    'file'    => $e->getFile(),
                    'message' => $e->getMessage(),
                )
            );
            $datasource_import->status = 3;
            $datasource_import->info = json_encode( $objLogRegister );
            $datasource_import->save();
        }

    }

    private static function store_fail_row($csv_row, $datasource_import_id, $error, $is_last) {
        $objLogRegister = array(
            'status_code' => 4 ,
            'source' => 'csv_file',
            'data_source_id' => null,
            'request' => json_encode( $csv_row ),
            'lead_id' => null,
            'status_text' => 'Error al procesar el registro',
            'data_source_register_id' => null,
            'error' => $error,
            'datasource_import_id' => $datasource_import_id,
        );
        DatasourceImportRegisters::create($objLogRegister);
        if( $is_last ){
            DatasourceImport::where('id',$datasource_import_id)->update(['status'=>2]);
        }
    }

}
