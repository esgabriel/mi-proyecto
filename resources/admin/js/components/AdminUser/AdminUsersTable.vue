<template>
    <div class="card">
        <div class="card-body">
            <h1 class="text-center">Administradores registrados</h1>
            <hr>
            <!-- Button to Open the Modal -->
            <button @click="updating = false; open_modal();" type="button" class="btn btn-primary my-4">
                Agregar administrador
            </button>

            <!-- The Modal -->
            <div class="modal" :class="{ show_modal: modal }">
                <div class="modal-dialog">
                    <div class="modal-content">

                        <!-- Modal Header -->
                        <div class="modal-header">
                            <h4 class="modal-title">{{ modal_title }}</h4>
                            <button @click="close_modal();" type="button" class="close"
                                data-dismiss="modal">&times;</button>
                        </div>

                        <!-- Modal body -->
                        <div class="modal-body">
                            <div class="my-2">
                                <label for="first_name">Nombre</label>
                                <input v-model="admin_user.first_name" type="text" class="form-control" maxlength="150"
                                    id="first_name" placeholder="Nombre del administrador">
                                <span class="text-danger" v-if="found_errors.first_name">{{ found_errors.first_name[0]
                                }}</span>
                            </div>
                            <div class="my-2">
                                <label for="last_name">Apellido</label>
                                <input v-model="admin_user.last_name" type="text" class="form-control" maxlength="150"
                                    id="last_name" placeholder="Apellido del administrador">
                                <span class="text-danger" v-if="found_errors.last_name">{{ found_errors.last_name[0]
                                }}</span>
                            </div>
                            <div class="my-2">
                                <label for="name">Nombre de usuario</label>
                                <input v-model="admin_user.name" type="text" class="form-control" maxlength="150" id="name"
                                    placeholder="Nombre de usuario del administrador">
                                <span class="text-danger" v-if="found_errors.name">{{ found_errors.name[0] }}</span>
                            </div>
                            <div class="my-2">
                                <label for="email">Correo electrónico</label>
                                <input v-model="admin_user.email" type="email" class="form-control" maxlength="150"
                                    id="email" placeholder="Correo electrónico del administrador">
                                <span class="text-danger" v-if="found_errors.email">{{ found_errors.email[0] }}</span>
                            </div>
                            <div class="my-2">
                                <label for="password">Contraseña</label>
                                <input v-model="admin_user.password" type="password" class="form-control" minlength="150"
                                    id="password" placeholder="Contraseña del administrador">
                                <span class="text-danger" v-if="found_errors.password">{{ found_errors.password[0] }}</span>
                            </div>

                        </div>




                        <!-- Modal footer -->
                        <div class="modal-footer">
                            <button @click="close_modal();" type="button" class="btn btn-secondary"
                                data-dismiss="modal">Cancelar</button>
                            <button @click="save_admin_user();" type="button" class="btn btn-success"
                                data-dismiss="modal">Guardar</button>
                        </div>

                    </div>
                </div>
            </div>
            <!-- <data-table ref="data_table"
                    :columns="columns"
                    :url="this.end_point"
                    :translate="{ nextButton: 'Siguiente', previousButton: 'Anterior', placeholderSearch: 'Buscar'}"
        >
        </data-table> -->
            <table class="table" id="admin-users-table">
                <thead>
                    <tr>
                        <th scope="col">Nombre</th>
                        <th scope="col">Apellido</th>
                        <th scope="col">Nombre de usuario</th>
                        <th scope="col">Correo electrónico</th>
                        <th scope="col" class="text-center">Acciones </th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="admin_user in admin_users">
                        <td>{{ admin_user.first_name }}</td>
                        <td>{{ admin_user.last_name }}</td>
                        <td>{{ admin_user.name }}</td>
                        <td>{{ admin_user.email }}</td>
                        <td class="text-center">
                            <button @click="updating = true; open_modal(admin_user)"
                                class="btn btn-warning text-dark">Editar</button>
                            <button @click="delete_confirm(admin_user.id)" class="btn btn-danger">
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
            <!--<div class="row">
            <div class="col-4 md-4"></div>
            <div class="col-2 md-4"></div>
            <div class="col-6 md-6">
                <nav>
                    <ul class="pagination">
                        <li class="page-item" :class="{disabled:pagination.page==1}"><a class="page-link" href="#" @click="pagination.page=1, list_admin_users();">&laquo;</a></li>
                        <li class="page-item" :class="{disabled:pagination.page==1}"><a class="page-link" href="#" @click="pagination.page--, list_admin_users();">&lt;</a></li>
                        <li class="page-item" v-for="n in admin_users.last_page" :key="n" :class="{disabled:pagination.page==n}"><a class="page-link" href="#" @click="pagination.page=n, list_admin_users();">{{n}}</a></li>
                        <li class="page-item" :class="{disabled:pagination.page==admin_users.last_page}"><a class="page-link" href="#" @click="pagination.page++, list_admin_users();">&gt;</a></li>
                        <li class="page-item" :class="{disabled:pagination.page==admin_users.last_page}"><a class="page-link" href="#" @click="pagination.page=admin_users.last_page, list_admin_users();">&raquo;</a></li>
                    </ul>
                </nav>
            </div>
        </div>-->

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
    mounted() {
        this.getAdminUsers();
    },
    props: {
        end_point: {
            type: String,
            require: true
        },
    },
    data() {
        return {
            admin_user: {
                name: '',
                first_name: '',
                last_name: '',
                email: '',
                password: '',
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
            admin_users: [],
            found_errors: {},
            admin_user_id: 0,
            columns: [
                {
                    label: 'Nombre',
                    name: 'first_name',
                    orderable: true,
                },
                {
                    label: 'Apellido',
                    name: 'last_name',
                    orderable: true,
                },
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
                    component: 'admin-users-buttons',
                    event: "click",
                    handler: this.open_action,
                    width: 18
                },
            ],
        }
    },

    methods: {
        myTable() {
            $(function () {
                $('#admin-users-table').DataTable({
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.5/i18n/es-MX.json',
                    },
                });
            })
        },
        getAdminUsers() {
            $.noConflict();
            var urlAdminUsers = "admin-users/show";
            axios.get(urlAdminUsers).then(response => {
                this.admin_users = response.data;
                this.myTable()
            })
        },
        edit(id) {
            window.location.href = '/console/' + 'admin-users/' + id + '/edit';
        },
        delete_confirm(id) {
            this.modal_confirm = {
                title: `¿Desea eliminar el usuario administrador?`,
                body: `<div class="py-4 text-center"> <h2> ¿Estás seguro de eliminar el usuario administrador? </h2></div>`,
                confirm: true,
                id: id,
                modal: new bootstrap.Modal(document.querySelector('#modalConfirm'), {})
            }
            this.modal_confirm.modal.show();
        },

        destroy(id) {
            axios.delete(this.end_point + '/' + id).then(response => {
                console.log(response)
                if (response.data.code === 1) {
                    window.location.reload();
                    this.refresh_table();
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
        refresh_table() {
            this.$refs.data_table.getData();
        },

        async delete_admin_user(admin_user_id) {
            $(".btn-danger").attr("disabled", true);
            $(".spinner-border-sm").attr("hidden", false);
            const res = await axios.delete(this.end_point + '/' + admin_user_id);
            //this.list_admin_users();
            $(".btn-danger").attr("disabled", false);
            $(".spinner-border-sm").attr("hidden", true);
        },

        async save_admin_user() {
            $(".btn-success").attr("disabled", true);
            $(".btn-success").text("Guardando...");
            try {
                if (this.updating) {
                    const res = await axios.put(this.end_point + '/' + this.admin_user_id, this.admin_user);
                    console.log(res);
                    $(".btn-success").attr("disabled", false);
                    $(".btn-success").text("Guardar");
                    if (0 === res.data.code) {
                        this.found_errors = res.data.messages;
                    } else {
                        this.close_modal();
                        window.location.reload();
                    }
                } else {
                    const res = await axios.post(this.end_point, this.admin_user);
                    $(".btn-success").attr("disabled", false);
                    $(".btn-success").text("Guardar");
                    console.log(res)
                    if (0 === res.data.code) {
                        this.found_errors = res.data.messages;
                    } else {
                        this.close_modal();
                        window.location.reload();
                    }

                }

            } catch (error) {
                if (error.response.data) {
                    console.log(error)
                    this.found_errors = error.response.data.messages;
                    $(".btn-success").attr("disabled", false);
                    $(".btn-success").text("Guardar");
                }
            }
        },

        open_modal(admin_user = {}) {
            this.modal = 1;
            if (this.updating) {
                this.modal_title = "Actualizando administrador";
                this.admin_user_id = admin_user.id;
                this.admin_user.name = admin_user.name;
                this.admin_user.first_name = admin_user.first_name;
                this.admin_user.last_name = admin_user.last_name;
                this.admin_user.email = admin_user.email;
            } else {
                this.modal_title = "Agregando administrador"
                this.admin_user_id = 0;
                this.admin_user.name = '';
                this.admin_user.first_name = '';
                this.admin_user.last_name = '';
                this.admin_user.email = '';
                this.admin_user.password = '';
            }
        },

        close_modal() {
            this.modal = 0;
            this.found_errors = {};
        },
        open_action(id, action) {
            eval(`this.${action}(id)`);
        },
    },
}

</script>
<style>
.show_modal {
    display: list-item;
    opacity: 1;
    background: rgba(44, 38, 75, 0.849);
}
</style>

