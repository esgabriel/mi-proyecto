<template>
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Información general</h4>
        </div>
        <div class="card-body">
            <div class="alert alert-danger" v-for="error in this.errors">
                {{ error }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="alert alert-success" v-for="success in this.success">
                {{ success }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form enctype="multipart/form-data">
                <div class="row">
                  
                    <div class="col-md-6 col-lg-8">
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label class="font-weight-semibold" for="name">Nombre:</label>
                                <input type="text" class="form-control" id="name" placeholder="Nombre de usuario" v-model="admin_users.name" >
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label class="font-weight-semibold" for="first_name">Primer nombre</label>
                                <input v-model="admin_users.first_name" type="text" class="form-control" maxlength="150" id="first_name" name="first_name" placeholder="Primer nombre" >
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label class="font-weight-semibold" for="last_name">Apellido</label>
                                <input v-model="admin_users.last_name" type="text" class="form-control" maxlength="150" id="last_name" name="last_name" placeholder="Apellido" >
                            </div>
                            <div class="form-group col-md-4">
                                <label class="font-weight-semibold" for="state">Email</label>
                                <input v-model="admin_users.email" type="text" class="form-control" maxlength="150" id="email" name="email" placeholder="Correo electrónico" >
                            </div>
                            <div class="form-group col-md-4">
                                <label class="font-weight-semibold" for="state">Password</label>
                                <input v-model="admin_users.password" type="text" class="form-control" maxlength="150" id="password" name="password" placeholder="Contraseña" >
                            </div>
                        </div>
                    </div>
                    <div class="card-footer w-100 mt-3" style="text-align: end;">
                        <button type="button" class="btn btn-default" v-on:click="go_back()">Cancelar</button>
                        <button type="button" class="btn btn-primary" v-on:click="update()"> Actualizar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>

<script>
export default {
    name: "CompaniesEditData",
    props: {
        admin_users:{
            require: true
        },
        end_point:{
            type: String,
            require: true
        },
        views_url: {
            type: String,
            require: true
        }
    },
    data(){
        return {
            errors:[],
            success:[],
            modal: false,
            modal_confirm: {
                title:'',
                body:'',
                id:''
            },
        }
    },
    methods: {
        update() {

            this.errors = [];
            let form_data = new FormData();
            /*if((typeof this.company.logo !== "undefined" ) && (this.company.logo !== null )) {
                form_data.append('logo_file', this.company.logo);
            }*/
            console.log(this.admin_users);
            form_data.append('name', this.admin_users.name);
            form_data.append('first_name', this.admin_users.first_name);
            form_data.append('last_name', this.admin_users.last_name);
            form_data.append('email', this.admin_users.email);
            form_data.append('password', this.admin_users.password);

           
            //form_data.append( 'business_name', this.company.business_name);
            //form_data.append( 'logo', this.company.logo);
       
            form_data.append('_method', 'PUT' );
            axios.post( this.end_point + '/admin-users/' + this.admin_users.id, form_data)
                .then( response => {
                    console.log(response);
                 
                    this.process_axios_response( response );
                })
                .catch( error => {
                    console.log(error)
                    this.process_axios_response_errors( error );
                });
        },
        go_back() {
            window.location.href = '/console/' + 'admin-users/';
        },
        process_axios_response( response ){
            if ( response.data.code === 1 ) {
                this.success.push('Compañia actualizada correctamente');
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
        },
        reset_form(){
            this.admin_users = {};
            this.errors = [];
        },
      
    }
}
</script>

<style scoped>

</style>
