<template>
    <div>
        <div class="row">
            <div class="col-lg-7">
                <h2>Type Form <br> <small class="text-muted"> Configura los campos para recibir datos desde TypeForm</small> </h2>
            </div>
            <div class="col-lg-5 d-flex justify-content-end align-items-center ">
                <div class="form-row align-items-center">
                    <div class="col-lg-6">
                        <label class="sr-only" for="typeFormID">Typefor ID</label>
                        <input type="text" class="form-control" id="typeFormID" placeholder="Type Form ID Form" v-model="data_source.type_form" v-on:click="span" name="integrations">
                    </div>
                    <div class="col-lg-6">
                        <button class="btn btn-primary" v-on:click="get_fields" id="triggerLoading">
                            <i class="anticon anticon-arrow-down"></i>
                            <i class="anticon anticon-loading m-r-5"></i>
                            <span>Cargar </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col">
                <div class="alert alert-warning" v-for="warning in this.warnings">
                        {{ warning }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <div class="alert alert-primary">
                    <div class="d-flex align-items-center justify-content-start">
                        <span class="alert-icon">
                            <i class="anticon anticon-info-o"></i>
                        </span>
                        <span>ULR del webhook para recibir datos en este Data Source desde TyporForm: <strong><em> {{end_point_type_form}} </em></strong> </span>
                    </div>
                </div>

                <table class="table table-bordered">
                    <tr>
                        <th>Campo typeform</th>
                        <th>Label</th>
                    </tr>
                    <tr v-for="input_field in data_source.custom_fields">
                        <td>
                            <select class="form-control" name="id_type_form" v-model="input_field.tf">
                                <option value="na">N/A</option>
                                <option v-for="type_form_field in type_form_fields" :value="type_form_field.id_tf" :title="type_form_field.label" > {{ type_form_field.label }}</option>
                            </select>
                        </td>
                        <td>{{input_field.label}}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "DataSourceEditTypeformIntegration",
    props: {
        end_point:{
            type: String,
            require: true
        },
        data_source:{
            require: true
        },
        company_id:{
            type: Number,
            require: true
        },
        end_point_type_form: {
            type: String,
            require: true
        },
        company_integrations:{
            require: true
        }
        /*webhook_url:{
            type: String,
            require: true
        }*/
    },
    data () {
        return{
            url_end_point: this.end_point + '/companies/' + this.company_id,
            type_form_fields: [],
            errors:[],
            warnings:[],
            success:[]
        }
    },
    methods: {
        get_fields() {

            let element = document.querySelector('#triggerLoading');
                element.classList.add("is-loading");

            let typeFormID = document.getElementById('typeFormID');
            typeFormID.classList.remove('is-invalid');
            if( typeFormID.value === '' ) {
                typeFormID.classList.add('is-invalid');
                return false;
            }

            console.log( typeFormID.value );

            let $this = this;
            axios.get( this.url_end_point + '/integrations/type-form/forms/' + typeFormID.value )
            .then( function ( res ) {
                $this.type_form_fields = res.data.data;
                console.log( $this.type_form_fields );
                if (res){
                    element.classList.remove("is-loading");
                }
            })

        },
        update() {

        },
        span(){
            let key_integrations= this.company_integrations;
            if (key_integrations == "" || key_integrations == null || key_integrations == "undefined") {
                this.warnings.push('Coloque el token desde la configuración');
            }
            console.log(key_integrations);
        },
        process_axios_response( response ){
            if ( response.data.code === 1 ) {
                this.success.push('Guardado exitosamente')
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
    },
    mounted() {
        if( ( typeof this.data_source.type_form !== "undefined" ) && ( this.data_source.type_form !== "" ) ) {
            this.get_fields();
        }
    }
}
</script>

<style>
.form-control {
    overflow: hidden;
    text-overflow: ellipsis;
}
.table th,
.table td {
    width: 50%;
}
</style>
