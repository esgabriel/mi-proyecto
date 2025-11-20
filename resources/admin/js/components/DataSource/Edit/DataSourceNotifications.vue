<template>
    <div class="card">
        <div class="card-body">
            <button type="button" class="btn btn-primary my-2" v-on:click="open_modal()">
                Nuevo
            </button>
            <table class="table" id="notis-table">
                <thead>
                    <tr>
                        <th scope="col">Nombre</th>
                        <th scope="col">Tipo</th>
                        <th scope="col">Pregunta</th>
                        <th scope="col">Condición</th>
                        <th scope="col">Valor</th>
                        <th scope="col" class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="noti in notis">
                        <td>{{ noti.name }}</td>
                        <td>{{ noti.StrRules[0].type }}</td>
                        <td>{{ noti.StrRules[0].question }}</td>
                        <td>{{ noti.StrRules[0].condition }}</td>
                        <td>{{ noti.StrRules[0].value }}</td>
                        <td class="text-center">
                            <div>
                                <button class="btn btn-warning btn-sm" v-on:click="edit(noti.id)"> Editar
                                </button>
                                <button class="btn btn-danger btn-sm" v-on:click="delete_confirm(noti.id)">
                                    Eliminar </button>

                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Extra large modal -->
        <div class="modal fade bd-example-modal-xl" id="FormModal">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title h4">Nueva Notificación</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <i class="anticon anticon-close"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex justify-content-between my-2">
                            <button type="button" class="btn btn-default" v-on:click="updating = false, notification = {}"
                            data-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-primary" v-if="updating" v-on:click="update()">
                                Actualizar</button>
                            <button type="button" class="btn btn-primary" v-else v-on:click="store()">Guardar</button>
                        </div>
                        
                        <div class="panel-content">
                            <div class="row">
                                <div class="col">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4 class="card-title">Datos</h4>
                                        </div>
                                        <div class="card-body">

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="name"> Nombre </label>
                                                        <input type="text" name="name" id="name" class="form-control"
                                                            placeholder="Nombre" v-model="notification.name" required>
                                                        <div class="alert alert-danger" v-if="errors.name">{{ errors.name[0] }}</div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="type"> Tipo </label>
                                                        <select name="type" id="type" class="form-control"
                                                            v-model="notification.type" required>
                                                            <option value="register"> Nuevo registro</option>
                                                            <option value="question"> Valor de pregunta</option>
                                                        </select>
                                                        <div class="alert alert-danger" v-if="errors.type">{{ errors.type[0] }}</div>
                                                    </div>
                                                    <div v-if="notification.type === 'question'">
                                                        <div class="form-group">
                                                            <label> Pregunta </label>
                                                            <select name="question" id="question" class="form-control"
                                                                v-model="notification.question" required>
                                                                <option v-for="field in data_source.custom_fields"
                                                                    v-bind:value="field.id">{{ field.label }}</option>
                                                            </select>
                                                            <div class="alert alert-danger" v-if="errors.question">{{ errors.question[0] }}</div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label> Condición </label>
                                                            <select name="condition" id="condition" class="form-control"
                                                                v-model="notification.condition" required>
                                                                <option value="equal">Igual</option>
                                                                <option value="in">Lista</option>
                                                                <option value="different">Diferente</option>
                                                                <option value="mayor">Mayor</option>
                                                                <option value="menor">Menor</option>
                                                                <option value="between">Entre</option>
                                                                <option value="contain">Contiene</option>
                                                            </select>
                                                            <div class="alert alert-danger" v-if="errors.condition">{{ errors.condition[0] }}</div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="value"> Valor </label>
                                                            <input type="text" name="value" id="value" class="form-control"
                                                                placeholder="Valor" v-model="notification.value" required>
                                                                <div class="alert alert-danger" v-if="errors.value">{{ errors.value[0] }}</div>
                                                        </div>
                                                        <div v-if="notification.condition === 'between'">
                                                            <div class="form-group">
                                                                <label for="value"> Segundo valor</label>
                                                                <input type="text" name="secondvalue" id="secondvalue" class="form-control"
                                                                    placeholder="Segundo valor" v-model="notification.secondvalue" required>
                                                                    <div class="alert alert-danger" v-if="errors.secondvalue">{{ errors.secondvalue[0] }}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="to"> Para </label>
                                                        <input type="text" name="to" id="to" class="form-control"
                                                            placeholder="Para" v-model="notification.to" required>
                                                            <div class="alert alert-danger" v-if="errors.to">{{ errors.to[0] }}</div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="subject"> Subject </label>
                                                        <input type="text" name="subject" id="subject" class="form-control"
                                                            placeholder="Subject" v-model="notification.subject" required>
                                                            <div class="alert alert-danger" v-if="errors.subject">{{ errors.subject[0] }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!--                                <div class="row">
                                    <div class="col">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title">Email</h4>
                                            </div>
                                                <div class="form-group" >
                                                    <div id="summernote" v-html="notification.body">
                                                    </div>
                                                </div>
                                        </div>
                                    </div>
                                </div>-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal Confirm-->
        <div class="modal fade" id="modalConfirmDelete">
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
    props: {
        end_point: {
            type: String,
            require: true
        },
        company_id: {
            type: Number,
            require: true
        },
        custom_fields: {
            type: Array,
            require: true
        },
        data_source: {
            require: true
        }
    },
    data() {
        return {
            notis: [],
            notification: {
                type: 'register',
            },
            modal: false,
            modal_confirm: {
                title: '',
                body: '',
                confirm: '',
                id: '',
            },
            updating: false,
            errors: {},
            columns: [
                {
                    label: 'Nombre',
                    name: 'name',
                    orderable: true,
                },
                {
                    label: 'Type',
                    name: 'type',
                    orderable: true,
                },
                {
                    label: 'Pregunta',
                    name: 'question',
                    orderable: true,
                },
                {
                    label: 'Condición',
                    name: 'condition',
                    orderable: true,
                },
                {
                    label: 'Valor',
                    name: 'value',
                    orderable: true,
                },
                {
                    label: 'Acciones',
                    name: 'id',
                    orderable: false,
                    component: 'companies-input-field-buttons',
                    event: "click",
                    handler: this.open_action,
                    width: 25
                },
            ],
            url_end_point: this.end_point + '/companies/' + this.company_id + '/data-source/' + this.data_source.id + '/data-sources-notifications/'
        }
    },
    methods: {
        myTable() {
            $(function () {
                $('#notis-table').DataTable({
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.5/i18n/es-MX.json',
                    },
                });
            })
        },
        getNotis() {
            $.noConflict();
            var urlNotis = "edit/notifications";
            axios.get(urlNotis).then(response => {
                this.notis = response.data;
                this.myTable()
            })
        },
        open_modal() {
            this.modal.show();
        },
        reset_form() {
            this.notification = {};
            this.errors = [];
        },
        open_action(id, action) {
            eval(`this.${action}(id)`);
        },
        store() {
            this.errors = [];
            /*let html = $('#summernote').summernote('code');
            this.notification.body = html;*/
            this.notification.data_source_id = this.data_source.id;
            axios.post(this.url_end_point, this.notification)
                .then(response => {
                    console.log(response);
                    this.process_axios_response(response);
                })
                .catch(error => {
                    console.log(error);
                    this.process_axios_response_errors(error);
                });
        },
        edit(id) {
            axios.get(this.url_end_point + id).then(response => {
                this.updating = true;
                this.notification = response.data.data;
                this.open_modal();
            });
        },
        update() {
            this.errors = [];
            /*let html = $('#summernote').summernote('code');
            this.notification.body = html;*/
            axios.put(this.url_end_point + this.notification.id, this.notification).then(response => {
                this.process_axios_response(response);
            })
                .catch(error => {
                    this.process_axios_response_errors(error);
                });
        },
        delete_confirm(id) {
            this.modal_confirm = {
                title: `¿Desea eliminar la notificación?`,
                body: `<div class="py-4 text-center"> <h2> ¿Estás seguro de eliminar esta notificación? </h2></div>`,
                confirm: true,
                id: id,
                modal: new bootstrap.Modal(document.querySelector('#modalConfirmDelete'), {})
            }
            this.modal_confirm.modal.show();
        },
        destroy(id) {
            axios.delete(this.url_end_point + id).then(response => {
                if (response.data.code === 1) {
                    this.modal_confirm.confirm = false;
                    this.modal_confirm.body = `<div class="alert alert-success my-4" >Campo eliminado correctamente</div>`;
                    window.location.reload();
                } else {
                    console.log('in else')
                    if (response.data.hasOwnProperty('messages')) {
                        console.log('in if of else')
                        this.modal_confirm.body = `<div class="alert alert-danger my-4" >${response.data.data}</div>`;
                    } else {
                        this.modal_confirm.body = `<div class="alert alert-danger my-4" >Ocurrio un error</div>`;
                    }
                }
            }).catch(error => {
                console.log('in error')
                console.log(error)
                this.errors.push(error.response.data.data);
            });
        },
        refresh_table() {
            this.$refs.data_table.getData();
        },
        process_axios_response(response) {
            if (response.data.code === 1) {
                this.modal.hide();
                this.reset_form();
                window.location.reload();
                this.refresh_table();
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
        }
    },
    mounted() {
        this.getNotis();
        const vm = this;
        //Update on close add and edit
        let elModal = $('#FormModal');
        elModal.on('hidden.bs.modal', function (event) {
            console.log("Close modal");
            vm.reset_form();
        })
        this.modal = new bootstrap.Modal(document.querySelector('#FormModal'), {});
        /* $('#summernote').summernote({
            height: 500
        });*/
    }
}
</script>

