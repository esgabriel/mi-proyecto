<template>
    <div>
        <h1 class="text-center">Editar fuente de datos</h1>
        <div class="buttons-content mb-2 d-flex justify-content-between">
            <!-- Button to cancel -->
            <button type="button" class="btn btn-warning" v-on:click="go_back()">
                Cancelar
            </button>
            <!-- Button to save -->
            <button type="button" class="btn btn-success" v-on:click="update_data_source()" id="trigger-loading" >
                <i class="anticon anticon-loading m-r-5"></i>
                <span>Guardar</span>
            </button>
        </div>
        <div class="alert alert-success" v-for="success in this.success">
            {{ success }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <hr>
<!--        <em>{{ obj_data_source}}</em>-->
        <div class="d-flex">
            <ul class="nav nav-tabs flex-column" id="myTabVertical" role="tablist">
                <li class="nav-item">
                    <a class="nav-link" id="home-tab-vertical" data-toggle="tab" href="#general-data" role="tab" aria-controls="form-content-tab" aria-selected="true">Datos generales</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="home-tab-vertical" data-toggle="tab" href="#form-content-tab" role="tab" aria-controls="form-content-tab" aria-selected="true">Formulario</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="profile-tab-vertical" data-toggle="tab" href="#notification-tab" role="tab" aria-controls="notification-tab" aria-selected="false">Notificaciones</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="contact-tab-vertical" data-toggle="tab" href="#import-tab" role="tab" aria-controls="import-tab" aria-selected="false">Importar</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="contact-tab-vertical" data-toggle="tab" href="#typeform" role="tab" aria-controls="api-tab" aria-selected="false">Typeform</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="contact-tab-vertical" data-toggle="tab" href="#aiwifi-tab" role="tab" aria-controls="api-tab" aria-selected="false">Aiwifi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="contact-tab-vertical" data-toggle="tab" href="#api-tab" role="tab" aria-controls="api-tab" aria-selected="false">API</a>
                </li>
            </ul>
            <div class="tab-content m-l-15 flex-grow-1 " id="myTabContentVertical">
                <div class="tab-pane fade" id="general-data" role="tabpanel" aria-labelledby="general-data">
                    <data-source-edit-general
                        :data_source="obj_data_source"
                        :end_point="end_point"
                        :brands="brands"
                        :company_id="company_id"
                    >
                    </data-source-edit-general>
                </div>
                <div class="tab-pane fade" id="form-content-tab" role="tabpanel" aria-labelledby="home-tab-vertical">
                    <data-source-edit-form
                        :data_source="obj_data_source"
                        :end_point="end_point"
                        :custom_fields="custom_fields"
                    >

                    </data-source-edit-form>
                </div>
                <div class="tab-pane fade" id="notification-tab" role="tabpanel" aria-labelledby="profile-tab-vertical">
                    <data-source-notifications
                        :data_source="obj_data_source"
                        :end_point="end_point"
                        :custom_fields="custom_fields"
                        :company_id="company_id"
                    >

                    </data-source-notifications>
                </div>
                <div class="tab-pane fade" id="import-tab" role="tabpanel" aria-labelledby="contact-tab-vertical">
                    <data-source-import
                        :data_source="obj_data_source"
                        :end_point="end_point"
                        :custom_fields="custom_fields"
                        :company_id="company_id" >

                    </data-source-import>

                </div>
                <div class="tab-pane fade" id="export-tab" role="tabpanel" aria-labelledby="contact-tab-vertical">
                    <h2>Exportar</h2>
                </div>
                <div class="tab-pane fade" id="typeform" role="tabpanel" aria-labelledby="contact-tab-vertical">
                    <data-source-edit-typeform-integration
                        :data_source="obj_data_source"
                        :end_point="end_point"
                        :company_id="company_id"
                        :end_point_type_form="end_point_type_form"
                        :company_integrations="company_integrations"
                    >

                    </data-source-edit-typeform-integration>
                </div>
                <div class="tab-pane fade" id="aiwifi-tab" role="tabpanel" aria-labelledby="contact-tab-vertical">
                    <data-source-aiwifi-integration
                        :data_source="obj_data_source"
                        @update_data_source="update_data_source"
                        :end_point_aiwifi="end_point_aiwifi"
                    ></data-source-aiwifi-integration>

                </div>
                <div class="tab-pane fade" id="api-tab" role="tabpanel" aria-labelledby="contact-tab-vertical">
                    <div class="card">
                        <div class="card-body">
                            <span>Se debe enviar una petición de la siguiente manera:</span>
                            <br>
                            <span>Url:</span>
                            <br>
                            <span>Type: POST</span>
                            <br>
                            <span>Content-Type: application/json</span>
                            <br>
                            <span>Data:</span>
                            <span>&nbsp;{</span>
                            <br>
                            <span>&nbsp;&nbsp;"values": {</span>
                            <div v-for="custom_field in data_source.custom_fields" class="labels">
                                <span>"{{custom_field.id}}":"{{custom_field.label}}"</span>
                            </div>
                            <span>&nbsp;&nbsp;},</span>
                            <br>
                            <span>&nbsp;&nbsp;"eventID": {{this.data_source.id}},</span>
                            <br>
                            <span>&nbsp;&nbsp;"APIClient" : “Cliente de donde se envie la información (WebForm,APMovil...etc)”</span>
                            <br>
                            <span>&nbsp;}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import DataSourceEditTypeformIntegration from "./DataSourceEditTyformIntegration";
export default {
    name: 'DataSourceEditMainComponent',
    components: {DataSourceEditTypeformIntegration},
    props: {
        end_point:{
            type: String,
            require: true
        },
        data_source:{
            require: true
        },
        company_id:{
            type: Number,
            require: true
        },
        base_url:{
            type: String,
            require: true
        },
        webhook_url:{
            type: String,
            require: true
        },
       end_point_type_form:{
            type: String,
            require: true
        },
        end_point_aiwifi:{
            type: String,
            require: true
        },
        company_integrations:{
            require:true
        },
        /*end_point_api:{
            type: String,
            require: true
        },*/
        brands:{
            type: Array,
            require: true
        },
        custom_fields:{
            type: Array,
            require: true
        }
    },
    data(){
        return{
            obj_data_source : this.data_source,
            url_end_point: this.end_point + '/companies/' + this.company_id,
            url_import_csv: this.base_url + '/companies/' + this.company_id + '/data-sources/' + this.data_source.id + '/import/csv',
            csrf_token:'',
            errors:[],
            success:[]
        }
    },
    methods:{
        update_data_source(){
          console.log('Update main datasource');
          axios.put( this.end_point + '/companies/' + this.company_id + '/data-sources/' + this.data_source.id, this.data_source) .then( response => {
              this.process_axios_response( response );
              //window.location.href = this.views_url + '/companies/' + this.company_id + '/data-sources/';
          })
          .catch( error => {
              this.process_axios_response_errors( error );
          });
        },
        process_axios_response( response ){
            if ( response.data.code === 1 ) {
                //this.modal.hide();
                //this.reset_form();
                console.log('guardado exitosamente')
                this.success.push('Guardado exitosamente')
            } else{
                if( response.data.hasOwnProperty('messages') ) {
                    this.errors = response.data.messages;
                } else {
                    this.errors.push('Ocurrió un error, por favor valida tus datos');
                }
            }
        },
        process_axios_response_errors( error ) {
            this.errors.push( error.response.data.data );
        },
        go_back() {
            window.location.href = '/console/' + 'companies/' + this.company_id + '/data-sources';
        },
    },
    mounted() {
        let token = document.querySelector("[name='csrf-token']").getAttribute('content');
        this.csrf_token = token;
    }
}
</script>
