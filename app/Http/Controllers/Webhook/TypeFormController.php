<?php
namespace App\Http\Controllers\Webhook;

use App\Helpers\Emails\EmailTriggersServices;
use App\Helpers\Notifications\NotificationServices;
use App\Helpers\Registers\RegisterService;
use App\Http\Controllers\Controller;
use App\Models\Admin\Company;
use App\Models\Admin\DataSource;
use App\Models\Admin\DataSourceRegister;
use App\Models\Admin\DataSourceRegisterDetail;
use App\Models\Admin\Lead;
use App\Models\Admin\LogRegisters;
use Illuminate\Http\Request;

class TypeFormController extends Controller {

    public function store( $company, $dataSource, Request $request) {
        //Receiving request
        $data              = $request->all(); //Get request body data
        $objLogRegister = array(
            'status_code' => 0 ,
            'source' => 'type_form',
            'data_source_id' => null,
            'request' => json_encode( $data ),
            'lead_id' => null,
            'data_source_register_id' => null,
            'error' => null,
        );

        try{
            //Validate company
            $company    = Company::find($company);
            $dataSource = DataSource::find($dataSource);

            if( ! $company ) {
                $objLogRegister['status_code'] = 5 ;
                $objLogRegister['status_text'] = 'La compañía no existe';
                 $logRegister_created = LogRegisters::create($objLogRegister); //uncomment
                return response()->json( $logRegister_created );
            }

            //Validate datasource
            if( ! $dataSource ) {
                $objLogRegister['status_code'] = 5 ;
                $objLogRegister['status_text'] = 'El datasource no existe';
                $logRegister_created = LogRegisters::create($objLogRegister); //uncomment
                return response()->json( $logRegister_created );
            }

            //Process request
            $custom_fields     = json_decode( $dataSource['custom_fields'], true ); //Get custom fields array from data source
            $typeform_response = $data['form_response']; //Get response form data from typeform
            $typeform_answers  = $typeform_response['answers']; //Get answers list from typeform

            //Process typeform Data and relating with Hangar Fields
            $form_answers_processed = self::get_typeform_responses( $typeform_answers, $custom_fields); //Array to save answers with form related
            //Save or update the lead
            $lead_ = RegisterService::save_or_update_lead( $form_answers_processed['lead_fields'], $company->id );
            //Create datasource register

            $dataSourceRegister = DataSourceRegister::create( [
                'lead_id' => $lead_->id,
                'data_source_id' => $dataSource->id,
                'source' => 'type-form'
            ] );

            $objLogRegister['lead_id'] = $lead_->id;
            $objLogRegister['data_source_register_id'] = $dataSourceRegister->id;
            $objLogRegister['data_source_id'] = $dataSource->id;

            //Store custom fields
            //$temp_fields_save = array();
            foreach ( $form_answers_processed['custom_fields'] as $custom_field_key => $custom_field_value ) {

                DataSourceRegisterDetail::create([
                    'data_source_register_id' => $dataSourceRegister->id,
                    'id_field' => $custom_field_key ,
                    'value' => $custom_field_value
                ]);
            }

            $objLogRegister['status_text'] = 'Dato almacenado correctamente';
            $objLogRegister['status_code'] =  3 ;

            $input_fields = array_merge($form_answers_processed['lead_fields'], $form_answers_processed['custom_fields']);
            EmailTriggersServices::process_triggers($company->id, $dataSource->id, $lead_, $dataSourceRegister->id, $input_fields);
            NotificationServices::process($company->id, $dataSource->id, $input_fields, $dataSource->name);

           // return response()->json( $form_answers_processed );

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

        }

        $logRegister_created = LogRegisters::create($objLogRegister); //uncomment

        return response()->json( $objLogRegister );
    }




    /**
     * Search question related with a type form id and return the Hangar data source field id
     *
     * @param string $typeform_id id of typeform
     * @param array $custom_fields array of custom fields for the current datasource
     * @return string Hangar field id
     */
    public static function get_data_source_field_id(string $typeform_id, array $custom_fields ): string {
        //echo '<br> Type Form ID: '. $typeform_id .' <br>';
        foreach ( $custom_fields as $custom_field ) {
            if ( isset( $custom_field['tf'] ) && ( $custom_field['tf'] === $typeform_id ) ) {
                return $custom_field['id'];
            }
        }
        return 'false';
        //echo 'Type Form ID: '. $typeform_id .' <br>';
    }

    /**
     * Process the answers type form node, and return an array
     * with the Hangar custom fields separated by Lead fields and custom_fields
     *
     * @param array $typeform_answers Typeform answers array
     * @param array $custom_fields Datasource custom fields
     * @return array|array[] Result arrays with Leads fields and custom fields to insert into database
     */
    private static function get_typeform_responses(array $typeform_answers, array $custom_fields): array
    {
        $form_answers_processed = array(
            'lead_fields'    => array(),
            'custom_fields'  => array()
        );
        foreach ($typeform_answers as $typeform_answer) {
            $value_ = '';
            switch ($typeform_answer['type']) {
                case 'choice':
                    if (isset($typeform_answer[$typeform_answer['type']]['label'])) {
                        $value_ = $typeform_answer[$typeform_answer['type']]['label'];
                    } elseif (isset($typeform_answer[$typeform_answer['type']]['other'])) {
                        $value_ = $typeform_answer[$typeform_answer['type']]['other'];
                    }
                    break;
                case 'choices':
                    $value_ = implode('|',$typeform_answer[$typeform_answer['type']]['labels']);
                    break;
                default:
                    $value_ = $typeform_answer[$typeform_answer['type']];
                    break;
            }

            //Find Hangar custom_field
            $data_source_field_id = self::get_data_source_field_id( $typeform_answer['field']['id'], $custom_fields );
            if ( $data_source_field_id !== 'false' ) {
                //Getting lead fields
                if( strpos( $data_source_field_id, 'lead_' ) !== false ) {
                    $form_answers_processed['lead_fields'][ str_replace('lead_','', $data_source_field_id) ] = $value_;
                } else {
                    $form_answers_processed['custom_fields'][$data_source_field_id] = $value_;
                }

            }
        }

        return $form_answers_processed;
    }




}
