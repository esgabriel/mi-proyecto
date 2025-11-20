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

class AiWifiController extends Controller {

    public function store( Request $request ) {

        //Company $company, DataSource $dataSource,
        $data              = $request->all(); //Get request body data
        $objLogRegister = array(
            'status_code' => 0 ,
            'source' => 'aiwifi',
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
            $lead_fields = array(
                'email'        => ( isset( $data ['values']['user']['email']) ) ? $data ['values']['user']['email'] : null,
                'phone'        => ( isset( $data ['values']['user']['phone']) ) ? $data ['values']['user']['phone'] : null ,
                'name'         => ( isset( $data ['values']['user']['name']) ) ? $data ['values']['user']['name'] : null ,
                'birthday'     => ( isset( $data ['values']['user']['birthdate']) ) ? $data ['values']['user']['birthdate'] : null ,
                'mac'          => ( isset( $data ['values']['user']['mac']) ) ? $data ['values']['user']['mac'] : null ,
                'gender'       => ( isset( $data ['values']['user']['gender']) ) ? $data ['values']['user']['gender'] : null ,
                'postal_code'  => ( isset( $data ['values']['user']['postal_code']) ) ? $data ['values']['user']['postal_code'] : null,

            );

            //Save or update the lead
            $lead_ = RegisterService::save_or_update_lead( $lead_fields, $company->id );
            //Create datasource register

            $dataSourceRegister = DataSourceRegister::create( [
                'lead_id' => $lead_->id,
                'data_source_id' => $dataSource->id,
                'source' => 'aiwifi'
            ] );

            $objLogRegister['lead_id'] = $lead_->id;
            $objLogRegister['data_source_register_id'] = $dataSourceRegister->id;
            $objLogRegister['data_source_id'] = $dataSource->id;

            foreach ( $data['values']['connection'] as $custom_field_key => $custom_field_value ) {
                DataSourceRegisterDetail::create([
                    'data_source_register_id' => $dataSourceRegister->id,
                    'id_field'                => 'wifi_' . $custom_field_key ,
                    'value'                   =>  $custom_field_value
                ]);
            }

            $objLogRegister['status_text'] = 'Dato almacenado correctamente';
            $objLogRegister['status_code'] =  3 ;

            $logRegister_created = LogRegisters::create($objLogRegister);
            $input_fields = array_merge($lead_fields, array());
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
