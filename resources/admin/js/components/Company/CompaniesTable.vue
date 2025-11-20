<template>
    <div class="card">
        <div class="card-body">

            <h1 class="text-center">Compañías registradas</h1>
            <hr>

            <!-- Button to Open the Modal -->
            <button @click="updating=false; open_modal();" type="button" class="btn btn-primary my-4">
                Agregar compañía
            </button>

            <!-- The Modal -->
            <div class="modal" :class="{show_modal:modal}">
                <div class="modal-dialog modal-dialog-scrollable">
                    <div class="modal-content">

                        <!-- Modal Header -->
                        <div class="modal-header">
                            <h4 class="modal-title">{{modal_title}}</h4>
                            <button  @click="close_modal(); limpiarseleccion()" type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <!-- Modal body -->
                        <div class="modal-body">
                            <form @submit="on_upload" enctype="multipart/form-data">
                                <div>
                                    <label for="name">Nombre</label>
                                        <input v-model="company.name" type="text" class="form-control" maxlength="140" id="name"
                                            name="name" placeholder="Nombre la compañía" v-on:input="clear_name">
                                    <span class="text-danger" v-if="found_errors.name">
                                        {{ found_errors.name[0] }}
                                    </span>
                                </div>
                                <!--
                                <div>
                                    <label for="business_name">Nombre comercial</label>
                                    <input v-model="company.business_name" type="text" class="form-control" maxlength="150" id="business_name" name="business_name" placeholder="Nombre comercial de la compañía" >
                                </div>-->
                            
                                <label for="logo" class="mt-2">Logo</label>
                                <br>
                                <div>
                                    <input type="file" @change="on_file_selected" class="mb-2" id="logo" 
                                        name="logo" accept="image/*" v-on:click="clear_logo()">
                                    <br>
                                    <span class="text-danger" v-if="found_errors.logo">
                                        {{ found_errors.logo[0] }}
                                    </span>
                                </div>
                                <a @click="limpiarseleccion" id="btnClear" class="btnClear">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trash-x" width="40" height="40" viewBox="0 0 24 24" stroke-width="1.5" stroke="#ff2825" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M4 7h16" />
                                        <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                        <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                        <path d="M10 12l4 4m0 -4l-4 4" />
                                    </svg>
                                </a>
                               
<!--                                <div>
                                    <label for="address">Dirección</label>
                                    <input v-model="company.address" type="text" class="form-control" maxlength="150" id="address" name="address" placeholder="Dirección de la compañía" >
                                </div>
                                <div>
                                    <label for="city">Ciudad</label>
                                    <input v-model="company.city" type="text" class="form-control" maxlength="150" id="city" name="city" placeholder="Ciudad de la compañía" >
                                </div>
                                <div>
                                    <label for="state">Estado</label>
                                    <input v-model="company.state" type="text" class="form-control" maxlength="150" id="state" name="state_name" placeholder="Estado de la compañía" >
                                </div>
                                <div>
                                    <label for="zip_code">Código postal</label>
                                    <input v-model="company.zip_code" type="number" class="form-control" maxlength="15" id="zip_code" name="zip_code" placeholder="Código postal de la compañía" >
                                </div>-->
                                <!-- Modal footer -->
                                <div class="modal-footer">
                                    <button @click="close_modal(); limpiarseleccion()" type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                                    <button class="btn btn-success" data-dismiss="modal" id="submit_updating">Guardar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <table class="table" id="companies-table">
                <thead>
                    <tr>
                        <th scope="col">Nombre</th>
                        <th scope="col">Ciudad</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Código postal</th>
                        <th scope="col" class="text-center"> </th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="company in companies" > 
                        <td>
                            <div class="name_limit">
                                <img :src="company.UrlLogo" alt="" style="width: 50px; height: 50px; border-radius: 50%;">
                                {{" " + company.name}} 
                            </div>
                        </td>

                        <td class="city_limit">{{company.city}}</td>
                        <td class="state_limit">{{company.state}}</td>
                        <td class="zip_code_limit">{{company.zip_code}}</td>
                        <td>
                            <a v-bind:href=" 'companies/' + company.id + '/edit'" class="btn btn-sm btn-info">Editar</a>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="text-center">
                <div class="spinner-border text-primary" hidden="true" role="status"/>
            </div>
        </div>
    </div>
