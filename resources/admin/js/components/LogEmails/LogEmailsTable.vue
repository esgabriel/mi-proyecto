<template>
    <div class="card">
        <div class="card-body">
            <h1 class="text-center">Logs emails</h1>
            <table class="table" id="log-emails-table">
                <thead>
                    <tr>
                        <th scope="col">Código</th>
                        <th scope="col">Fecha</th>
                        <th scope="col">Lead</th>
                        <th scope="col">Tipo</th>
                        <th scope="col">ID Mensaje</th>
                        <th scope="col">ID Registro</th>
                        <th scope="col">Fuente de datos</th>
                        <th scope="col">Campaña de Email</th>
                        <th scope="col">Error</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="log_email in log_emails">
                        <td>{{ log_email.status }}</td>
                        <td>{{ log_email.created_at }}</td>
                        <td>{{ log_email.lead }}</td>
                        <td>{{ log_email.type }}</td>
                        <td>{{ log_email.message_id }}</td>
                        <td>{{ log_email.data_source_register_id }}</td>
                        <td>{{ log_email.data_source }}</td>
                        <td>{{ log_email.email_campaign_id }}</td>
                        <td>{{ log_email.error }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script>
export default {
    mounted(){
        this.getLogEmails();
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
            log_emails: [],
            columns: [
                {
                    label: 'Status Code',
                    name: 'status',
                    orderable: true,
                }, {
                    label: 'Created',
                    name: 'created_at',
                    orderable: true,
                    component: 'log-emails-table-created',
                },
                {
                    label: 'Nombre del Lead',
                    name: 'lead.name',
                    orderable: false,
                },
                {
                    label: 'type',
                    name: 'type',
                    orderable: false,
                },
                {
                    label: 'message_id',
                    name: 'message_id',
                    orderable: false,
                },
                {
                    label: 'data_source_register_id',
                    name: 'data_source_register_id',
                    orderable: false,
                },
                {
                    label: 'Fuente de datos',
                    name: 'data_source.name',
                    orderable: false,
                },
                {
                    label: 'email_campaign_id',
                    name: 'email_campaign_id',
                    orderable: false,
                },
                {
                    label: 'Error',
                    name: 'JsonRequest.message',
                    orderable: false,
                },
                {
                    label: 'request',
                    name: '',
                    orderable: false,
                    component: 'logs-email-buttons',
                    event: "click",
                    handler: this.updateSelectedModal,
                },

            ],

            selectedRow: {},

            url_end_point: this.end_point + '/dashboard/log_emails/',
        }
    },
    methods: {
        myTable() {
            $(function () {
                $('#log-emails-table').DataTable({
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.5/i18n/es-MX.json',
                    },
                });
            })
        },
        getLogEmails() {
            $.noConflict();
            var urlLogsEmails = "log_emails/show";
            axios.get(urlLogsEmails).then(response => {
                this.log_emails = response.data;
                this.myTable()
            })
        },
        updateSelectedModal(data) {
            this.selectedRow = data;
        }
    },

}
</script>

<style scoped></style>
