<template>
    <div>
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4 class="card-title">Reglas de envío</h4>
                <div>
                    <button class="btn btn-sm btn-success" v-on:click="open_modal()" > Agregar regla </button>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-condensed table-bordered">
                    <tr>
                        <th>Fuente de datos</th>
                        <th>Regla</th>
                        <th>Pregunta</th>
                        <th>Condición</th>
                        <th>Valor</th>
                        <th>-</th>
                    </tr>
                    <tr v-for="rule_ in email_campaign_rules">
                        <td>{{rule_.data_source.name}}</td>
                        <td>{{rule_.type_rule}}</td>
                        <td>{{rule_.field_id}}</td>
                        <td>{{rule_.condition}}</td>
                        <td>{{rule_.value}}</td>
                        <td>
                            <button class="btn btn-sm btn-danger" v-on:click="remove_rule(rule_.id)"> Eliminar </button>
                            <button class="btn btn-sm btn-warning" v-on:click="edit_rule(rule_.id)"> Editar </button>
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
                        <h5 class="modal-title">Agregar regla de envío</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <i class="anticon anticon-close"></i>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <div class="modal-body">
                        <!--                        <div class="alert alert-danger" v-for="error in this.errors">
                                                    {{ error }}
                                                </div>-->
                        <div>
                            <div class="form-group">
                                <label> Fuente de datos</label>
                                <select name="type" id="type" class="form-control" v-model="email_campaign_rule.data_source_id" @change="get_data_source_fields($event)">
                                    <option></option>
                                    <option v-bind:value="data_source.id" v-for="data_source in data_sources" > {{data_source.name}}</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label> Tipo de regla {{type}}</label>
                                <select name="type" id="type" class="form-control" v-model="email_campaign_rule.type_rule" >
                                    <option value="question"> Valor de pregunta</option>
                                    <option value="birthday" v-if="type === 'job'"> Cumpleaños</option>
                                    <option value="first-visit" v-if="type === 'job'"> Primera visita</option>
                                    <option value="last-visit" v-if="type === 'job'"> Última visita</option>

                                    <option value="frequency" v-if="type === 'trigger'" > Frecuencia</option>
                                    <option value="frequency_time" v-if="type === 'trigger'" > Frecuencia en un periodo de tiempo</option>
                                    <option value="frequency_recurrent" v-if="type === 'trigger'" > Frecuencia recurrente</option>
                                    <option value="frequency_recurrent_time" v-if="type === 'trigger'" > Frecuencia recurrente en un periodo de tiempo</option>
                                </select>
                            </div>


                            <div class="form-group" v-if="email_campaign_rule.type_rule === 'question'">
                                <label> Pregunta </label>
                                <select name="type" id="type" class="form-control" v-model="email_campaign_rule.field_id" >
                                    <option v-bind:value="field.id" v-for="field in fields" > {{field.label}}</option>
                                </select>
                            </div>

                            <div v-if=" ['question', 'frequency', 'frequency_time', 'frequency_recurrent', 'frequency_recurrent_time' ].includes(email_campaign_rule.type_rule) ">
                                <div class="form-group">
                                    <label> Condición </label>
                                    <select name="type" id="type" class="form-control" v-model="email_campaign_rule.condition" >
                                        <option value="equal">Igual</option>
                                        <option value="in">Lista</option>
                                        <option value="different">Diferente</option>
                                        <option value="mayor">Mayor</option>
                                        <option value="menor">Menor</option>
                                        <option value="between">Entre</option>
                                        <option value="contain">Contiene</option>
                                    </select>
                                    </div>
                                    <div class="form-group">
                                        <label >Valor a comparar <br>
                                            <span class="small text-muted" v-if="email_campaign_rule.condition === 'in'">Inserta el conjunto de valores a tomar en cuenta para la comparación. Deben estar separados por (,) sin espacion Ejemp. 1,2,hola,perro</span>
                                            <span class="small text-muted" v-if="email_campaign_rule.condition === 'between'">Inserta el par de valores a tomar en cuenta para la comparación. Deben estar separados por (,) Ejemp. 1,2 <br> En caso de campos Date el formato debe ser YYYY-mm-dd ejemplo: 2018-01-01,2018-01-31 </span>
                                            <span class="small text-muted" v-if="email_campaign_rule.condition === 'contain'">Inserta el o conjunto de valores a tomar en cuenta para la comparación. Deben estar separados por (,) sin espacion Ejemp. 1,2,hola,perro</span>
                                        </label>

                                        <input type="text" class="form-control" id="value" name="value" v-model="email_campaign_rule.value"  placeholder="Value" >
                                    </div>
                            </div>


                            <div class="form-group" v-if="email_campaign_rule.type_rule === 'frequency_time' || email_campaign_rule.type_rule === 'frequency_recurrent_time'">
                                <label >Periodo de tiempo en días</label>
                                <input type="text" class="form-control" id="value" name="value" v-model="email_campaign_rule.meta_rules.time"  placeholder="Value" >
                            </div>
                            <div class="row"  v-if="email_campaign_rule.type_rule === 'frequency_recurrent' || email_campaign_rule.type_rule === 'frequency_recurrent_time'">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label >Frecuencia de inicio</label>
                                        <input type="text" class="form-control" id="value" name="value" v-model="email_campaign_rule.meta_rules.start"  placeholder="Value" >
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label >Frecuencia de Fin</label>
                                        <input type="text" class="form-control" id="value" name="value" v-model="email_campaign_rule.meta_rules.end"  placeholder="Value" >
                                    </div>
                                </div>
                            </div>

                            <!-- Modal footer -->
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                                <button type="button" class="btn btn-warning" v-if="updating" v-on:click="update()"  > Actualizar</button>
                                <button type="button" class="btn btn-primary" v-else v-on:click="store()">Guardar</button>
                            </div>
                        </div>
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
            email_campaign_rules:[],
            email_campaign_rule:{
                meta_rules:{}
            },
            fields:[],
            updating: false,
        }
    },
    methods:{

        reset_form(){
            this.email_campaign_rule = {
                meta_rules:{}
            }
            this.updating = false;
        },
        open_modal(){
            this.modal.show();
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
        process_axios_response( response ){
            console.log('Process Axios response')
            console.log(response)
            if ( response.data.code === 1 ) {
                this.modal.hide();
                this.list_rules();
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
        get_data_source_fields(event) {
            this.get_fields_list(event.target.value)
        },

        async get_fields_list(event_id){
            let url = `${this.url_end_point}/data-sources/${event_id}/fields`;
            let field_responses = await axios.get(url);
            this.fields = field_responses.data;
        },

        async list_rules() {
            let url = `${this.url_end_point}/email-campaigns/${this.id_email_campaign}/rules/`;
            let rules = await axios.get(url);
            this.email_campaign_rules = rules.data;
        },
        async remove_rule(id){
            let url = `${this.url_end_point}/email-campaigns/${this.id_email_campaign}/rules/${id}`;
            let rules = await axios.delete(url);
            this.list_rules();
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
        }
    },

    mounted() {
        const vm = this;
        //Update on close add and edit
        let elModal = $('#formAddRule');
        elModal.on('hidden.bs.modal', function (event) {
            console.log("Close");
            vm.reset_form();
        })
        this.modal = new bootstrap.Modal( document.querySelector('#formAddRule'), {});
        this.list_rules();
    }
}
</script>
