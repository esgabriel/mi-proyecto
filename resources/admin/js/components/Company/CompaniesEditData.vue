<template>
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Información general</h4>
        </div>
        <div class="card-body">
            <div class="alert alert-success" v-for="success in this.success">
                {{ success }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6 col-lg-4">
                        <img v-bind:src="company.UrlLogo" alt="" class="w-90" id="company_logo">
                        <br><br>
                        <input type="file" @change="on_file_selected" class="mb-2" id="logo" name="logo" accept="image/*">
                    </div>
                    <div class="col-md-6 col-lg-8">
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label class="font-weight-semibold" for="userName">Nombre:</label>
                                <input type="text" class="form-control" id="userName" placeholder="Nombre de la compañia"
                                    v-model="company.name" required>
                                <span class="text-danger" v-if="errors.name">{{ errors.name }}</span>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label class="font-weight-semibold" for="address">Dirección:</label>
                                <input v-model="company.address" type="text" class="form-control" id="address"
                                    name="address" placeholder="Dirección de la compañía" required>
                                <span class="text-danger" v-if="errors.address">{{ errors.address }}</span>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label class="font-weight-semibold" for="state">Estado</label>
                                <input v-model="company.state" type="text" class="form-control" id="state" name="state"
                                    placeholder="Estado de la compañía" required>
                                <span class="text-danger" v-if="errors.state">{{ errors.state }}</span>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="font-weight-semibold" for="city">Ciudad</label>
                                <input v-model="company.city" type="text" class="form-control" id="city" name="city"
                                    placeholder="Ciudad de la compañía" required>
                                <span class="text-danger" v-if="errors.city">{{ errors.city }}</span>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="font-weight-semibold" for="zip_code">Código Postal</label>
                                <input v-model="company.zip_code" type="text" class="form-control" maxlength="15"
                                    id="zip_code" name="zip_code" placeholder="Código postal de la compañía" required>
                                <span class="text-danger" v-if="errors.zip_code">{{ errors.zip_code }}</span>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <img v-bind:src="company.UrlLogo" alt="" class="w-90" id="company_logo">
                                <br><br>
                                <input type="file" @change="on_file_selected" class="mb-2" id="logo" name="logo"
                                    accept="image/*">
                                <span class="text-danger" v-if="errors.logo">{{ errors.logo }}</span>
                                <button v-if="showDeleteButton" type="button" class="btn btn-danger"
                                    @click="deleteImage">Eliminar</button>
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
        company: {
            require: true
        },
        end_point: {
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
            success: [],
            showDeleteButton: false,
            modal: false,
            modal_confirm: {
                title: '',
                body: '',
                id: ''
            },
            errors: {},
        }
    },
    methods: {
        update() {

            this.errors = [];
            let form_data = new FormData();
            /*if((typeof this.company.logo !== "undefined" ) && (this.company.logo !== null )) {
                form_data.append('logo_file', this.company.logo);
            }*/
            form_data.append('logo', this.company.logo);
            form_data.append('name', this.company.name);
            //form_data.append( 'business_name', this.company.business_name);
            //form_data.append( 'logo', this.company.logo);
            form_data.append('address', this.company.address);
            form_data.append('city', this.company.city);
            form_data.append('state', this.company.state);
            form_data.append('zip_code', this.company.zip_code);
            form_data.append('_method', 'PUT');

            axios.post(this.end_point + '/companies/' + this.company.id, form_data)
                .then(response => {
                    console.log(response);

                    this.process_axios_response(response);
                })
                .catch(error => {
                    console.log(error)
                    this.process_axios_response_errors(error);
                });
        },
        go_back() {
            window.location.href = this.views_url + '/companies';
        },
        process_axios_response(response) {
            if (response.data.code === 1) {
                this.success.push('Compañia actualizada correctamente');
                window.location.href = this.views_url + '/companies';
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
        reset_form() {
            this.company = {};
            this.errors = [];
        },
        on_file_selected(event) {
            this.company.logo = event.target.files[0];
        },
    }
}
</script>

<style scoped></style>
