<template>
    <div>
        <div class="row">
            <div class="col">
                <h2>Aiwifi <br> <small class="text-muted"> Configura los campos para recibir datos desde Aiwifi </small> </h2>
                <div class="alert alert-primary mt-3">
                    <div class="d-flex align-items-center justify-content-start">
                        <span class="alert-icon">
                            <i class="anticon anticon-info-o"></i>
                        </span>
                        <span>ULR del webhook para recibir datos en este Data Source desde AiWifi: <strong><em> {{end_point_aiwifi}}  </em></strong> </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <table class="table table-bordered">
                    <tr>
                        <th>Campo Hangar</th>
                        <th>Valor conexión Wifi</th>
                    </tr>
                    <tr v-for="input_field in data_source.custom_fields">
                        <td>{{input_field.label}}</td>
                        <td>
                            <input type="text"
                                   class="form-control"
                                   name="id_wifi"
                                   v-model="input_field.id_wifi"
                                   v-if="is_editable(input_field)"
                            >
                            <input disabled class="form-control"  v-else :value="input_field.id">
                            <!--                            <input type="text"
                                                               class="form-control"
                                                               name="id_wifi"
                                                               v-model="input_field.id_wifi"
                                                               v-else
                                                        >-->
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</template>

<script>

export default {
    name: "DatasourceAiwifiIntegration",
    props: {
        data_source:{
            require: true
        },
        end_point_aiwifi:{
            require: true
        }
    },
    data () {
        return{
        }
    },
    methods: {
        update() {
            this.$emit('update_data_source')
        },
        is_editable( _field ) {
            if( _field.id.indexOf('lead_') === 0 ){
                return false
            }else if( _field.id.indexOf('wifi_') === 0 ){
                return false
            }
            return true
        },

    },
    mounted() {

    }

}

</script>
