<template>
    <div>
        <h2>Importar csv</h2>
            <div class="row">
                <div class="col-lg-6">
                    <input type="file" name="csv_file" id="csv_file" placeholder="Archivo CSV" class="form-control" v-on:change="onChange">
                </div>
                <div class="col-lg-4">
                    <a  href="#" class="btn btn-success" v-on:click="send_csv_file"> 1. Configurar columnas</a>
                </div>
            </div>
            <div class="row">
            <br>
            <div class="col-lg-6" ><h2>Archivos importados</h2></div>
            <div class="col-lg-4">
                <a  href="#" class="btn btn-success" v-on:click="refresh_table"> 2. Actualizar</a>
        </div>
    </div>
        <table class="table" id="imports-table">
            <thead>
            <tr>
                <th scope="col">Fecha</th>
                <th scope="col">Archivo </th>
                <th scope="col">OK</th>
                <th scope="col">Error</th>
                <th scope="col">Estado</th>
                <th scope="col" class="text-center">Acciones</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="file in files_imports">
                <td>{{ new Date(file.created_at).toLocaleString('es-MX') }}</td>
                <td>{{ file.file_name }}</td>
                <td>{{ file.ok }}</td>
                <td>{{ file.fail }}</td>
                <td>{{ file.StrStatus }}</td>
                <td class="text-center">
                    <button class="btn btn-warning btn-sm"  v-on:click="edit(file.id)" v-show="(file.status === 0 )" > Procesar </button>
                    <button class="btn btn-success btn-sm" v-on:click="show(file.id)" v-show="(file.status === 2 )" > Detalle </button>
                    <button class="btn btn-success btn-sm" v-on:click="show(file.id)" v-show="(file.status === 1 )" > Detalle </button>
                    <button class="btn btn-danger btn-sm"  v-on:click="destroy(file.id)" > Eliminar </button>
                </td>
            </tr>
            </tbody>
        </table>
        <!-- Modal set fields-->
        <div class="modal fade" id="modalSetFields">
            <div class="modal-dialog modal-dialog-scrollable modal-lg" style="max-width: 100%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal-confirm-title" > Configurar columnas / Vista previa </h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <i class="anticon anticon-close"></i>
                        </button>
                    </div>
                    <div class="modal-body" id="modalSetFields-body" >
                        <div class="row">
                            <div class="col-12">
                                <table class="table table-bordered table-condensed table-hover">
                                    <tr v-for="row in file_saved.preview_data ">
                                        <td v-for="col in row"> {{ col }}  </td>
                                    </tr>
                                    <tr>
                                        <th v-for="(col, key) in file_saved.preview_data[0]">
                                            <select v-model="fields_detail[key]" class="form-control form-control-sm">
                                                <option value="ignore"> Ignorar </option>
                                                <option v-for="field in data_source.custom_fields" v-bind:value="field.id">{{field.label}}</option>
                                                <option value="created_at"> Fecha de creación</option>
                                            </select>
                                        </th>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" id="modal-confirm-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-success" v-on:click="process_data"  data-dismiss="modal"  > Procesar</button>
                    </div>
                </div>
            </div>
        </div>


    </div>
</template>

<script>

export default {
    name: "DatasourceImportComponent",
    props: {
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
        data_source:{
            require: true
        }
    },
    data () {
        return{
            file : null,
            files_imports: [],
            url_end_point: `${this.end_point}/companies/${this.company_id}/data-sources/${this.data_source.id}/import`,
            columns:[
                {
                    label: 'Fecha',
                    name: 'created_at',
                    orderable: true,
                },
                {
                    label: 'Archivo',
                    name: 'file_name',
                    orderable: true,
                }
                ,{
                    label: 'Ok',
                    name: 'ok',
                    orderable: true,
                },{
                    label: 'Error',
                    name: 'fail',
                    orderable: true,
                },
                {
                    label: 'Estatus',
                    name: 'StrStatus',
                    orderable: true,
                },
                {
                    label: 'Acciones',
                    name: 'id',
                    orderable: false,
                    component: 'data-source-import-buttons',
                    event: "click",
                    handler: this.open_action,
                    width: 25
                },
            ],
            file_saved:{
                preview_data:[],
            },
            fields_detail:[]
        }
    },
    methods: {
        myTable() {
            jQuery(function () {
                $('#imports-table').DataTable({
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.5/i18n/es-MX.json',
                    },
                });
            })
        },
        getImports() {
            jQuery.noConflict();
            var urlImports = "/console/companies/" + this.company_id + "/data-sources/" + this.data_source.id + "/imports";
            axios.get(urlImports).then(response => {
                this.files_imports = response.data;
                this.myTable()
            })
        },
        process_data(){
          axios.put(`${this.url_end_point}/${this.file_saved.id}`, { fields_detail:this.fields_detail })
            .then( res => {
                console.log(res.data);
                this.modal.hide();
            })
            .catch( err => {
                console.error(err)
            });
          this.refresh_table();
        },
        onChange(e) {
            this.file = e.target.files[0];
        },
        open_action( id, action ) {
            eval(`this.${action}(id)`);
        },
        edit( id ) {
            axios.get(this.url_end_point + '/' + id ).then(response => {
                this.preview(response.data)
                /*this.updating = true;
                this.notification = response.data.data;
                $('#summernote').summernote('code', response.data.data.body);
                this.open_modal();*/
            });
        },
        show( id ){

            window.open(`/console/companies/${this.company_id}/data-sources/${this.data_source.id}/import/${id}`, )
            console.log(id)
        },
        destroy( id ) {
            axios.delete(this.url_end_point + '/' + id).then(response => {
                this.refresh_table();
            }).catch(error => {
                console.log('in error')
                console.log(error)
            });
        },
        send_csv_file(){
            const config = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            }
            let data = new FormData();
            data.append('csv_file', this.file);
            axios.post(this.url_end_point, data, config)
                .then( res => {
                     this.preview(res.data);
                })
                .catch( err => {
                    console.error(err)
                });
        },
        preview( data ){
            this.file_saved = data;
            this.modal.show();
        },
        reset_form(){
            this.file_saved = {
                preview_data:[],
            }
            this.fields_detail = []
            this.file = null;
        },
        refresh_table() {
            var table = $('#imports-table').DataTable();
            table.destroy();
            this.getImports();
        },
    },
    mounted() {
        this.getImports();
        //modalSetFields
        const vm = this;
        //Update on close add and edit
        let elModal = $('#modalSetFields');
        elModal.on('hidden.bs.modal', function (event) {
            console.log("Close modal");
            vm.reset_form();
        })
        this.modal = new bootstrap.Modal( document.querySelector('#modalSetFields'), {});
    }

}

</script>

