<template>
    <div>
        <div class="buttons-content mb-2 d-flex justify-content-between">
            <!-- Button to cancel -->
            <button type="button" class="btn btn-warning" >
                Cancelar
            </button>
            <!-- Button to save -->
            <button type="button" class="btn btn-success" v-on:click="update()" id="trigger-loading" >
                <i class="anticon anticon-loading m-r-5"></i>
                <span>Guardar</span>
            </button>
        </div>
        <hr>
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="data-tab" data-toggle="tab" href="#data" role="tab" aria-controls="home" aria-selected="true">Datos</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="cuppon-tab" data-toggle="tab" href="#cuppon" role="tab" aria-controls="profile" aria-selected="false">Cupón</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="html-tab" data-toggle="tab" href="#html" role="tab" aria-controls="contact" aria-selected="false">HMTL</a>
            </li>
        </ul>
        <div class="tab-content m-t-15" id="myTabContent">
            <div class="tab-pane fade show active" id="data" role="tabpanel" aria-labelledby="home-tab">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Datos generales</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label> Estado </label>
                                    <select name="type" id="type" class="form-control" v-model="email_campaign.status">
                                        <option value="enable">Activado</option>
                                        <option value="send">Disabled</option>
                                        <option value="draft">Draft</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="name">Nombre de la campaña</label>
                                    <input type="text" class="form-control" maxlength="150" id="name" name="name" placeholder="Nombre" required v-model="email_campaign.name">
                                </div>
                                <div class="form-group" >
                                    <label> Dias a tomar en cuenta:</label>
                                    <input type="text" v-model="email_campaign.when_send" class="form-control" >
                                    <small class="text-muted"> Días a tomar en cuenta para las reglas. Para los cumpleaños son los días con anticipación donde se enviará el email</small>
                                </div>
                            </div>
                        </div>
                        <email-campaign-job-data-source
                            :id_email_campaign="email_campaign.id"
                            :data_sources="data_sources"
                            :url_end_point="url_end_point"
                            type="job"
                        >
                        </email-campaign-job-data-source>
                    </div>
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title"> Regla </h4>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label> Tipo de regla </label>
                                    <select name="type_rule" id="type_rule" class="form-control" v-model="email_campaign.meta_rule.type_rule" >
                                        <option value="question"> Valor de pregunta</option>
                                        <option value="birthday"> Cumpleaños</option>
                                        <option value="first-visit"> Primera visita</option>
                                        <option value="last-visit"> Última visita</option>
                                    </select>
                                </div>

                                <div class="form-group" v-if="email_campaign.meta_rule.type_rule === 'question'">
                                    <label> Pregunta </label>
                                    <select name="type_rule" id="type_rule" class="form-control" v-model="email_campaign.meta_rule.field_id" >
                                        <option v-bind:value="field.id_field" v-for="field in fields" > {{field.label}}</option>
                                    </select>
                                </div>

                                <div v-if="email_campaign.meta_rule.type_rule === 'question' ">

                                    <div class="form-group">
                                        <label> Condición </label>
                                        <select name="type" id="type" class="form-control" v-model="email_campaign.meta_rule.condition" >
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
                                            <span class="small text-muted" v-if="email_campaign.meta_rule.condition === 'in'">Inserta el conjunto de valores a tomar en cuenta para la comparación. Deben estar separados por (,) sin espacion Ejemp. 1,2,hola,perro</span>
                                            <span class="small text-muted" v-if="email_campaign.meta_rule.condition === 'between'">Inserta el par de valores a tomar en cuenta para la comparación. Deben estar separados por (,) Ejemp. 1,2 <br> En caso de campos Date el formato debe ser YYYY-mm-dd ejemplo: 2018-01-01,2018-01-31 </span>
                                            <span class="small text-muted" v-if="email_campaign.meta_rule.condition === 'contain'">Inserta el o conjunto de valores a tomar en cuenta para la comparación. Deben estar separados por (,) sin espacion Ejemp. 1,2,hola,perro</span>
                                        </label>

                                        <input type="text" class="form-control" id="value" name="value" v-model="email_campaign.meta_rule.value"  placeholder="Value" >
                                    </div>

                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="cuppon" role="tabpanel" aria-labelledby="profile-tab">
                En construcción
            </div>
            <div class="tab-pane fade" id="html" role="tabpanel" aria-labelledby="contact-tab">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="">From name:</label>
                            <input type="text" class="form-control" v-model="email_campaign.email_content.from_name">
                        </div>
                        <div class="form-group">
                            <label for="">From email:</label>
                            <input type="text" class="form-control" v-model="email_campaign.email_content.from_email">
                        </div>
                        <div class="form-group">
                            <label for="">Subject:</label>
                            <input type="text" class="form-control" v-model="email_campaign.email_content.subject">
                        </div>
                        <div class="form-group">
                            <label for="">Preview:</label>
                            <input type="text" class="form-control" v-model="email_campaign.email_content.preview">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div id="summernote" v-html="email_campaign.email_content.html">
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
        email_campaign:{
            require:true
        },
        company_id:{
            require:true
        },
        data_sources:{
            require:true
        },
        fields:{
            require:true
        },
        end_point:{
            type: String,
            require: true
        },

    },
    data(){
        return{
            obj_email_campaign : this.email_campaign,
            url_end_point: this.end_point + '/companies/' + this.company_id,
            errors:[],
            success:[],
        }
    },
    methods:{
        update(){
            this.errors = [];
            let html = $('#summernote').summernote('code');
            this.obj_email_campaign.email_content.html = html;
            axios.put( `${this.url_end_point}/email-campaigns/jobs/${this.obj_email_campaign.id}`, this.obj_email_campaign)
                .then( response => {
                    this.process_axios_response( response );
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
        }

    },
    mounted() {
        const vm_edit = this;
        $(document).ready(function() {
            $('#summernote').summernote({
                height: 500
            });
        });
    }
}
</script>
