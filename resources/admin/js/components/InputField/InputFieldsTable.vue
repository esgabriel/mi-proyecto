<template>
    <div class="card">
        <div class="card-body">

            <h1 class="text-center">Campos personalizados</h1>
            <hr>
            <button type="button" class="btn btn-primary my-2" v-on:click="updating = false; open_modal()">
                Nuevo campo
            </button>
            <table class="table" id="inputs-table">
                <thead>
                    <tr>
                        <th scope="col">Nombre</th>
                        <th scope="col">Identificador (ID)</th>
                        <th scope="col">Tipo</th>
                        <th scope="col" class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="input in inputs">
                        <td>{{ input.name }}</td>
                        <td>{{ input.id_field }}</td>
                        <td>{{ input.type }}</td>
                        <td class="text-center">
                            <div>
                                <button class="btn btn-warning btn-sm" v-on:click="edit(input.id)"> Editar
                                </button>
                                <button class="btn btn-danger btn-sm" v-on:click="delete_confirm(input.id)">
                                    Eliminar </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Modal Form-->
        <div class="modal fade" id="FormModal">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalCenterTitle">Nuevo campo</h5>
                        <button type="button" class="close" v-on:click="errors = []; updating = false; input_field = {}" data-dismiss="modal">
                            <i class="anticon anticon-close"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="form-group">
                                <label for="name"> Nombre </label>
                                <input type="text" v-model="input_field.name" v-on:change="generateId()" name="name"
                                    id="name" class="form-control" maxlength="30" placeholder="Nombre del campo">
                                <span class="text-danger" v-if="errors.name">{{ errors.name }}</span>
                            </div>
                            <div class="form-group">
                                <label for="id_field"> ID </label>
                                <input type="text" v-model="input_field.id_field" name="id_field" id="id_field"
                                    :disabled="updating" class="form-control" maxlength="20" placeholder="Identificador">
                                <span class="text-danger" v-if="errors.id_field">{{ errors.id_field }}</span>
                            </div>
                            <div class="form-group">
                                <label for="label"> Etiqueta </label>
                                <input type="text" v-model="input_field.label" name="label" id="label" class="form-control"
                                    placeholder="Etiqueta a mostrar en el formulario">
                                <small class="form-text text-muted"> Este dato se mostrará en el formulario y del lado del
                                    cliente</small>
                                <span class="text-danger" v-if="errors.label">{{ errors.label }}</span>
                            </div>
                            <div class="form-group">
                                <label> Tipo de dato </label>
                                <select v-model="input_field.type" name="type" id="type" class="form-control">
                                    <option value="text"> Texto</option>
                                    <option value="number"> Numérico</option>
                                    <option value="date"> Fecha</option>
                                    <option value="rating"> Calificación</option>
                                    <option value="select"> Selección</option>
                                    <option value="boolean"> Booleano</option>
                                </select>
                                <span class="text-danger" v-if="errors.type">{{ errors.type }}</span>
                            </div>
                        </form>
                        <div class="form-group" v-if="['select'].includes(input_field.type)">
                            <small class="form-text text-muted fw-bold">
                                "Aquí de debe mostrar un placeholder que muestre el ejemplo de como se debe colocar los datos a ingresar en esta sección".
                            </small>
                            <textarea v-model="input_field.options" class="form-control" name="options"
                                id="options"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" v-on:click="errors = []; updating = false, input_field = {}" data-dismiss="modal">
                            Cerrar
                        </button>
                        <button type="button" class="btn btn-warning" v-if="updating" v-on:click="update()">
                            Actualizar</button>
                        <button type="button" class="btn btn-primary" v-else v-on:click="store(); updating = false;">
                            Guardar
                        </button>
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
    props: {
        end_point: {
            type: String,
            require: true
        },
        company_id: {
            type: Number,
            require: true
        },
    },
    data() {
        return {
            input_field: {
                name: '',
                id_field: '',
                label: '',
                type: '',
            },
            inputs: [],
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
                    label: 'Identificador (ID)',
                    name: 'id_field',
                    orderable: true,
                },
                {
                    label: 'Tipo',
                    name: 'type',
                    orderable: true,
                },
                {
                    label: 'Acciones',
                    name: 'id',
                    orderable: false,
                    component: 'companies-input-field-buttons',
                    event: "click",
                    handler: this.open_action,
                    width: 15
                },
            ],
            url_end_point: this.end_point + '/companies/' + this.company_id + '/input-fields/'
        }
    },
    methods: {
        myTable() {
            $(function () {
                $('#inputs-table').DataTable({
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.5/i18n/es-MX.json',
                    },
                });
            })
        },
        getInputs() {
            $.noConflict();
            var urlInputs = "input-fields/show";
            axios.get(urlInputs).then(response => {
                this.inputs = response.data;
                this.myTable()
            })
        },
        store() {
            this.errors = [];
            axios.post(this.url_end_point, this.input_field).then(response => {
                this.process_axios_response(response);
            })
                .catch(error => {
                    this.process_axios_response_errors(error);
                });
        },
        open_modal() {
            this.modal.show();
        },
        reset_form() {
            this.input_field = {};
            this.errors = [];
        },
        open_action(id, action) {
            eval(`this.${action}(id)`);
        },
        edit(id) {
            axios.get(this.url_end_point + id).then(response => {
                this.updating = true;
                this.input_field = response.data.data;
                this.open_modal();
            });
        },
        generateId() {
            let field_id = this.input_field.name.replace('ñ', 'n').replace('á', 'a').replace('é', 'e').replace('í', 'i').replace('ó', 'o').replace('ú', 'u').replace(/[^a-zA-Z0-9]/g, '_').slice(0, 20);
            this.input_field.id_field = field_id;
            document.querySelector('#id_field').value = field_id;

            /*var field_name= "";
            field_name= this.input_field.name;
            var field_id = ;
            field_id= field_id.replace('á','a');
            field_id= field_id.replace('é','e');
            field_id= field_id.replace('í','i');
            field_id= field_id.replace('ó','o');
            field_id= field_id.replace('ú','u');
            field_id=field_id.replace(/[^a-zA-Z0-9]/g, '_');
            this.input_field.id_field = field_id;
            document.querySelector('#id_field').value=field_id;
            console.log(field_id)
            console.log( this.input_field.id_field)*/
        },
        newId() {
            /*var field_id= this.input_field.id_field
            field_id= field_id.replace('ñ','n');
            field_id= field_id.replace('á','a');
            field_id= field_id.replace('é','e');
            field_id= field_id.replace('í','i');
            field_id= field_id.replace('ó','o');
            field_id= field_id.replace('ú','u');
            field_id=field_id.replace(/[^a-zA-Z0-9]/g, '_');
            this.input_field.id_field = field_id;
            document.querySelector('#id_field').value=field_id;
            console.log( this.input_field.id_field)*/
        },
        update() {
            this.errors = [];
            axios.put(this.url_end_point + this.input_field.id, this.input_field).then(response => {
                this.process_axios_response(response);
            })
                .catch(error => {
                    this.process_axios_response_errors(error);
                });
        },
        delete_confirm(id) {
            this.modal_confirm = {
                title: `¿Desea eliminar el campo?`,
                body: `<div class="py-4 text-center"> <h2> ¿Estás seguro de eliminar el campo personalizado? </h2></div>`,
                confirm: true,
                id: id,
                modal: new bootstrap.Modal(document.querySelector('#modalConfirm'), {})
            }
            this.modal_confirm.modal.show();
        },
        destroy(id) {
            axios.delete(this.url_end_point + id).then(response => {
                console.log(response);
                if (response.data.code === 1) {
                    this.modal_confirm.confirm = false;
                    this.modal_confirm.body = `<div class="alert alert-success my-4" >Campo eliminado correctamente</div>`;
                    window.location.reload();
                } else {
                    if (response.data.hasOwnProperty('messages')) {
                        this.modal_confirm.body = `<div class="alert alert-danger my-4" >${response.data.data}</div>`;
                    } else {
                        this.modal_confirm.body = `<div class="alert alert-danger my-4" >Ocurrio un error</div>`;
                    }
                }
            }).catch(error => {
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
        this.getInputs();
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
<style>
.table-striped tbody tr:nth-of-type(odd) {
    background-color: rgba(0, 0, 0, 0.05);
}
</style>
