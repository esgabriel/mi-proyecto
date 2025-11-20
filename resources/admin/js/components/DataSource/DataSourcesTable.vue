<template>
    <div class="card">
        <div class="card-body">
            <h1 class="text-center">Fuentes de datos</h1>
            <hr>

            <button type="button" class="btn btn-primary my-2" v-on:click="open_modal()">
                Nuevo
            </button>
            <table class="table" id="dataSources-table">
                <thead>
                    <tr>
                        <th scope="col">Fecha</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Registros</th>
                        <th scope="col">Tipo</th>
                        <th scope="col">Sucursal</th>
                        <th scope="col">Marca</th>
                        <th scope="col" class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="dataSource in dataSources">
                        <td>{{ new Date(dataSource.created_at).toLocaleString('es-MX') }}</td>
                        <td>{{ dataSource.name }}</td>
                        <td>{{ dataSource.registers }}</td>
                        <td>{{ dataSource.type }}</td>
                        <td>{{ dataSource.branch }}</td>
                        <td>{{ dataSource.brand }}</td>
                        <td class="text-center">
                            <div>
                                <button class="btn btn-info btn-sm" v-on:click="show(dataSource.id)"> Registros
                                </button>
                                <button class="btn btn-warning btn-sm" v-on:click="edit(dataSource.id)"> Editar
                                </button>
                                <button class="btn btn-danger btn-sm" v-on:click="delete_confirm(dataSource.id)">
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
                        <h5 class="modal-title">Nueva fuente de datos</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <i class="anticon anticon-close"></i>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <div class="modal-body">
                        <div class="alert alert-danger" v-for="error in this.errors">
                            {{ error }}
                        </div>
                        <form @submit="on_upload" enctype="multipart/form-data">
                            <div>
                                <label for="name">Nombre</label>
                                <input v-model="data_source.name" type="text" class="form-control" maxlength="150" id="name"
                                    name="name" placeholder="Nombre" required>
                            </div>
                            <div class="form-group">
                                <label> Tipo</label>
                                <select v-model="data_source.type" name="type" id="type" class="form-control">
                                    <option value="wifi"> WIFI</option>
                                    <option value="survey"> Encuesta</option>
                                    <option value="api"> API</option>
                                    <option value="legacy"> Histórico</option>
                                </select>
                            </div>
                            <div>
                                <label>Marca</label>
                                <select name="brand_id" id="brand_id" class="form-control" v-model="data_source.brand_id"
                                    @change="get_branches_by_brand($event)">
                                    <option v-for="brand in brands" :value="brand.id">{{ brand.name }}</option>
                                </select>
                            </div>
                            <div>
                                <label>Sucursal</label>
                                <select name="brand_id" id="branch_id" class="form-control" v-model="data_source.branch_id">
                                    <option v-for="branch in branches" :value="branch.id">{{ branch.name }}</option>
                                </select>
                            </div>
                            <!-- Modal footer -->
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                                <button type="button" class="btn btn-primary" @click="store()">Guardar</button>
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
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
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
    name: "DataSourcesTable",
    props: {
        end_point: {
            type: String,
            require: true
        },
        company_id: {
            type: Number,
            require: true
        },
        views_url: {
            type: String,
            require: true
        }
    },
    data() {
        return {
            data_source: {},
            dataSources: [],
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
                    label: 'Fecha',
                    name: 'StrCreated',
                    orderable: true,
                },
                {
                    label: 'Nombre',
                    name: 'name',
                    orderable: true,
                },
                {
                    label: 'Registros',
                    name: 'registers_count',
                    orderable: true,
                },
                {
                    label: 'Tipo',
                    name: 'type',
                    orderable: true,
                },
                {
                    label: 'Sucursal',
                    name: 'branch.name',
                    orderable: true,
                }, {
                    label: 'Marca',
                    name: 'brand.name',
                    orderable: true,
                },
                {
                    label: 'Acciones',
                    name: 'id',
                    orderable: false,
                    component: 'data-source-table-buttons',
                    event: "click",
                    handler: this.open_action,
                    width: 18
                },
            ],
            brands: [],
            branches: [],
            url_end_point: this.end_point + '/companies/' + this.company_id + '/data-sources/'
        }
    },

    methods: {
        myTable() {
            $(function () {
                $('#dataSources-table').DataTable({
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.5/i18n/es-MX.json',
                    },
                });
            })
        },
        getDataSources() {
            $.noConflict();
            var urlDataSources = "data-sources/show";
            axios.get(urlDataSources).then(response => {
                this.dataSources = response.data;
                this.myTable()
            })
        },
        store() {
            this.errors = [];
            axios.post(this.url_end_point, this.data_source)
                .then(response => {
                    console.log(response)
                    this.process_axios_response(response);
                })
                .catch(error => {
                    this.process_axios_response_errors(error);
                });
        },
        open_modal() {
            this.get_all_brands()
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
            window.location.href = this.views_url + '/companies/' + this.company_id + '/data-sources/' + id + '/edit';
        },
        show(id) {
            window.location.href = this.views_url + '/companies/' + this.company_id + '/data-sources/' + id;
        },

        process_axios_response(response) {
            if (response.data.code === 1) {
                this.edit(response.data.data.id, response.data.data.company_id)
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
        async list_data_sources() {
            $(".text-primary").attr("hidden", false);
            const res = await axios.get(this.url_end_point, { params: this.pagination });
            this.data_sources = res.data;
            console.log(this.data_sources);
            $(".text-primary").attr("hidden", true);
        },

        async delete_data_source(source_id) {
            $(".btn-danger").attr("disabled", true);
            $(".spinner-border-sm").attr("hidden", false);
            const res = await axios.delete(this.url_end_point + source_id);
            this.list_data_sources();
            $(".btn-danger").attr("disabled", false);
            $(".spinner-border-sm").attr("hidden", true);
        },

        async get_all_brands() {
            console.log("Getting all brands");
            try {
                const res = await axios.get(this.end_point + '/companies/' + this.company_id + '/brands/brand_list/?get_all=true');
                this.brands = res.data;
                console.log(this.brands);
            } catch (error) {
                console.log(error);
                this.found_errors = error.response.data.errors;
            }
        },

        async get_branches_by_brand(event) {
            console.log("Getting branches of brand selected");
            let brand_id = event.target.value;
            try {
                const res = await axios.get(this.end_point + '/companies/' + this.company_id + '/brands/' + brand_id + '/branches');
                this.branches = res.data;
                console.log(this.branches);
            } catch (error) {
                console.log(error);
                this.found_errors = error.response.data.errors;
            }
        },

        close_modal() {
            this.modal = 0;
            this.found_errors = {};
            this.branch.logo = '';
        },
        on_file_selected(event) {
            this.branch.logo = event.target.files[0];
        },

        on_upload(e) {
            e.preventDefault();

        },

        ellipsis_box(text, max_chars) {
            const limit_text = $(text).text();
            if (limit_text.length > max_chars) {
                const limit = limit_text.substr(0, max_chars) + " ...";
                this.cut_text = text(limit);
            }
        },

        delete_confirm(id) {
            this.modal_confirm = {
                title: ``,
                body: `<div class="py-4 text-center"> <h2> ¿Estás seguro de eliminar la fuente de datos? </h2></div>`,
                confirm: true,
                id: id,
                modal: new bootstrap.Modal(document.querySelector('#modalConfirm'), {})
            }
            this.modal_confirm.modal.show();
        },

        destroy(id) {
            axios.delete(this.url_end_point + id).then(response => {
                if (response.data.code === 1) {
                    this.refresh_table();
                    this.modal_confirm.com = false;
                    this.modal_confirm.body = `<div class="alert alert-success my-4" >Campo eliminado correctamente</div>`;
                } else {
                    if (response.data.hasOwnProperty('messages')) {
                        this.modal_confirm.body = `<div class="alert alert-danger my-4" >${response.data}</div>`;
                    } else {
                        this.modal_confirm.body = `<div class="alert alert-danger my-4" >Ocurrio un error</div>`;
                    }
                }
            }).catch(error => {
                this.errors.push(error.response.data.data);
            });
        },
        refresh_table() {
            this.$refs.data_table.getData();
        },
    },

    mounted() {
        this.getDataSources();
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
