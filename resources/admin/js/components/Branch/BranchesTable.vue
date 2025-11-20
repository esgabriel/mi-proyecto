<template>
    <div class="card">
        <div class="card-body">
            <h1 class="text-center">Sucursales registradas</h1>

            <!-- Button to Open the Modal -->
            <button type="button" class="btn btn-primary my-2" v-on:click="open_modal()">
                Nuevo
            </button>

            <!-- The Modal -->
            <div class="modal fade" id="FormModal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <!-- Modal Header -->
                        <div class="modal-header">
                            <h4 class="modal-title">Datos de la sucursal</h4>
                        </div>
                        <!-- Modal body -->
                        <div class="modal-body">
                            <div class="alert alert-danger" v-for="error in this.errors">
                                {{ error }}
                            </div>
                            <form enctype="multipart/form-data" class="form-content">
                                <div>
                                    <label for="name">Nombre</label>
                                    <input v-model="branch.name" type="text" class="form-control" maxlength="150" id="name"
                                        name="name" placeholder="Nombre de la sucursal" required>
                                </div>
                                <div>
                                    <label for="logo" class="mt-2">Logo</label>
                                    <br>
                                    <input type="file" @change="on_file_selected" class="mb-2" id="logo" name="logo"
                                        accept="image/*">
                                </div>
                                <div>
                                    <label for="address">Dirección</label>
                                    <input v-model="branch.address" type="text" class="form-control" maxlength="150"
                                        id="address" name="address" placeholder="Dirección de la sucursal">
                                </div>
                                <div>
                                    <label for="city">Ciudad</label>
                                    <input v-model="branch.city" type="text" class="form-control" maxlength="150" id="city"
                                        name="city" placeholder="Ciudad de la sucursal">
                                </div>
                                <div>
                                    <label for="state">Estado</label>
                                    <input v-model="branch.state" type="text" class="form-control" maxlength="150"
                                        id="state" name="state" placeholder="Estado de la sucursal">
                                </div>
                                <div>
                                    <label for="zip_code">Código postal</label>
                                    <input v-model="branch.zip_code" type="number" class="form-control" maxlength="15"
                                        id="zip_code" name="zip_code" placeholder="Código postal de la sucursal">
                                </div>
                                <div>
                                    <label>Marca</label>
                                    <select name="brand_id" id="brand_id" class="form-control" v-model="branch.brand_id"
                                        required>
                                        <option v-for="brand in brands" :value="brand.id">{{ brand.name }}</option>
                                    </select>
                                </div>
                                <!-- Modal footer -->
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>

                                    <button type="button" class="btn btn-primary" v-if="updating" v-on:click="update()">
                                        Guardar</button>
                                    <button type="button" class="btn btn-primary" v-else v-on:click="store()">Guardar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <table class="table" id="branches-table">
                <thead>
                    <tr>
                        <th scope="col">Nombre</th>
                        <th scope="col">Marca</th>
                        <th scope="col" class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="branch in branches">
                        <td>
                            <div class="d-flex align-items-center cursor-pointer">
                                <div class="avatar avatar-image">
                                    <img :src="branch.UrlLogo" alt="">
                                </div>
                                <div class="m-l-10">
                                    <div class="m-b-0 text-dark font-weight-semibold">{{ branch.name }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ branch.brand.name }}</td>
                        <td class="text-center">
                            <div>
                                <button class="btn btn-warning btn-sm" v-on:click="edit(branch.id)"> Editar
                                </button>
                                <!-- <button class="btn btn-danger btn-sm" v-on:click="delete_confirm(branch.id)">
                                    Eliminar </button> -->
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="text-center">
                <div class="spinner-border text-primary" hidden="true" role="status" />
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
            branch: {},
            branches: [],
            modal: false,
            updating: false,
            errors: [],
            modal_confirm: {
                title: '',
                body: '',
                confirm: '',
                id: ''
            },
            found_errors: {},
            columns: [
                {
                    label: 'Nombre',
                    name: 'name',
                    orderable: true,
                    component: 'companies-branches-logo',
                },
                {
                    label: 'Marca',
                    name: 'brand.name',
                    orderable: false,
                },
                {
                    label: 'Acciones',
                    name: 'id',
                    orderable: false,
                    component: 'companies-branches-buttons',
                    event: "click",
                    handler: this.open_action,
                    width: 25
                },
            ],
            brands: [],
            url_end_point: this.end_point + '/companies/' + this.company_id + '/branches/',
            modal_title: ''
        }
    },

    methods: {
        myTable() {
            $(function () {
                $('#branches-table').DataTable({
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.5/i18n/es-MX.json',
                    },
                });
            })
        },
        getBranches() {
            $.noConflict();
            var urlBranches = "branches/show";
            axios.get(urlBranches).then(response => {
                this.branches = response.data;
                this.myTable()
            })
        },
        open_action(id, action) {
            eval(`this.${action}(id)`);
        },
        open_modal() {
            this.modal.show();
        },
        reset_form() {
            this.branch = {};
            this.errors = [];
        },
        store() {
            this.errors = [];
            let form_data = new FormData();
            console.log(this.branch.logo);
            this.branch.logo !== undefined ? form_data.append('logo', this.branch.logo) : form_data.append('logo', '');
            this.branch.name !== undefined ? form_data.append('name', this.branch.name) : form_data.append('name', '');
            this.branch.brand_id !== undefined ? form_data.append('brand_id', this.branch.brand_id) : form_data.append('brand_id', '');
            this.branch.address !== undefined ? form_data.append('address', this.branch.address) : form_data.append('address', '');
            this.branch.city !== undefined ? form_data.append('city', this.branch.city) : form_data.append('city', '');
            this.branch.state !== undefined ? form_data.append('state', this.branch.state) : form_data.append('state', '');
            this.branch.zip_code !== undefined ? form_data.append('zip_code', this.branch.zip_code) : form_data.append('zip_code', '');
            this.branch.company_id !== undefined ? form_data.append('company_id', this.company_id) : form_data.append('company_id', '');
            $(".btn-primary").attr("disabled", true);
            axios.post(this.url_end_point, form_data)
                .then(response => {
                    console.log(response);
                    document.querySelector('#logo').value = '';
                    window.location.reload();
                    this.process_axios_response(response);
                })
                .catch(error => {
                    console.log('in error')
                    console.log(error);
                    this.process_axios_response_errors(error);
                });
        },

        edit(id) {
            axios.get(this.url_end_point + id).then(response => {
                this.updating = true;
                this.branch = response.data.data;
                this.open_modal();
            });
        },

        update() {
            let form_data = new FormData();
            form_data.append('logo', this.branch.logo);
            form_data.append('name', this.branch.name);
            form_data.append('brand_id', this.branch.brand_id);
            form_data.append('address', this.branch.address);
            form_data.append('city', this.branch.city);
            form_data.append('state', this.branch.state);
            form_data.append('zip_code', this.branch.zip_code);
            form_data.append('_method', 'PUT');
            this.errors = [];
            $(".btn-primary").attr("disabled", true);

            axios.post(this.url_end_point + this.branch.id, form_data)
                .then(response => {
                    console.log(response);
                    window.location.reload();
                    this.process_axios_response(response);
                })
                .catch(error => {
                    console.log(error);
                    this.process_axios_response_errors(error);
                });
        },
        delete_confirm(id) {
            this.modal_confirm = {
                title: `¿Desea eliminar sucursal?`,
                body: `<div class="py-4 text-center"> <h2> ¿Estás seguro de eliminar esta sucursal? </h2></div>`,
                confirm: true,
                id: id,
                modal: new bootstrap.Modal(document.querySelector('#modalConfirm'), {})
            }
            this.modal_confirm.modal.show();
        },
        destroy(id) {
            axios.delete(this.url_end_point + id).then(response => {
                if (response.data.code === 1) {
                    window.location.reload();
                    this.modal_confirm.com = false;
                    this.modal_confirm.body = `<div class="alert alert-success my-4" >Sucursal eliminada correctamente</div>`;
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
        process_axios_response(response) {
            $(".btn-primary").attr("disabled", false);
            if (response.data.code === 1) {
                this.modal.hide();
                this.reset_form();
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
            $(".btn-primary").attr("disabled", false);
            $(".btn-primary").text("Guardar");
            this.errors.push(error.response.data.data);
            this.refresh_table();
        },
        async delete_branches(branch_id) {
            /*let button_ = event.target;
            let spinner = button_.querySelector('.spinner-border-sm');
            button_.setAttribute("disabled", true);
            spinner.classList.remove('d-none');*/
            const res = await axios.delete(this.url_end_point + branch_id);
            this.refresh_table();
        },

        async get_all_brands() {
            try {
                const res = await axios.get(this.end_point + '/companies/' + this.company_id + '/brands/brand_list/?get_all=true');
                this.brands = res.data;
                console.log(this.brands);
            } catch (error) {
                console.log(error);
                this.found_errors = error.response.data.errors;
            }
        },
        on_file_selected(event) {
            this.branch.logo = event.target.files[0];
        },
        refresh_table() {
            this.$refs.data_table.getData();
        },
    },
    mounted() {
        const vm = this;
        //Update on close add and edit
        let elModal = $('#FormModal');
        elModal.on('hidden.bs.modal', function (event) {
            console.log("Close modal");
            vm.reset_form();
        })
        this.get_all_brands();
        this.getBranches();
        this.modal = new bootstrap.Modal(document.querySelector('#FormModal'), {});
    }
}

</script>
