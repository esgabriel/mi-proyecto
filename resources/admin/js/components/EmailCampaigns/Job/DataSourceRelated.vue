<template>
    <div>
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4 class="card-title">Fuentes de datos</h4>
                <div>
                    <button class="btn btn-sm btn-success" v-on:click="open_modal()" > Agregar </button>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-condensed table-bordered">
                    <tr>
                        <th>Fuente de datos</th>
                        <th>-</th>
                    </tr>
                    <tr v-for="rule_ in email_campaign_rules">
                        <td>{{rule_.data_source.name}}</td>
                        <td>
                            <button class="btn btn-sm btn-danger" v-on:click="remove_rule(rule_.id)"> Eliminar </button>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- The AddRule Modal -->
        <div class="modal fade" id="formAddRule">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h5 class="modal-title">Relacionar fuente de datos</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <i class="anticon anticon-close"></i>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <div class="modal-body">
                            <table class="table table-condensed table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>-</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="data_source in data_sources">
                                        <td>{{data_source.name}}</td>
                                        <td> <button class="btn btn-xs btn-success" v-on:click="store(data_source)">Seleccionar</button> </td>
                                    </tr>
                                </tbody>
                            </table>
                            <!-- Modal footer -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>


    </div>
</template>

<script>
export default {
    props:{
        id_email_campaign:{
            required: true
        },
        data_sources:{
            require:true
        },
        url_end_point:{
            type: String,
            require: true
        },
        type:{
            type: String,
            require: true
        }
    },
    data(){
        return{
            errors:[],
            fields:[],
            updating: false,
            email_campaign_rules:[],
        }
    },
    methods:{
        async list_campaign_data_source(){
            let url = `${this.url_end_point}/email-campaigns/${this.id_email_campaign}/rules/`;
            let rules = await axios.get(url);
            this.email_campaign_rules = rules.data;
        },
        async remove_rule(id){
            let url = `${this.url_end_point}/email-campaigns/${this.id_email_campaign}/rules/${id}`;
            let rules = await axios.delete(url);
            this.list_campaign_data_source();
        },
        open_modal(){
            this.modal.show();
        },
        store( data_source ) {
            this.errors.rules = [];
            axios.post(`${this.url_end_point}/email-campaigns/${this.id_email_campaign}/rules/` , {
                'type_rule':'job',
                'data_source_id': data_source.id
            } )
                .then(response => {
                    this.process_axios_response( response );
                })
                .catch( error => {
                    this.process_axios_response_errors( error );
                });
        },
        process_axios_response( response ){
            console.log('Process Axios response')
            console.log(response)
            if ( response.data.code === 1 ) {
                this.modal.hide();
                this.list_campaign_data_source();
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
            this.errors.push( error.response );
        },
        /*reset_form(){
            this.email_campaign_rule = {
                meta_rules:{}
            }
            this.updating = false;
        },

        store() {
            this.errors.rules = [];
            axios.post(`${this.url_end_point}/email-campaigns/${this.id_email_campaign}/rules/` , this.email_campaign_rule )
                .then(response => {
                    this.process_axios_response( response );
                })
                .catch( error => {
                    this.process_axios_response_errors( error );
                });
        },

        get_data_source_fields(event) {
            this.get_fields_list(event.target.value)
        },

        async get_fields_list(event_id){
            let url = `${this.url_end_point}/data-sources/${event_id}/fields`;
            let field_responses = await axios.get(url);
            this.fields = field_responses.data;
        },

        async list_datasources() {
            let url = `${this.url_end_point}/email-campaigns/${this.id_email_campaign}/rules/`;
            let rules = await axios.get(url);
            this.email_campaign_rules = rules.data;
        },

        async edit_rule(id){
            let url = `${this.url_end_point}/email-campaigns/${this.id_email_campaign}/rules/${id}`;
            let rules = await axios.get(url);
            this.updating = true;
            this.email_campaign_rule = rules.data;
            this.open_modal();
            ///this.list_rules();
        },
        update(){
            this.errors = [];
            axios.put( `${this.url_end_point}/email-campaigns/${this.id_email_campaign}/rules/${this.email_campaign_rule.id}`, this.email_campaign_rule) .then( response => {
                this.process_axios_response( response );
            })
                .catch( error => {
                    this.process_axios_response_errors( error );
                });
        }*/
    },

    mounted() {
        const vm = this;
        //Update on close add and edit
        /* let elModal = $('#formAddRule');
       elModal.on('hidden.bs.modal', function (event) {
            console.log("Close");
            vm.reset_form();
        })*/
        this.modal = new bootstrap.Modal( document.querySelector('#formAddRule'), {});
        this.list_campaign_data_source();
    }
}
</script>
