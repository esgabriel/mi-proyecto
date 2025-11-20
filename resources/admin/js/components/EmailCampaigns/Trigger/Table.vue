<template>
    <div class="card">
        <div class="card-body">
            <h3>Campañas de email - Trigger <br>
                <small class=" small text-muted"> Estos email se disparan despues de analizar cada registro dependiendo las
                    reglas establecidas para ciertos eventos</small>
            </h3>
            <hr>

            <button type="button" class="btn btn-primary my-2" v-on:click="open_modal()">
                Crear nueva campaña
            </button>
            <table class="table" id="triggers-table">
                <thead>
                    <tr>
                        <th scope="col">Nombre</th>
                        <th scope="col">Estatus</th>
                        <th scope="col">Enviar</th>
                        <th scope="col">Emails</th>
                        <th scope="col">Creado</th>
                        <th scope="col" class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="trigger in triggers">
                        <td>{{ trigger.name }}</td>
                        <td>{{ trigger.StrStatus }}</td>
                        <td>{{ trigger.when_send }}</td>
                        <td>{{ trigger.emails_count }}</td>
                        <td>{{ trigger.created_at }}</td>
                        <td class="text-center">
                            <div>
                                <button class="btn btn-info btn-xs" v-on:click="show(trigger.id)"> Emails </button>
                                <button class="btn btn-warning btn-xs" v-on:click="edit(trigger.id)"> Editar
                                </button>
                                <button class="btn btn-danger btn-xs" v-on:click="delete_confirm(trigger.id)">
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
                        <h5 class="modal-title">Nueva campaña - Trigger</h5>
                        <button @click="clear_errors()" type="button" class="close" data-dismiss="modal">
                            <i class="anticon anticon-close"></i>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <div class="modal-body">
                        
                        <form>
                            <div class="form-group">
                                <label for="name">Nombre de la campaña</label>
                                <input v-model="campaign.name" type="text" class="form-control" maxlength="150" id="name"
                                    name="name" placeholder="Nombre de la campaña" required v-on:input="clear_errors()">
                                    <div class="alert alert-danger" v-for="error in this.errors"> 
                                        {{ error }} 
                                    </div>
                            </div>

                            <!-- Modal footer -->
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" v-on:click="clear_errors()" data-dismiss="modal">Cancelar</button>
                                <button type="button" class="btn btn-primary" v-on:click="store()">Guardar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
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
                    <div class="modal-footer" id="modal-confirm-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-danger" v-if="modal_confirm.confirm"
                                v-on:click="destroy(modal_confirm.id)"> Eliminar</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>
<script>
export default {
    name: "EmailCampaignTriggerTable",
    props: {
        end_point: {
            type: String,
            require: true
        },
        company_id: {
            type: Number,
            require: true
        },
        edit_url: {
            type: String,
            require: true
        },
        campaigns_url: {
            type: String,
            require: true
        }

    },
    data() {
        return {
            campaign: {
                'type_campaign': 3
            },
            triggers: [],
            modal: false,
            updating: false,
            modal_confirm: {
                title: '',
                body: '',
                confirm: '',
                id: ''
            },
            errors: [],
            columns: [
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
            url_end_point: this.end_point + '/companies/' + this.company_id + '/email-campaigns/triggers'
        }
    },
    methods: {
        myTable() {
            $(function () {
                $('#triggers-table').DataTable({
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.5/i18n/es-MX.json',
                    },
                });
            })
        },
        getTriggers() {
            $.noConflict();
            var urlTriggers = "triggers/show";
            axios.get(urlTriggers).then(response => {
                this.triggers = response.data;
                this.myTable()
            })
        },
        open_modal() {
            this.reset_form();
            this.modal.show();
        },
        reset_form() {
            this.campaign = {
                'type_campaign': 3
            };
        },
        clear_errors() {
            this.errors = [];
        },
        store() {
            this.errors = [];
            axios.post(this.url_end_point, this.campaign)
                .then(response => {
                    console.log(response)
                    this.process_axios_response(response);
                })
                .catch(error => {
                    this.process_axios_response_errors(error);
                });
        },
        process_axios_response(response) {
            if (response.data.code === 1) {
                console.log('GUARADO CORRECTAMENTE');
                this.edit(response.data.data.id);
            } else {
                if (response.data.hasOwnProperty('messages')) {
                    this.errors = response.data.messages;
                } else {
                    this.errors.push('Ocurrió un error, por favor valida tus datos');
                }
            }
        },
        process_axios_response_errors(error) {
            this.errors.push(error.response.data.data);
        },
        open_action(id, action) {
            eval(`this.${action}(id)`);
        },
        edit(id_email_campaign) {
            window.location.href = `${this.edit_url}/${id_email_campaign}/edit`;
        },
        show(id_email_campaign) {
            window.location.href = `${this.campaigns_url}/emails/${id_email_campaign}`;
        },
        delete_confirm(id) {
            this.modal_confirm = {
                title: `¿Desea eliminar la campaña?`,
                body: `<div class="py-4 text-center"> <h2> ¿Estás seguro de eliminar la campaña seleccionada?</h2></div>`,
                confirm: true,
                id: id,
                modal: new bootstrap.Modal(document.querySelector('#modalConfirm'), {})
            }
            
            this.modal_confirm.modal.show();
        },
        destroy(id) {
            axios.delete(this.url_end_point + '/' + id).then(response => {
                console.log(response)
                if (response.data.code === 1) {
                    window.location.reload();
                    // this.refresh_table();
                    this.modal_confirm.confirm = false;
                    this.modal_confirm.body = `<div class="alert alert-success my-4" >Campo eliminado correctamente</div>`;
                } else {
                    if (response.data.hasOwnProperty('messages')) {
                        this.modal_confirm.body = `<div class="alert alert-danger my-4" >${response.data}</div>`;
                    } else {
                        this.modal_confirm.body = `<div class="alert alert-danger my-4" >Ocurrio un error</div>`;
                    }
                }
            }).catch(error => {
                console.log(error)
                this.errors.push(error.response.data);
            });
        },

        refresh_table() {
            this.$refs.data_table.getData();
        },

    },
    mounted() {
        this.getTriggers();
        const vm = this;
        //Update on close add and edit
        let elModal = $('#FormModal');
        elModal.on('hidden.bs.modal', function (event) {
            console.log("Close modal");
            vm.reset_form();
        })
        this.modal = new bootstrap.Modal(document.querySelector('#FormModal'), {});

    }

}
</script>
