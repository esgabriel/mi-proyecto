<template>
    <div class="card">
        <div class="card-body">
            <h1 class="text-center">Marcas registradas</h1>
            <hr>

            <!-- Button to Open the Modal -->
            <button @click="updating = false; open_modal();" type="button" class="btn btn-primary my-4">
                Agregar marca
            </button>

            <!-- The Modal -->
            <div class="modal" :class="{ show_modal: modal }">
                <div class="modal-dialog">
                    <div class="modal-content">

                        <!-- Modal Header -->
                        <div class="modal-header">
                            <h4 class="modal-title">{{ modal_title }}</h4>
                            <button @click="close_modal(); updating = true;" type="button" class="close"
                                data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <form @submit="on_upload" enctype="multipart/form-data">
                                <div>
                                    <label for="name">Nombre</label>
                                    <input v-model="brand.name" type="text" class="form-control" maxlength="150" id="name"
                                        name="name" placeholder="Nombre de la marca" required>
                                </div>
                                <div>
                                    <label for="logo_file" class="mt-2">Logo</label>
                                    <br>
                                    <input type="file" @change="on_file_selected" class="mb-2" id="logo_file"
                                        name="logo_file" accept="image/*">
                                </div>
                                <!-- Modal footer -->
                                <div class="modal-footer">
                                    <button @click="close_modal(); updating = true;" type="button" class="btn btn-secondary"
                                        data-dismiss="modal">Cancelar</button>
                                    <button class="btn btn-success" data-dismiss="modal"
                                        id="submit_updating">Guardar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <table class="table" id="brands-table">
                <thead>
                    <tr>
                        <th scope="col"></th>
                        <th scope="col">Nombre</th>
                        <th scope="col" class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="brand in brands">
                        <td>
                            <div v-if="brand.logo === null">
                                <span>No hay un logo cargado</span>
                            </div>
                            <div v-else>
                                <img :src="brand.UrlLogo" alt="" style="width: 100px; height: 100px;">
                            </div>
                        </td>
                        <td>{{ brand.name }}</td>
                        <td class="text-center">
                            <div>
                                <button class="btn btn-warning btn-sm" v-on:click="open_modal(brand)"> Editar
                                </button>
                                <!-- <button class="btn btn-danger btn-sm" v-on:click="delete_confirm(brand.id)">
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
            brand: {
                name: '',
                logo: '',
                logo_file: '',
                company: {}
            },
            pagination: {
                page: 1,
                per_page: 5,
            },
            modal: false,
            modal_confirm: {
                title: '',
                body: '',
                confirm: '',
                id: ''
            },
            errors: {},
            updating: true,
            modal_title: '',
            brands: [],
            companies: [],
            found_errors: {},
            brand_id: 0,
            columns: [
                {
                    label: '',
                    name: 'UrlLogo',
                    orderable: false,
                    component: 'companies-brands-image',
                },
                {
                    label: 'Nombre',
                    name: 'name',
                    orderable: true,
                },
                {
                    label: 'Acciones',
                    name: 'id',
                    orderable: false,
                    component: 'companies-brands-buttons',
                    event: "click",
                    handler: this.open_action,
                    width: 18
                },
            ],
            url_end_point: this.end_point + '/companies/' + this.company_id + '/brands/'
        }
    },

    methods: {
        myTable() {
            $(function () {
                $('#brands-table').DataTable({
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.5/i18n/es-MX.json',
                    },
                });
            })
        },
        getBrands() {
            $.noConflict();
            var urlBrands = "brands/show";
            axios.get(urlBrands).then(response => {
                this.brands = response.data;
                this.myTable()
            })
        },
        async list_brands() {
            $(".text-primary").attr("hidden", false);
            const res = await axios.get(this.url_end_point);
            this.brands = res.data;
            $(".text-primary").attr("hidden", true);
        },
        delete_confirm(id) {
            this.modal_confirm = {
                title: `¿Desea eliminar marca?`,
                body: `<div class="py-4 text-center"> <h2> ¿Estás seguro de eliminar esta marca? </h2></div>`,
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
                    this.modal_confirm.body = `<div class="alert alert-success my-4" >Marca eliminada correctamente</div>`;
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
            /*console.log(event.target)
            let button_ = event.target;
            let spinner = button_.querySelector('.spinner-border-sm');
            button_.setAttribute("disabled", true);
            spinner.classList.remove('d-none');*/
            //axios.delete(this.url_end_point + brand_id);
            //this.list_brands();
        },
        open_modal(brand = {}) {
            this.modal = 1;
            if (this.updating) {
                this.modal_title = "Actualizando marca";
                this.brand_id = brand.id;
                this.brand.name = brand.name;
                this.brand.logo = brand.logo;
            } else {
                this.modal_title = "Agregando marca"
                this.brand_id = 0;
                this.brand.name = '';
                this.brand.logo = '';
            }
        },

        close_modal() {
            this.modal = 0;
            this.found_errors = {};
            this.brand.logo_file = '';
            this.companies = '';
        },

        on_file_selected(event) {
            this.brand.logo_file = event.target.files[0];
            console.log(this.brand.logo_file);
        },

        async on_upload(e) {
            e.preventDefault();
            let existingObj = this;
            const config = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            }
            //creating form data
            let form_data = new FormData();
            if ((typeof this.brand.logo_file !== "undefined") && (this.brand.logo_file !== null)) {
                form_data.append('logo_file', this.brand.logo_file);
            }
            form_data.append('name', this.brand.name);

            if (this.updating) {
                $(".btn-success").attr("disabled", true);
                $(".btn-success").text("Guardando...");

                form_data.append('_method', 'PUT');
                await axios.post(this.url_end_point + this.brand_id, form_data)
                    .then(function (res) {
                        existingObj.success = res.data.success;

                        document.querySelector('#logo_file').value = '';
                    })
                    .catch(function (err) {
                        existingObj.output = err;
                    });
                $(".btn-success").attr("disabled", false);
                $(".btn-success").text("Guardar");
  
                this.close_modal();
                window.location.reload();
                //this.list_brands();

            } else {
                $(".btn-success").attr("disabled", true);
                $(".btn-success").text("Guardando...");
                await axios.post(this.url_end_point, form_data)
                    .then(function (res) {
                        existingObj.success = res.data.success;

                        document.querySelector('#logo_file').value = '';
                    })
                    .catch(function (err) {
                        existingObj.output = err;
                    });
                $(".btn-success").attr("disabled", false);
                $(".btn-success").text("Guardar");
                
                this.close_modal();
                window.location.reload();

            }
        },
        open_action(id, action) {
            eval(`this.${action}(id)`);
        },
        refresh_table() {
            this.$refs.data_table.getData();
        },

    },

    /*created() {
        this.list_brands();
    },*/
    mounted() {
        this.getBrands();
    }
}

</script>
<style>
.show_modal {
    display: list-item;
    opacity: 1;
    background: rgba(44, 38, 75, 0.849);
}
</style>
