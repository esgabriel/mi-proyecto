<template>
    <div class="card">
        <div class="card-body">
            <h3>Campaña de email {{ campaign.name }} - Emails <br>
                <small class=" small text-muted"> Aquí podrás ver la lista de emails generados por tus campañas y conocer su
                    estatus</small>
            </h3>
            <hr>
            <table class="table" id="emails-table">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nombre del Lead</th>
                        <th scope="col">Email del Lead</th>
                        <th scope="col">Estatus</th>
                        <th scope="col">Último Evento</th>
                        <th scope="col">Creado</th>
                        <th scope="col">Enviado</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="email in emails">
                        <td>{{ email.uuid }}</td>
                        <td>{{ email.lead.name }}</td>
                        <td>{{ email.lead.email }}</td>
                        <td>{{ email.StrStatus }}</td>
                        <td>{{ email.StrLastEvent }}</td>
                        <td>{{ email.created_at }}</td>
                        <td>{{ email.date_time_send }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</template>

<script>
export default {
    name: "EmailCampaignTriggerTable",
    props: {
        end_point: {
            type: String,
            require: true
        },
        company_id: {
            type: Number,
            require: true
        },
        campaign: {
            type: Object,
            require: true
        }

    },
    data() {
        return {
            emails: [],
            columns: [
                {
                    label: 'id',
                    name: 'uuid',
                    orderable: true,
                },
                {
                    label: 'Lead',
                    name: 'lead.name',
                    orderable: true,
                },
                {
                    label: 'Lead',
                    name: 'lead.email',
                    orderable: true,
                },
                {
                    label: 'Estatus',
                    name: 'StrStatus',
                    orderable: true,
                },
                {
                    label: 'Último Evento',
                    name: 'StrLastEvent',
                    orderable: true,
                },
                {
                    label: 'Creado',
                    name: 'created_at',
                    orderable: true,
                },
                {
                    label: 'Enviado',
                    name: 'date_time_send',
                    orderable: true,
                },

                /*{
                    label: 'Acciones',
                    name: 'id',
                    orderable: false,
                    component: 'email-campaign-table-buttons',
                    event: "click",
                    handler: this.open_action,
                    width: 18
                },*/
            ],
            url_end_point: this.end_point + '/companies/' + this.company_id + '/email-campaigns/' + this.campaign.id + '/emails'
        }
    },
    methods: {
        myTable() {
            $(function () {
                $('#emails-table').DataTable({
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.5/i18n/es-MX.json',
                    },
                });
            })
        },
        getEmails() {
            $.noConflict();
            var urlEmails = this.campaign.id + '/show';
            axios.get(urlEmails).then(response => {
                this.emails = response.data;
                this.myTable()
            })
        },
    },
    mounted() {
        this.getEmails();
    }
}

</script>
