<template>
    <div>
        <div class="row">
            <div class="col-lg-8 col-6">

                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Campos de entrada</h2>
                    </div>
                    <div class="card-body">
                        <div class="form-fields-content d-flex flex-column" style="gap: 5px; ">

                            <div class="input-field-item justify-content-between badge badge-blue" style="max-width: 400px" v-for="form_field in orderedFields">
                                <div class="label-input-field mx-2" style="white-space:initial; text-align: left;">
                                    {{form_field.label}}
                                </div>
                                <div class="d-flex">
                                    <div class="meta-buttons">
                                        <button class="btn btn-danger btn-xs btn-add-to-list rounded-0 border-0" v-on:click="remove_field_from_form(form_field)">
                                            <i class="anticon anticon-close"></i>
                                        </button>
                                    </div>
                                    <div class="position-buttons-control d-flex">
                                        <button class="btn btn-primary btn-xs btn-add-to-list rounded-0 border-0" v-on:click="increase_order(form_field)">
                                            <i class="anticon anticon-up"></i>
                                        </button>
                                        <button class="btn btn-primary btn-xs btn-add-to-list rounded-0 border-0" v-on:click="decrease_order(form_field)">
                                            <i class="anticon anticon-down"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-6">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Campos del cliente</h2>
                    </div>
                    <div class="card-body">

                        <div class="client-fields">
                            <div class="input-field-item badge badge-blue" v-for="client_field in client_fields" :id="client_field.id" v-if="!exist_on_form(client_field.id)">
                                <div class="label-input-field mx-2">
                                    {{client_field.label}}
                                </div>
                                <div class="meta-buttons">
                                    <button class="btn btn-primary btn-xs btn-add-to-list rounded-0 border-0" v-on:click="add_lead_field(client_field)">
                                        <i class="anticon anticon-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Campos personalizados</h2>
                    </div>
                    <div class="card-body">

                        <div class="client-fields">
                            <div class="input-field-item badge badge-blue" v-for="custom_field in custom_fields" :id="custom_field.id" v-if="!exist_on_form(custom_field.id_field)">
                                <div class="label-input-field mx-2" style="white-space:initial;text-align: left;">
                                    {{custom_field.label}}
                                </div>
                                <div class="meta-buttons">
                                    <button class="btn btn-primary btn-xs btn-add-to-list rounded-0 border-0" v-on:click="add_custom_field(custom_field)">
                                        <i class="anticon anticon-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "DataSourceForm",
    props:{
        data_source:{
            require: true
        },
        custom_fields:{
            require: true
        },
    },
    computed:{
        orderedFields: function (){
            return _.orderBy(this.data_source.custom_fields, 'order', 'asc')
        }
    },
    data(){
        return{
            client_fields: [
                { "id": 'lead_name', "label":'Nombre'},
                { "id": 'lead_email', "label":'Email'},
                { "id": 'lead_mac', "label":'Mac'},
                { "id": 'lead_gender', "label":'Género'},
                { "id": 'lead_last_name', "label":'Apellidos'},
                { "id": 'lead_birthday', "label":'Cumpleaños'},
                { "id": 'lead_phone', "label":'Teléfono'},
                { "id": 'lead_city', "label":'Ciudad'},
                { "id": 'lead_state', "label":'Estado'},
                { "id": 'lead_country', "label": 'Pais'}
            ],
        }
    },
    methods:{
        add_lead_field(element){
            this.add_field_to_form(element);
        },

        add_custom_field(element){
            console.log(element);
            this.add_field_to_form({
                id: element.id_field,
                label: element.label,
            });
        },

        add_field_to_form(element){
            let ordered = this.data_source.custom_fields.length;
            element.order = ordered;
            this.data_source.custom_fields.push(element);
        },

        increase_order(element) {
            const currentIndex = element.order;
            if (currentIndex > 0) {
                const previousElement = this.data_source.custom_fields.find(item => item.order === currentIndex - 1);
                if (previousElement) {
                previousElement.order++;
                element.order--;
                }
            }
        },

        decrease_order(element) {
            const currentIndex = element.order;
            if (currentIndex < this.data_source.custom_fields.length - 1) {
                const nextElement = this.data_source.custom_fields.find(item => item.order === currentIndex + 1);
                if (nextElement) {
                nextElement.order--;
                element.order++;
                }
            }
        },

        remove_field_from_form(element){
          this.data_source.custom_fields.splice(this.data_source.custom_fields.indexOf(element), 1);
        },
        exist_on_form(question_id){
           let result = this.data_source.custom_fields.find(function(element){
                //console.log(`Compare ${question_id} : ${element.id}`);
                return element.id === question_id;
            });
            return typeof result !== 'undefined';
        }
    },
    mounted(){
        /*console.log("start");
        this.data_source.custom_fields.map( (item) => {
            if(!item.order){
                console.log('ORDER NOT EXIST');
                item['order'] = 0;
            }
        } )*/

    }
}
</script>
<style scoped>
.client-fields{
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.input-field-item{
    display: flex;
    align-items: center;
    font-size: 0.8rem;
    padding: 0;
}
</style>