</template>
<script>
export  default {
    mounted() {
        this.getCompanies();
    },
    props:{
        end_point:{
            type: String,
            require: true
        },
        views_url: {
            type: String,
            require: true
        }
    },
    data() {
        return {
            company: {
                name            : '',
                business_name   : '',
                logo            : '',
                address         : '',
                city            : '',
                state           : '',
                zip_code        : '',
                UrlLogo         : '' //added to show the current logo
            },
            pagination: {
                page        : 1,
                per_page    : 5,
            },
            modal           : false,
            modal_confirm: {
                title:'',
                body:'',
                confirm:'',
                id:''
            },
            errors          : {},
            updating        : true,
            modal_title     : '',
            companies       : [],
            found_errors    : {},
            company_id      : 0,
            columns: [
                {
                    label: 'Nombre',
                    name: 'name',
                },
                {
                    label: 'Ciudad',
                    name: 'city',
                    orderable: true,
                },
                {
                    label: 'Estado',
                    name: 'state',
                    orderable: true,
                },
                {
                    label: 'Código postal',
                    name: 'zip_code',
                    orderable: true,
                },
                {
                    label: '',
                    name: 'id',
                    orderable: false,
                    component: 'companies-table-buttons',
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
                $('#companies-table').DataTable({
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.5/i18n/es-MX.json',
                    },
                });
            })
        },
        getCompanies() {
            $.noConflict();
            var urlCompanies = "companies/show/json";
            axios.get(urlCompanies).then(response => {
                this.companies = response.data;
                this.myTable()
            })
        },
        refresh_table() {
            this.$refs.data_table.getData();
        },
        async list_companies() {
            $(".text-primary").attr("hidden", false);
            const res        = await axios.get(this.end_point, {params: this.pagination});
            this.companies = res.data;
            $(".text-primary").attr("hidden", true);
        },

        async delete_company(company_id) {
            console.log(event.target)
            let button_ = event.target;
            let spinner = button_.querySelector('.spinner-border-sm');
            button_.setAttribute("disabled", true);
            spinner.classList.remove('d-none');
            await axios.delete(this.end_point + '/' + company_id);
            await this.list_companies();
        },


        open_modal(company={}) {
            this.modal                      = 1;
            if(this.updating) {
                this.modal_title            = "Actualizando compañía";
                this.company_id             = company.id;
                this.company.name           = company.name;
                this.company.business_name  = company.business_name;
                this.company.logo           = '';
                this.company.address        = company.address;
                this.company.city           = company.city;
                this.company.state          = company.state;
                this.company.zip_code       = company.zip_code;
                this.company.UrlLogo        = company.UrlLogo
            } else {
                this.modal_title            = "Agregando compañía"
                this.company_id             = 0;
                this.company.name           = '';
                this.company.business_name  = '';
                this.company.logo           = '';
                this.company.address        = '';
                this.company.city           = '';
                this.company.state          = '';
                this.company.zip_code       = '';
            }
        },

        close_modal() {
            this.modal          = 0;
            this.found_errors   = {};
            this.company.logo   = '';
            this.company        = {};
        },
        go_to_edit ( id ) {
            window.location.href = this.views_url + '/companies/' + id + '/edit';
        },

        on_file_selected(event) {
            this.company.logo = event.target.files[0];
            console.log(this.company.logo);
            if(this.company.logo){
                var elemento = document.getElementById("btnClear");
                elemento.className = "btnClearShow";
            }
        },
        limpiarseleccion(){
            var btnEliminar = document.getElementById('logo').value ='';
            var elemento = document.getElementById("btnClear");
            elemento.className = "btnClear";
        },
        clear_name() {
            this.found_errors.name = [];
        },
        clear_logo() {
            this.found_errors.logo = [];
        },
        async on_upload(e)
        {
            e.preventDefault();
            let existingObj = this;

            /* if (this.company.logo.size > 1024 * 1024) {
                console.error('Error: La imagen debe ser menor de 1MB.');
                return;
            } */

            const config = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            }

            //creating form data
            let form_data = new FormData();
            form_data.append('logo', this.company.logo);
            form_data.append('name', this.company.name);
            form_data.append( 'business_name', this.company.business_name);
            form_data.append( 'logo', this.company.logo);
            form_data.append( 'address', this.company.address);
            form_data.append( 'city', this.company.city);
            form_data.append( 'state', this.company.state);
            form_data.append( 'zip_code', this.company.zip_code);

            if(this.updating) {
                $(".btn-success").attr("disabled", true);
                $(".btn-success").text("Guardando...");
                form_data.append('_method', 'PUT' );
               await axios.put( this.end_point + '/' + this.company_id, form_data )
                    .then(function (res) {
                        existingObj.success = res.data.success;

                    })
                    .catch(function (err) {
                        existingObj.output = err;
                    })
                    .finally(function () {
                        $(".btn-success").attr("disabled", false);
                        $(".btn-success").text("Guardar");
                    });
                this.close_modal();
                this.list_companies();
                $(".btn-success").attr("disabled", false);
                $(".btn-success").text("Guardar");

            } else {
                $(".btn-success").attr("disabled", true);
                $(".btn-success").text("Guardando...");
               const res = await axios.post(this.end_point, form_data)
                //     .then(function (res) {
                //         existingObj.success = res.data.success;
                //         window.location.reload()    
                //     })
                //     .catch(function (err) {
                //         console.log( err);
                //         console.log('Error');
                //         existingObj.output = err;
                //     });

                // this.close_modal();
                // this.refresh_table();
               // this.list_companies();
               .finally(function () {
                $(".btn-success").attr("disabled", false);
                $(".btn-success").text("Guardar");
            });
                $(".btn-success").attr("disabled", false);
                $(".btn-success").text("Guardar");
                console.log('resultado:',res);
                if (0 === res.data.code) {
                    this.found_errors = res.data.messages;
                    console.log('Code', res.data.code);
                    console.log('Error');
                } else {
                    console.log('Code', res.data.code);
                    console.log('exito');
                    window.location.reload();
                } 

            }
        },
        open_action( id, action ) {
            eval(`this.${action}(id)`);
        },
    },

    /*created() {
        this.list_companies();
    },*/
}

</script>
<style>
.show_modal {
    display    : list-item;
    opacity    : 1;
    background : rgba(44,38,75, 0.849);
}

.btnClear {
    display: none;
}

.btnClearShow {
    display: inline-block;
    cursor: pointer;
}

.name_limit {
    width: auto!important;
    max-width: 600px;
    text-overflow: ellipsis;
    overflow: hidden;
}

</style>