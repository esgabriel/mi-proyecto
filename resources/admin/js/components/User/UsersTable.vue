<template>
    <div class="card">
        <div class="card-body">
            <h1 class="text-center">Usuarios registrados</h1>
            <hr>

            <!-- Button to Open the Modal -->
            <button @click="updating = false; open_modal();" type="button" class="btn btn-primary my-4">
                Agregar usuario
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
                                <div class="my-2">
                                    <label for="name">Nombre de usuario</label>
                                    <input v-model="user.name" type="text" class="form-control" maxlength="150" id="name"
                                           placeholder="Nombre de usuario">
                                    <span class="text-danger" v-if="found_errors.name">{{ found_errors.name[0] }}</span>
                                </div>
                                <div class="my-2">
                                    <label for="email">Correo electrónico</label>
                                    <input v-model="user.email" type="email" class="form-control" maxlength="150"
                                           id="email" placeholder="Correo electrónico">
                                    <span class="text-danger" v-if="found_errors.email">{{ found_errors.email[0] }}</span>
                                </div>
                                <div class="my-2">
                                    <label for="password">Contraseña</label>
                                    <input v-model="user.password" type="password" class="form-control" minlength="8"
                                           id="password" placeholder="Contraseña">
                                    <span class="text-danger" v-if="found_errors.password">{{ found_errors.password[0] }}</span>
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
            <table class="table" id="users-table">
                <thead>
                <tr>
                    <th scope="col">Nombre de usuario</th>
                    <th scope="col">Correo electrónico</th>
                    <th scope="col" class="text-center">Acciones </th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="user in users">
                    <td>{{ user.name }}</td>
                    <td>{{ user.email }}</td>
                    <td class="text-center">
                        <button @click="updating = true; open_modal(user)"
                                class="btn btn-warning text-dark">Editar</button>
                        <button @click="delete_confirm(user.id)" class="btn btn-danger">
                            <span class="spinner-border spinner-border-sm" role="status" hidden="true"></span>
                            Eliminar
                        </button>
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
            user: {
                name: '',
                email: '',
                password: '',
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
            users: [],
            companies: [],
            found_errors: {},
            user_id: 0,
            columns: [
                {
                    label: 'Nombre de usuario',
                    name: 'name',
                    orderable: true,
                },
                {
                    label: 'Correo electrónico',
                    name: 'email',
                    orderable: true,
                },
                {
                    label: 'Acciones',
                    name: 'id',
                    orderable: false,
                    component: 'users-buttons',
                    event: "click",
                    handler: this.open_action,
                    width: 18
                },
            ],
            url_end_point: this.end_point + '/companies/' + this.company_id + '/users/'
        }
    },

    methods: {
        myTable() {
            $(function () {
                $('#users-table').DataTable({
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.5/i18n/es-MX.json',
                    },
                });
            })
        },
        getUsers() {
            $.noConflict();
            var urlUsers = "users/show";
            axios.get(urlUsers).then(response => {
                this.users = response.data;
                this.myTable()
            })
        },
        async list_users() {
            $(".text-primary").attr("hidden", false);
            const res = await axios.get(this.url_end_point);
            this.users = res.data;
            $(".text-primary").attr("hidden", true);
        },
        delete_confirm(id) {
            this.modal_confirm = {
                title: `¿Desea eliminar el usuario?`,
                body: `<div class="py-4 text-center"> <h2> ¿Estás seguro de eliminar este usuario? </h2></div>`,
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
                    this.modal_confirm.body = `<div class="alert alert-success my-4" >Usuario eliminado correctamente</div>`;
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
        open_modal(user = {}) {
            this.modal = 1;
            if (this.updating) {
                this.modal_title = "Actualizando usuario";
                this.user_id = user.id;
                this.user.name = user.name;
                this.user.email = user.email;
                this.user.password = user.password;
            } else {
                this.modal_title = "Agregando usuario"
                this.user_id = 0;
                this.user.name = '';
                this.user.email = '';
                this.user.password = '';
            }
        },

        close_modal() {
            this.modal = 0;
            this.found_errors = {};
            this.companies = '';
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
            form_data.append('name', this.user.name);
            form_data.append('email', this.user.email);
            form_data.append('password', this.user.password);

            if (this.updating) {
                $(".btn-success").attr("disabled", true);
                $(".btn-success").text("Guardando...");

                form_data.append('_method', 'PUT');
                await axios.post(this.url_end_point + this.user_id, form_data)
                    .then(function (res) {
                        existingObj.success = res.data.success;
                    })
                    .catch(function (err) {
                        existingObj.output = err;
                    });
                $(".btn-success").attr("disabled", false);
                $(".btn-success").text("Guardar");

                this.close_modal();
                window.location.reload();


            } else {
                $(".btn-success").attr("disabled", true);
                $(".btn-success").text("Guardando...");
                await axios.post(this.url_end_point, form_data)
                    .then(function (res) {
                        existingObj.success = res.data.success;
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
        this.getUsers();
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
