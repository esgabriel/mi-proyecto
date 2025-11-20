<template>
    <div class="card">
        <div class="card-body">
            <h1 class="text-center">Registros</h1>
            <hr>
            <table class="table" id="data-source-details-table">
                <thead>
                <tr>

                </tr>
                </thead>
                <tbody>
                <tr v-for="log_email in log_emails">

                </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
<script>
let datatable;
export default {
    mounted(){
        this.getColumns();
        this.getRegistersDetails();
    },
    props: {
        end_point: {
            type: String,
            require: true
        },
        company_id: {
            type: Number,
            require: true
        },
        row: {
            type: Object,
            default: () => ({}),
        },
    },
    data() {
        return {
            registerDetails: [],
            columns: [],

        }
    },
    methods: {
        myTable() {
            $(function () {
                $('#data-source-details-table').DataTable({
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.5/i18n/es-MX.json',
                    },
                });
            })
        },
        getRegistersDetails() {
            $.noConflict();
            var urlRegisterDetails = "log_emails/show";
            axios.get(urlRegisterDetails).then(response => {
                this.registerDetails = response.data;
                this.myTable()
            })
        },
        getColumns(){
            $.noConflict();
            var urlColumns = "log_emails/show";
            axios.get(urlColumns).then(response => {
                this.columns = response.data;
                this.myTable()
            })
        },
        updateSelectedModal(data) {
            this.selectedRow = data;
        }
    },

}
</script>
