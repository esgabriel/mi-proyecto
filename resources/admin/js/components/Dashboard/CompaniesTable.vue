<template>
    <div class="card">
        <div class="card-body">

            <h1 class="text-center">Compañias</h1>
            <hr>
            <table class="table" id="dashboard-table">
                <thead>
                <tr>
                    <th scope="col">Nombre</th>
                    <th scope="col" class="text-center">Acciones</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="company in companies" >
                    <td><img :src="company.UrlLogo" alt="" style="width: 50px; height: 50px; border-radius: 50%;">{{" " + company.name}} </td>
                    <td class="text-center">
                        <button class="btn btn-danger btn-sm" @click="go_to_detail(company)" > Detalle </button>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script>
export default {
    mounted() {
        this.getCompanies();
    },
    props:{
        end_point:{
            type: String,
            require: true
        },
        path_url:{
            type: String,
            require: true
        }
    },
    data() {
        return {
            input_field : {},
            companies: [],
            columns: [
                {
                    label: 'Nombre',
                    name: 'name',
                    orderable: true,
                    component: 'dashboard-company-name-column',
                    event: "click",
                    handler: this.go_to_detail,
                },
                {
                    label: 'Acciones',
                    name: 'id',
                    orderable: false,
                    component: 'dashboard-company-table-button',
                    width: 15,
                    event: "click",
                    handler: this.go_to_detail,
                },
            ],
        }
    },
    methods: {
        myTable() {
            $(function () {
                $('#dashboard-table').DataTable({
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.5/i18n/es-MX.json',
                    },
                });
            })
        },
        getCompanies() {
            $.noConflict();
            var urlCompanies = "console/companies/show/json";
            axios.get(urlCompanies).then(response => {
                this.companies = response.data;
                this.myTable()
            })
        },
        go_to_detail ( data ) {
            window.location.href = this.path_url + '/' + data.id;
        }
    },
}
</script>

<style scoped>

</style>
