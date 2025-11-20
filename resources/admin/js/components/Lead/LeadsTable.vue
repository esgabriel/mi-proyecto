<template>
    <div class="card">
        <div class="card-body">

            <h1 class="text-center">Lista de Leads </h1>
            <hr>
            <!-- <data-table ref="data_table"
                :columns="columns"
                :url="this.url_end_point"
                :translate="{ nextButton: 'Siguiente', previousButton: 'Anterior', placeholderSearch: 'Buscar'}"
            >
            </data-table> -->
            <table class="table" id="leads-table">
                <thead>
                    <tr>
                        <th scope="col">Nombre completo</th>
                        <th scope="col">Correo Electrónico</th>
                        <th scope="col">Primera Visita</th>
                        <th scope="col">Visitas</th>
                        <th scope="col" class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="lead in leads">
                        <td>{{ lead.name }}</td>
                        <td>{{ lead.email }}</td>
                        <td>{{ new Date(lead.created_at).toLocaleString('es-MX') }}</td>
                        <td>{{ lead.registers }} </td>
                        <td>
                            <button class="btn btn-danger btn-sm" @click="go_to_detail(lead)" > Detalle </button>
                        </td>
                    </tr>
                </tbody>

            </table>
        </div>

        <!-- Modal Confirm-->
        <div class="modal fade" id="modalConfirm">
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
export  default {
    mounted() {
        this.getLeads();
    },
    props:{
        end_point:{
            type: String,
            require: true
        },
        company_id:{
            type: Number,
            require: true
        },
    },
    data() {
        return {
            input_field : {},
            modal : false,
            leads: [],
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
                    label: 'Nombre completo',
                    name: 'name',
                    orderable: true,
                },
                {
                    label: 'Correo elentrónico',
                    name: 'email',
                    orderable: true,
                },
                {
                    label: 'Primera visita',
                    name: 'StrCreated',
                    orderable: true,
                },
                {
                    label: 'Visitas',
                    name: 'registers_count',
                    orderable: true,
                },
                {
                    label: 'Acciones',
                    name: 'id',
                    orderable: false,
                    component: 'companies-leads-buttons',
                    event: "click",
                    handler: this.go_to_detail,
                    width: 15
                },
            ],
            url_end_point: this.end_point + '/companies/' + this.company_id + '/leads/'
        }
    },
    methods: {
        myTable() {
            $(function () {
                $('#leads-table').DataTable({
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.5/i18n/es-MX.json',
                    },
                });
            })
        },
        getLeads() {
            $.noConflict();
            var urlLeads = "leads/show/json";
            axios.get(urlLeads).then(response => {
                this.leads = response.data;
                this.myTable()
            })
        },
        store() {
            this.errors = [];
            axios.post(this.url_end_point , this.input_field).then(response => {
               this.process_axios_response( response );
            })
           .catch( error => {
               this.process_axios_response_errors( error );
           });
        },
        go_to_detail ( data ) {
            window.location.href =  '/console/companies/' + this.company_id + '/leads/' + data.id;
        },
        open_modal(){
            this.modal.show();
        },
        reset_form(){
            this.input_field = {};
            this.errors = [];
        },
        open_action( id, action ) {
            eval(`this.${action}(id)`);
        },
        edit( id ) {
            axios.get(this.url_end_point + id ).then(response => {
                this.updating = true;
                this.input_field = response.data.data;
                this.open_modal();
            });
        },

        update() {
            this.errors = [];
            axios.put( this.url_end_point + this.input_field.id, this.input_field) .then( response => {
                this.process_axios_response( response );
            })
            .catch( error => {
                this.process_axios_response_errors( error );
            });
        },
        delete_confirm( id ){
            this.modal_confirm = {
                title:`¿Desea eliminar el campo?`,
                body: `<div class="py-4 text-center"> <h2> ¿Estás seguro de eliminar el campo personalizado? </h2></div>`,
                confirm: true,
                id:id,
                modal: new bootstrap.Modal( document.querySelector('#modalConfirm'), {})
            }
            this.modal_confirm.modal.show();
        },
        destroy( id ){
            axios.delete( this.url_end_point + id ) .then( response => {
                if ( response.data.code === 1 ) {
                    this.refresh_table();
                    this.modal_confirm = false;
                    this.modal_confirm.body = `<div class="alert alert-success my-4" >Campo eliminado correctamente</div>` ;
                } else{
                    if( response.data.hasOwnProperty('messages') ) {
                        this.modal_confirm.body = `<div class="alert alert-danger my-4" >${response.data}</div>` ;
                    } else {
                        this.modal_confirm.body = `<div class="alert alert-danger my-4" >Ocurrio un error</div>` ;
                    }
                }
            }).catch( error => {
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
}
</script>
<style>
.table-striped tbody tr:nth-of-type(odd) {
    background-color: rgba(0,0,0,0.05);
}
</style>
