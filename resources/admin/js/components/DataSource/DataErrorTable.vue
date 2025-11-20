<template>
    <div class="card">
        <div class="card-body">
            <div class="content">
  </div>
            <h1 class="text-center">Detalle</h1>
            <hr>

            <data-table ref="data_table"
                        :columns="columns"
                        :url="this.url_end_point"
                        :translate="{ nextButton: 'Siguiente', previousButton: 'Anterior', placeholderSearch: 'Buscar'}"
            >
            </data-table>
            <modaldataerror
        :row="selectedRow">
    </modaldataerror>
        </div>
    </div>

</template>

<script>
import DataTable from 'laravel-vue-datatable';
Vue.use(DataTable);
export default {
    name: "DataErrorTable",
    props:{
        end_point:{
            type: String,
            require: true
        },
        company_id:{
            type: Number,
            require: true
        },
        datasource_imports:{
            type: Number,
            require: true
        },

        views_url: {
            type: String,
            require: true
        }
    },
    data() {
        return {
            data_source: {},
            errors:[],
            columns: [
                {
                    label: 'ID',
                    name: 'id',
                    orderable: true,
                },
                {
                    label: 'Status',
                    name: 'status_code',
                    orderable: true,
                    component: 'data-event-error',
                },
             

                {
                    label: 'Error',
                    name: 'JsonRequest.message',
                    orderable: true,
                  
                },
                {
                    label: 'Data',
                    name: 'datasource_import_id',
                    orderable: true,
                },
                {
                    label: 'Date',
                    name: 'created_at',
                    orderable: true,
                },
                
                {
                    label: 'request',
                    name: '',
                    orderable: false,
                    component: 'data-error-table-button',
                    event: "click",
                    handler: this.updateSelectedModal,
                },

               
               
            ],
            selectedRow: {},
            brands: [],
            branches: [],
            url_end_point: this.end_point + '/companies/' + this.company_id + '/ruta/' + this.datasource_imports  
        }
    },

    methods: {

updateSelectedModal(data) {
    this.selectedRow = data;
}
},

}
</script>

<style>
.table-striped tbody tr:nth-of-type(odd) {
    background-color: rgba(0,0,0,0.05);
}
</style>
