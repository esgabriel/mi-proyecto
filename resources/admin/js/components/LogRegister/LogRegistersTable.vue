<template>
    <div class="card">
        <div class="card-body">
            <h1 class="text-center">Log de registros</h1>
            <!-- <data-table ref="data_table"
                        :columns="columns"
                        :url="this.url_end_point"
                        :translate="{ nextButton: 'Siguiente', previousButton: 'Anterior', placeholderSearch: 'Buscar'}"
            >
            </data-table> -->
        </div>

        <table class="table" id="log-registers-table">
            <thead>
                <tr>
                    <th scope="col">Código</th>
                    <th scope="col">Origen</th>
                    <th scope="col">Estado</th>
                    <th scope="col">Fuente de Datos</th>
                    <th scope="col">Nombre del Lead</th>
                    <th scope="col">ID Registro</th>
                    <th scope="col">Solicitud</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="log_register in log_registers">
                    <td>
                        <div v-if="log_register.status_code === 0">
                            <span class="badge badge-default">Started</span>
                        </div>
                        <div v-else-if="log_register.status_code === 1">
                            <span class="badge badge-secondary">Queue</span>
                        </div>
                        <div v-else-if="log_register.status_code === 2">
                            <span class="badge badge-info">Processing</span>
                        </div>
                        <div v-else-if="log_register.status_code === 3">
                            <span class="badge badge-success">Success</span>
                        </div>
                        <div v-else-if="log_register.status_code === 4">
                            <span class="badge badge-danger">Fail</span>
                        </div>
                        <div v-else="log_register.status_code === 5">
                            <span class="badge badge-warning">Incomplete</span>
                        </div>
                    </td>
                    <td>
                        <div v-if="log_register.source === 'type_form'">
                            <span><i class="fas fa-edit"></i> Type form</span>
                        </div>
                        <div v-else="log_register.source === 'aiwifi'">
                            <span><i class="fas fa-rss"></i> AiWifi</span>
                        </div>
                    </td>
                    <td>{{ log_register.status_text }}</td>
                    <td>{{ log_register.dataName }}</td>
                    <td>{{ log_register.name }}</td>
                    <td>{{ log_register.data_source_register_id }}</td>
                    <td><button class="btn btn-info btn-sm" v-on:click="show(log_register.request, 'show')"> Ver </button>
                    </td>
                </tr>
            </tbody>
        </table>
        <!-- The Modal -->
        <div class="modal fade" id="FormModal">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h5 class="modal-title">Request</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <i class="anticon anticon-close"></i>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <div class="modal-body">
                        <code id="json_request">

                                </code>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
export default {
    props: {
        end_point: {
            type: String,
            require: true
        },
        company_id: {
            type: Number,
            require: true
        },
    },
    data() {
        return {
            log_registers: [],
            leads: [],
            request_detail: {},
            columns: [
                {
                    label: 'Status Code',
                    name: 'status_code',
                    orderable: true,
                    component: 'log-registers-table-status',
                },
                {
                    label: 'Source',
                    name: 'source',
                    orderable: false,
                    component: 'log-registers-table-source',
                },
                {
                    label: 'Status Text',
                    name: 'status_text',
                    orderable: false,
                },
                {
                    label: 'Fuente de Datos',
                    name: 'data_source.name',
                    orderable: false,
                },
                {
                    label: 'Nombre del Lead',
                    name: 'lead.name',
                    orderable: false,
                },
                {
                    label: 'Data Source Register Id',
                    name: 'data_source_register_id',
                    orderable: false,
                },
                {
                    label: 'Request',
                    name: 'request',
                    orderable: false,
                    component: 'logs-table-buttons',
                    event: "click",
                    handler: this.open_action,
                },
            ],
            url_end_point: this.end_point + '/dashboard/log_registers/',
        }
    },
    methods: {
        myTable() {
            $(function () {
                $('#log-registers-table').DataTable({
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.5/i18n/es-MX.json',
                    },
                });
            })
        },
        getLogRegisters() {
            $.noConflict();
            var urlLogsRegisters = "log_registers/show";
            axios.get(urlLogsRegisters).then(response => {
                this.log_registers = response.data;
                this.myTable()
            }).catch(error => {
                console.log(error);
            });
        },
        open_action(data, action) {
            eval(`this.${action}(data)`);
        },
        show(data) {
            let request = JSON.parse(data)
            document.querySelector("#json_request").innerHTML = JSON.stringify(request, undefined, 4)
            //this.request_detail = request;
            this.modal.show();
        }
    },
    mounted() {
        let elModal = $('#FormModal');
        this.modal = new bootstrap.Modal(document.querySelector('#FormModal'), {});
        this.getLogRegisters();
    }
}
</script>

<style scoped></style>
