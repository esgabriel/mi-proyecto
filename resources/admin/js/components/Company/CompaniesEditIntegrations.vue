<template>
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Typeform</h4>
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
                    <div class="alert alert-warning" v-for="warning in this.warnings">
                        {{ warning }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form>
                        <div class="form-row">
                            <div class="form-group col-lg-12">
                                <label class="font-weight-semibold" for="type_form">Access token</label>
                                <input type="text" class="form-control" id="type_form" placeholder="Typerform Key"
                                    v-model="company_ob.integrations.type_form.key" name="type_form" >
                            </div>
                            <div class="form-group col-lg-12">
                                <label class="font-weight-semibold" for="mailgun">Mailgun</label>
                                <input type="text" class="form-control" id="mailgun_doamin" placeholder="Mailgun Domain"
                                    v-model="company_ob.integrations.mailgun.domain" name="mailgun" >
                                <input type="text" class="form-control mt-1" id="mailgun_key" placeholder="Mailgun Key"
                                    v-model="company_ob.integrations.mailgun.key" name="mailgun" >
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card-footer">
                    <button type="button" class="btn btn-default" v-on:click="go_back()">Cancelar</button>
                    <button type="button" class="btn btn-primary" v-on:click="update()"> Actualizar</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "CompaniesEditIntegrations",
    props: {
        company: {
            require: true
        },
        end_point: {
            type: String,
            require: true
        },
    },
    data() {
        return {
            company_ob: this.company,
            success: [],
            errors: [],
            warnings: [],
            modal: false,
            modal_confirm: {
                title: '',
                body: '',
                id: ''
            },
        }
    },

    methods: {
        go_back() {
            window.location.href = 'edit';
        },
        update() {
            axios.put(this.end_point + '/companies/' + this.company_ob.id, this.company_ob)
                .then(response => {
                    console.log(response)
                    this.process_axios_response(response);
                })
                .catch(error => {
                    console.log(error)
                    this.process_axios_response_errors(error);
                });

        },
        process_axios_response(response) {
            if (response.data.code === 1) {
                this.success.push('Integraciones actualizadas correctamente');
                window.location.href = 'edit';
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
            this.company_ob = {};

        },
    }
}
</script>

<style scoped></style>
