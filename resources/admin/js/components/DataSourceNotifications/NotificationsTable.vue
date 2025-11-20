<template>
    <div class="card">
        <div class="card-body">
            <button type="button"
                    class="btn btn-primary my-2"
                    v-on:click="open_modal()"
            >
                Nuevo
            </button>
            <data-table ref="data_table"
                        :columns="columns"
                        :url="this.url_end_point"
                        :translate="{ nextButton: 'Siguiente', previousButton: 'Anterior', placeholderSearch: 'Buscar'}"
            >
            </data-table>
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

                        <div class="button-content">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-primary" v-if="updating" v-on:click="update()" > Actualizar</button>
                            <button type="button" class="btn btn-primary" v-else v-on:click="store()">Guardar</button>
                        </div>
                        <div class="alert alert-danger" v-for="error in this.errors">
                            {{ error }}
                        </div>
                        <form enctype="multipart/form-data" class="form-content">
                            <div class="panel-content">
                                <div class="card col-md-6">
                                    <div class="card-header">
                                        <h4 class="card-title">Datos</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="name"> Nombre </label>
                                            <input type="text" name="name" id="name" class="form-control" placeholder="Nombre" v-model="notification.name">
                                        </div>
                                        <div class="form-group">
                                            <label for="type"> Tipo </label>
                                            <select name="type" id="type" class="form-control" v-model="notification.type">
                                                <option value="register"> Nuevo registro</option>
                                                <option value="question"> Nueva pregunta</option>
                                            </select>
                                        </div>
                                        <div v-if="notification.type === 'question'">
                                            <div class="form-group">
                                                <label> Pregunta </label>
                                                <select name="question" id="question" class="form-control" v-model="notification.question">
                                                    <option v-for="custom_field in custom_fields" v-bind:value="custom_field.id">{{custom_field.label}}</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label> Condición </label>
                                                <select name="condition" id="condition" class="form-control" v-model="notification.condition">
                                                    <option value="equal">=</option>
                                                    <option value="than">></option>
                                                    <option value="less"><</option>
                                                    <option value="different">!=</option>
                                                    <option value="contains">Contiene</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="value"> Valor </label>
                                                <input type="text" name="value" id="value" class="form-control" placeholder="Valor" v-model="notification.value">
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="card col-md-6">
                                    <div class="card-header">
                                        <h4 class="card-title">Email</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group" >
                                            <label for="to"> Para </label>
                                            <input type="text" name="to" id="to" class="form-control" placeholder="Para" v-model="notification.to">
                                        </div>
                                        <div class="form-group" >
                                            <label for="subject"> Subject </label>
                                            <input type="text" name="subject" id="subject" class="form-control" placeholder="Subject" v-model="notification.subject">
                                        </div>
                                        <div class="form-group" >
                                            <label for="body"> Body </label>
                                            <textarea name="body" class="form-control" id="body" placeholder="Body" v-model="notification.body"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal Confirm-->
        <div class="modal fade" id="modalConfirmDelete">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal-confirm-title" > {{modal_confirm.title}} </h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <i class="anticon anticon-close"></i>
                        </button>
                    </div>
                    <div class="modal-body" id="modal-confirm-body" >
                        <div v-html="modal_confirm.alert"></div>
                        <div v-html="modal_confirm.body"></div>
                    </div>
                    <div class="modal-footer" id="modal-confirm-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-danger" v-if="modal_confirm.confirm" v-on:click="destroy(modal_confirm.id)"  > Eliminar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import DataTable from 'laravel-vue-datatable';
Vue.use(DataTable);
export default {
    name: "NotificationsTable",
    props:{
        end_point:{
            type: String,
            require: true
        },
        company_id:{
            type: Number,
            require: true
        },
        custom_fields:{
            type: Array,
            require: true
        },
        notifications:{
            type: Array,
            require: true
        },
        data_source:{
            require: true
        }
    },
    data() {
        return {
            notification: {},
            modal: false,
            modal_confirm: {
                title:'',
                body:'',
                confirm:'',
                id:''
            },
            updating: false,
            errors:[],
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
                    label: 'Acciones',file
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
        open_modal(){
            this.modal.show();
        },
        reset_form(){
            this.notification = {};
            this.errors = [];
        },
        open_action( id, action ) {
            eval(`this.${action}(id)`);
        },
        store() {
            this.errors = [];
            this.notification.data_source_id = this.data_source.id;
            axios.post(this.url_end_point , this.notification)
                .then(response => {
                    console.log(response);
                    this.process_axios_response( response );
                })
                .catch( error => {
                    console.log(error);
                    this.process_axios_response_errors( error );
                });
        },
        edit( id ) {
            axios.get(this.url_end_point + id ).then(response => {
                this.updating = true;
                this.notification = response.data.data;
                this.open_modal();
            });
        },
        update() {
            this.errors = [];
            axios.put( this.url_end_point + this.notification.id, this.notification) .then( response => {
                this.process_axios_response( response );
            })
                .catch( error => {
                    this.process_axios_response_errors( error );
                });
        },
        delete_confirm( id ){
            this.modal_confirm = {
                title:`¿Desea eliminar la notificación?`,
                body: `<div class="py-4 text-center"> <h2> ¿Estás seguro de eliminar esta notificación? </h2></div>`,
                confirm: true,
                id:id,
                modal: new bootstrap.Modal( document.querySelector('#modalConfirmDelete'), {})
            }
            this.modal_confirm.modal.show();
        },
        destroy( id ){
            axios.delete( this.url_end_point + id ) .then( response => {
                console.log(response)
                if ( response.data.code === 1 ) {
                    console.log('in if')
                    this.refresh_table();
                    this.modal_confirm = false;
                    this.modal_confirm.body = `<div class="alert alert-success my-4" >Campo eliminado correctamente</div>` ;
                } else{
                    console.log('in else')
                    if( response.data.hasOwnProperty('messages') ) {
                        console.log('in if of else')
                        this.modal_confirm.body = `<div class="alert alert-danger my-4" >${response.data.data}</div>` ;
                    } else {
                        this.modal_confirm.body = `<div class="alert alert-danger my-4" >Ocurrio un error</div>` ;
                    }
                }
            }).catch( error => {
                console.log('in error')
                console.log(error)
                this.errors.push( error.response.data.data );
            });
        },
        refresh_table() {
            this.$refs.data_table.getData();
        },
        process_axios_response( response ){
            if ( response.data.code === 1 ) {
                this.modal.hide();
                this.reset_form();
                this.refresh_table();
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

<style>
    .table-striped tbody tr:nth-of-type(odd) {
        background-color: rgba(0,0,0,0.05);
    }

    .button-content {
        display: flex;
        justify-content: space-between;
    }

    .panel-content {
        display: flex;
        justify-content: space-around;
        margin: 5px 0;
    }

    .panel-content .card {
        margin: 5px;
        padding: 0;
    }

    .card-header {
        color: #333;
        background-color: #f5f5f5;
        border-color: #ddd;
    }
</style>
