<?php

namespace App\Http\Controllers\Webhook;

use App\Helpers\Emails\EmailTriggersServices;
use App\Helpers\Notifications\NotificationServices;
use App\Helpers\Registers\RegisterService;
use App\Http\Controllers\Controller;
use App\Models\Admin\DataSource;
use App\Models\Admin\DataSourceRegister;
use App\Models\Admin\DataSourceRegisterDetail;
use App\Models\Admin\LogRegisters;
use Illuminate\Http\Request;

class ApiWebhookController extends Controller {

    public function store( Request $request ) {

        //Company $company, DataSource $dataSource,
        $data              = $request->all(); //Get request body data
        $objLogRegister = array(
            'status_code' => 0 ,
            'source' => 'api',
            'data_source_id' => null,
            'request' => json_encode( $data ),
            'lead_id' => null,
            'data_source_register_id' => null,
            'error' => null,
        );
        try{
            //Get Datasource ID
            if( !isset( $data['eventId'] ) ) {
                $objLogRegister['status_code'] = 5 ;
                $objLogRegister['status_text'] = 'No se recibió el parametro eventId ';
                $logRegister_created = LogRegisters::create($objLogRegister); //uncomment
                return response()->json( $objLogRegister );
            }
            //Validate datasource

            $dataSource = DataSource::find( $data['eventId'] );
            if( ! $dataSource ) {
                $objLogRegister['status_code'] = 5 ;
                $objLogRegister['status_text'] = 'El datasource no existe';
                $logRegister_created = LogRegisters::create($objLogRegister); //uncomment
                return response()->json( $objLogRegister );
            }
            $company = $dataSource->company;
            $data_fields = $data ['values'];

            $form_answers_processed = RegisterService::get_responses($data_fields);


            //Save or update the lead
            $lead_ = RegisterService::save_or_update_lead( $form_answers_processed['lead_fields'], $company->id );
            //Create datasource register

           $dataSourceRegister = DataSourceRegister::create( [
                'lead_id' => $lead_->id,
                'data_source_id' => $dataSource->id,
                'source' => 'api'
            ] );

            $objLogRegister['lead_id'] = $lead_->id;
            $objLogRegister['data_source_register_id'] = $dataSourceRegister->id;
            $objLogRegister['data_source_id'] = $dataSource->id;
            foreach ( $form_answers_processed['custom_fields'] as $custom_field_key => $custom_field_value ) {

                DataSourceRegisterDetail::create([
                    'data_source_register_id' => $dataSourceRegister->id,
                    'id_field' => $custom_field_key ,
                    'value' => $custom_field_value
                ]);
            }



            $objLogRegister['status_text'] = 'Dato almacenado correctamente';
            $objLogRegister['status_code'] =  3 ;

            $logRegister_created = LogRegisters::create($objLogRegister);
            $input_fields = array_merge($form_answers_processed['lead_fields'], $form_answers_processed['custom_fields']);
            //Send email notifications
            EmailTriggersServices::process_triggers($company->id, $dataSource->id, $lead_, $dataSourceRegister->id, $input_fields);
            NotificationServices::process($company->id, $dataSource->id, $input_fields, $dataSource->name);
            return response()->json( $logRegister_created );

        } catch ( \Exception $e ) {
            $objLogRegister['error'] = json_encode(
                array(
                    'line'    => $e->getLine(),
                    'code'    => $e->getCode(),
                    'file'    => $e->getFile(),
                    'message' => $e->getMessage(),
                )
            );
            $objLogRegister['status_text'] = 'Error al procesar la petición';
            $objLogRegister['status_code'] =  4 ; //Change this response because generate security issue
            $logRegister_created = LogRegisters::create($objLogRegister);

            return response()->json( $logRegister_created,400 );
        }



    }




}
