<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Company;
use Illuminate\Http\Request;
use App\Helpers\TypeForm\Form;
class TypeFormController extends Controller {

    public function list( $company ) {

        //$company = Company::find($id_company);
        //Get data from company
        //Get typeform integration

        $acces_token = "AQUI_VA_EL_TOKEN";
        $client = new Form($acces_token);
        return response()->json($client->lists());
    }

    public function detail (Company $company, $id_form){
        $integrations = json_decode( $company->integrations , true);
        if ( isset( $integrations['type_form']['key'] ) ) {
            try {
                $client = new Form($integrations['type_form']['key']);
                $form =  $client->get($id_form);
                $questions = array();
                foreach ( $form['fields'] as $question ){
                    $questions[] = [
                        'id_tf' => $question['id'],
                        'label' => $question['title'],
                    ];
                }
                return response()->json( ['code'=>1, 'data'=> $questions ]);
            } catch (\Exception $e){
                return response()->json(['code'=>0, 'message' => 'Ocurrio un error valida el id del formulario', 'error'=> $e->getMessage()]);
            }
        }
        return response()->json(['code'=>0, 'message' => 'No se encontró una configuración de typeform para esta compañia']);

    }

}
