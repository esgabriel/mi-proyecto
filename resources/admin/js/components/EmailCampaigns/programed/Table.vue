<template>
    <div class="card">
        <div class="card-body">
            <h3>Campañas de email - Programadas <br>
                <small  class=" small text-muted"> Estas emails se disparán en base a un proceso que se ejecuta todos los días</small> </h3>
            <hr>

            <button type="button"
                    class="btn btn-primary my-2"
                    v-on:click="open_modal()"
            >
                Crear nueva campaña
            </button>
            <table class="table" id="programeds-table">
                <thead>
                    <tr>
                        <th scope="col">Nombre</th>
                        <th scope="col">Estatus</th>
                        <th scope="col">Pendientes</th>
                        <th scope="col">Enviados</th>
                        <th scope="col">Creado</th>
                        <th scope="col" class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="programed in programeds">
                        <td>{{ programed.name }}</td>
                        <td>{{ programed.StrStatus }}</td>
                        <td>{{ programed.when_send }}</td>
                        <td>{{ programed.emails_count }}</td>
                        <td>{{ programed.created_at }}</td>
                        <td class="text-center">
                            <div>
                                <button class="btn btn-info btn-xs" v-on:click="show(programed.id)"> Emails </button>
                                <button class="btn btn-warning btn-xs" v-on:click="edit(programed.id)"> Editar
                                </button>
                                <button class="btn btn-danger btn-xs" v-on:click="delete_confirm(programed.id)">
                                    Eliminar </button>

                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- The Modal -->
        <div class="modal fade" id="FormModal">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h5 class="modal-title">Nueva campaña programadas</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <i class="anticon anticon-close"></i>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <div class="modal-body">
                        <div class="alert alert-danger" v-for="error in this.errors">
                            {{ error }}
                        </div>
                        <form>
                            <div class="form-group">
                                <label for="name">Nombre de la campaña</label>
                                <input v-model="campaign.name" type="text" class="form-control" maxlength="150" id="name" name="name" placeholder="Nombre" required>
                            </div>

                            <!-- Modal footer -->
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                                <button type="button" class="btn btn-primary" v-on:click="store()">Guardar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>

</template>
<script>
export default {
    name: "EmailCampaignAutomaticTable",
    props:{
        end_point:{
            type: String,
            require: true
        },
        company_id:{
            type: Number,
            require: true
        },
        edit_url:{
            type: String,
            require: true
        },
        campaigns_url:{
            type: String,
            require: true
        }

    },
    data(){
        return {
            campaign:{
                'type_campaign': 2
            },
            programeds: [],
            modal: false,
            updating: false,
            errors:[],
            columns:[
                {
                    label: 'Nombre',
                    name: 'name',
                    orderable: true,
                },
                {
                    label: 'Estatus',
                    name: 'StrStatus',
                    orderable: true,
                },
                {
                    label: 'Enviar',
                    name: 'when_send',
                    orderable: true,
                },
                {
                    label: 'Emails',
                    name: 'emails_count',
                    orderable: true,
                },
                {
                    label: 'Creado',
                    name: 'created_at',
                    orderable: true,
                },

                {
                    label: 'Acciones',
                    name: 'id',
                    orderable: false,
                    component: 'email-campaign-table-buttons',
                    event: "click",
                    handler: this.open_action,
                    width: 18
                },
            ],
            url_end_point:`${this.end_point}/companies/${this.company_id}/email-campaigns/jobs`
        }
    },
    methods: {
        myTable() {
            $(function () {
                $('#programeds-table').DataTable({
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.5/i18n/es-MX.json',
                    },
                });
            })
        },
        getProgrameds() {
            $.noConflict();
            var urlProgrameds = "programed/show";
            axios.get(urlProgrameds).then(response => {
                this.programeds = response.data;
                this.myTable()
            })
        },
        open_modal(){
            this.modal.show();
        },
        reset_form(){
            this.input_field = {};
            this.errors = [];
        },
        store(){
            this.errors = [];
            axios.post(this.url_end_point , this.campaign)
                .then(response => {
                    console.log(response)
                    this.process_axios_response( response );
                })
                .catch( error => {
                    this.process_axios_response_errors( error );
                });
        },
        process_axios_response( response ){
            if ( response.data.code === 1 ) {
                console.log('GUARADO CORRECTAMENTE');
                this.edit(response.data.data.id);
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
        open_action( id, action ) {
            eval(`this.${action}(id)`);
        },
        edit(id_email_campaign){
            window.location.href = `${this.edit_url}/${id_email_campaign}/edit` ;
        },
        show(id_email_campaign){
            window.location.href = `${this.campaigns_url}/emails/${id_email_campaign}` ;
        }

    },
    mounted() {
        this.getProgrameds();
        const vm = this;
        //Update on close add and edit
        let elModal = $('#FormModal');
        elModal.on('hidden.bs.modal', function (event) {
            console.log("Close modal");
            vm.reset_form();
        })
        this.modal = new bootstrap.Modal( document.querySelector('#FormModal'), {});

    }

}
</script>
