<template>
    <div class="card">
        <div class="card-body">
            <h1 class="text-center">Logs mailgun</h1>
            <table class="table" id="log-mailguns-table">
                <thead>
                    <tr>
                        <th scope="col">Estado</th>
                        <th scope="col">Evento</th>
                        <th scope="col">Solicitud</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="log_mailgun in log_mailguns">
                        <td>{{ log_mailgun.status }}</td>
                        <td>
                            <div v-if="log_mailgun.JsonRequest['event-data'].event === 'delivered'">

                                <span class="badge badge-success">{{ log_mailgun.JsonRequest['event-data'].event }}</span>
                            </div>
                            <div v-else-if="log_mailgun.JsonRequest['event-data'].event === 'opened'">
                                <span class="badge badge-warning">{{ log_mailgun.JsonRequest['event-data'].event }}</span>
                            </div>
                            <div v-else-if="log_mailgun.JsonRequest['event-data'].event === 'failed'">
                                <span class="badge badge-danger">{{ log_mailgun.JsonRequest['event-data'].event }}</span>
                            </div>
                            <div v-else-if="log_mailgun.JsonRequest['event-data'].event === 'unsubscribed'">
                                <span class="badge badge-secondary">{{ log_mailgun.JsonRequest['event-data'].event }}</span>
                            </div>
                            <div v-else-if="log_mailgun.JsonRequest['event-data'].event === 'complained'">
                                <span class="badge badge-dark">{{ log_mailgun.JsonRequest['event-data'].event }}</span>
                            </div>
                            <div v-else-if="log_mailgun.JsonRequest['event-data'].event === 'clicked'">
                                <span class="badge badge-primary">{{ log_mailgun.JsonRequest['event-data'].event }}</span>
                            </div>
                            <div v-else>
                                <span class="badge badge-info">{{ log_mailgun.JsonRequest['event-data'].event }}</span>
                            </div>
                        </td>
                        <td>
                            <button type="button" data-toggle="modal" @click="updateSelectedModal(log_mailgun)"
                                class="btn btn-primary btn-sm" data-target="#exampleModal">
                                Ver
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
            <modal :row="selectedRow">
            </modal>

        </div>
        <!-- The Modal -->
    </div>
</template>
<script>
export default {
    mounted() {
        this.getLogMailguns();
    },
    props: {
        end_point: {
            type: String,
            require: true
        },
        row: {
            type: Object,
            default: () => ({}),
        },
        views_url: {
            type: String,
            require: true
        }

    },
    data() {
        return {
            log_mailguns: [],
            pagination: {
                page: 1,
                per_page: 5,
            },

            columns: [

                {
                    label: 'Status',
                    name: 'status',
                    orderable: true,
                },
                {
                    label: 'Event',
                    name: 'JsonRequest.event-data.event',
                    orderable: true,
                    component: 'log-mailgun-table-events',
                },


                {
                    label: 'request',
                    name: '',
                    orderable: false,
                    component: 'logs-mailgun-buttons',
                    event: "click",
                    handler: this.updateSelectedModal,
                },



            ],

            selectedRow: {},

            url_end_point: this.end_point + '/dashboard/mailgun_logs/',
        }
    },
    methods: {
        myTable() {
            $(function () {
                $('#log-mailguns-table').DataTable({
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.5/i18n/es-MX.json',
                    },
                });
            })
        },
        getLogMailguns() {
            $.noConflict();
            var urlLogsMailGuns = "mailgun_logs/show";
            axios.get(urlLogsMailGuns).then(response => {
                this.log_mailguns = response.data;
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
