<template>
    <div class="card">
        <div class="card-body">
            <h1 class="text-center">Detalle</h1>
            <hr>

            <data-table ref="data_table"
                        :columns="columns"
                        :url="this.url_end_point"
                        :translate="{ nextButton: 'Siguiente', previousButton: 'Anterior', placeholderSearch: 'Buscar'}"
            >
            </data-table>
        </div>
    </div>

</template>

<script>
import DataTable from 'laravel-vue-datatable';
Vue.use(DataTable);
export default {
   
    props:{
        end_point:{
            type: String,
            require: true
        },
        company_id:{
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
                    label: 'Status',
                    name: 'status',
                    orderable: true,
                },
                {
                    label: 'Info',
                    name: 'preview_data',
                    orderable: true,
                },
                {
                    label: 'Error',
                    name: '',
                    orderable: true,
                },
                {
                    label: 'Data',
                    name: '',
                    orderable: true,
                },
                {
                    label: 'Date',
                    name: 'created_at',
                    orderable: true,
                },
               
               
            ],
            brands: [],
            branches: [],
            url_end_point: this.end_point + '/companies/' + this.company_id + '/data-sources/'
        }
    },

    methods: {
       

    }

}
</script>

<style>
.table-striped tbody tr:nth-of-type(odd) {
    background-color: rgba(0,0,0,0.05);
}
</style>
