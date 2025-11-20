<template>
    <div>
        <div class="buttons-content mb-2 d-flex justify-content-between">
            <!-- Button to cancel -->
            <button type="button" class="btn btn-warning" v-on:click="go_back()">
                Cancelar
            </button>
            <!-- Button to save -->
            <button type="button" class="btn btn-success" v-on:click="update()" id="trigger-loading" >
                <i class="anticon anticon-loading m-r-5"></i>
                <span>Guardar</span>
            </button>
        </div>

        <!-- Modal Confirm-->
        <div class="modal fade" id="modalConfirm">
                <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                            <h5 class="modal-title" id="modal-confirm-title"> {{ modal_confirm.title }} </h5>
                            <button type="button" class="close" data-dismiss="modal">
                                <i class="anticon anticon-close"></i>
                            </button>
                        </div>
                        <div class="modal-body" id="modal-confirm-body">
                            <div v-html="modal_confirm.alert"></div>
                            <div v-html="modal_confirm.body"></div>
                        </div>
                    </div>
                </div>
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
                    <div class="col-lg-4">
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
                                <div class="form-group">
                                    <label for="">Enviar</label>
                                    <select class="form-control" v-model="email_campaign.when_send" >
                                        <option value="now"> Inmediatamente</option>
                                        <option value="days"> Despues de n días</option>
                                        <option value="hours"> Despues de n horas</option>
                                    </select>
                                </div>
                                <div class="form-group" v-if="( email_campaign.when_send !== 'now' )">
                                    <label for="">
                                        <span v-if="( email_campaign.when_send == 'days' )">Días</span>
                                        <span v-else-if="( email_campaign.when_send == 'hours' )">Horas</span>
                                    </label>
                                    <input type="text" v-model="email_campaign.when_send_meta" class="form-control" >
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <email-campaign-rules
                            :id_email_campaign="email_campaign.id"
                            :data_sources="data_sources"
                            :url_end_point="url_end_point"
                            type="trigger"
                        >

                        </email-campaign-rules>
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
            triggers: [],
            modal: false,
            modal_confirm: {
                title: '',
                body: '',
                confirm: ''
            }
        }
    },
    methods:{
        update(){
            this.errors = [];
            let html = $('#summernote').summernote('code');
            this.obj_email_campaign.email_content.html = html;
            axios.put( `${this.url_end_point}/email-campaigns/triggers/${this.obj_email_campaign.id}`, this.obj_email_campaign)
                .then( response => {
                this.process_axios_response( response );
            })
            .catch( error => {
                this.process_axios_response_errors( error );
            });
        },
        go_back() {
            window.location.href = '/console/' + 'companies/' + this.company_id + '/email-campaigns/triggers';
        },
        process_axios_response( response ){
            if ( response.data.code === 1 ) {
                //this.modal.hide();
                //this.reset_form();
                //console.log('guardado exitosamente')
                //this.success.push('Guardado exitosamente')

                this.modal_confirm = {
                    title: `Información actualizada`,
                    body: `<div class="py-4 text-center"> <h2>El registro se ha actualizado correctamente</h2></div>`,
                    confirm: true,
                    modal: new bootstrap.Modal(document.querySelector('#modalConfirm'), {})
                }
                this.modal_confirm.modal.show();

                setTimeout('document.location.reload()',3000);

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
