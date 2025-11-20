<template>
    <div class="card">
        <div class="card-body">
            <h3>Campañas de email - Automáticos <br>
                <small class=" small text-muted"> Estas emails se disparán en base a un proceso que se ejecuta todos los
                    días</small>
            </h3>
            <hr>

            <button type="button" class="btn btn-primary my-2" v-on:click="open_modal()">
                Crear nueva campaña
            </button>
            <table class="table" id="jobs-table">
                <thead>
                    <tr>
                        <th scope="col">Nombre</th>
                        <th scope="col">Estatus</th>
                        <th scope="col">Periodo</th>
                        <th scope="col">Enviados</th>
                        <th scope="col">Creado</th>
                        <th scope="col" class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="job in jobs">
                        <td>{{ job.name }}</td>
                        <td>{{ job.StrStatus }}</td>
                        <td>{{ job.when_send }} día</td>
                        <td>{{ job.emails_count }}</td>
                        <td>{{ job.created_at }}</td>
                        <td class="text-center">
                            <div>
                                <button class="btn btn-info btn-xs" v-on:click="show(job.id)"> Emails </button>
                                <button class="btn btn-warning btn-xs" v-on:click="edit(job.id)"> Editar
                                </button>
                                <button class="btn btn-danger btn-xs" v-on:click="delete_confirm(job.id)">
                                    Eliminar
                                </button>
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
                        <h5 class="modal-title">Nueva campaña Automática</h5>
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
                                <input v-model="campaign.name" type="text" class="form-control" maxlength="150" id="name"
                                    name="name" placeholder="Nombre" required>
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
    name: "EmailCampaignAutomaticTable",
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
                'type_campaign': 2
            },
            jobs: [],
            modal: false,
            modal_confirm: {
                title: '',
                body: '',
                confirm: '',
                id: ''
            },
            updating: false,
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
                    label: 'Pendientes',
                    name: 'when_send',
                    orderable: true,
                },
                {
                    label: 'Enviados',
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
            url_end_point: `${this.end_point}/companies/${this.company_id}/email-campaigns/jobs`
        }
    },
    methods: {
        myTable() {
            $(function () {
                $('#jobs-table').DataTable({
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.5/i18n/es-MX.json',
                    },
                });
            })
        },
        getJobs() {
            $.noConflict();
            var urlJobs = "jobs/show";
            axios.get(urlJobs).then(response => {
                this.jobs = response.data;
                this.myTable()
            })
        },
        open_modal() {
            this.modal.show();
        },
        reset_form() {
            this.input_field = {};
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
        delete_confirm(id_email_campaign) {
            this.modal_confirm = {
                title: `¿Desea eliminar la campaña?`,
                body: `<div class="py-4 text-center"> <h2> ¿Estás seguro de eliminar la Campaña seleccionada? </h2></div>`,
                confirm: true,
                id: id_email_campaign,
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
        show(id_email_campaign) {
            window.location.href = `${this.campaigns_url}/emails/${id_email_campaign}`;
        }

    },
    mounted() {
        this.getJobs();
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
