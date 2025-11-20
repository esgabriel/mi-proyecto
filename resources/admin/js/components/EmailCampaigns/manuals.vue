<template>
    <div>
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4 class="card-title">Formulario</h4>
                <div>
                     <button class="btn btn-sm btn-success" 
                        :disabled="isCreationDisabled" 
                        @click="open_modal()"
                        :title="isCreationDisabled ? 'Ya existe un registro. Elimínelo para crear uno nuevo.' : 'Crear un nuevo formulario'">
                        
                        Formulario
                    </button>
                </div>
            </div>
          
             <div class="card-body">
                <table class="table table-condensed table-bordered">
                    <tr>
                        <th>ID</th>
                        <th>correo</th>
                        <th>Enviado</th>
                        <th>Entregado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                    <tr v-for="record in records">
                        <td>{{ record.id }}</td>
                        <td>{{ record.nombre }}</td>
                        <td>{{ record.sent }}</td>
                        <td>{{ record.delivered }}</td>
                        <td class="text-right">
                            <div>
                                <button class="btn btn-warning btn-xs" @click="openEditModal(record)">
                                    Editar
                                </button>
                                <button class="btn btn-danger btn-xs" @click="deleteRecord(record)">
                                    Eliminar 
                                </button>

                            </div>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

          <!-- The AddRule Modal -->
        <div class="modal fade" id="formAddRule">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header">
                         <h5 class="modal-title">
                            {{ updating ? 'Editar Datos' : 'Nuevo Campaña' }}
                        </h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <i class="anticon anticon-close"></i>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <div class="modal-body">
                        <div class="form-content">
                            <div class="form-group">
                                <label>Fecha:</label>
                                <input type="date" class="form-control date-input" value="" v-model="form.date">
                            </div>
                            <div class="form-group">
                                <label>Nombre:</label>
                                <input type="email" class="form-control" value="" v-model="form.nombre" placeholder="Ingrese Nombre">
                            </div>
                        </div>

                        <div class="form-content">
                            <div class="form-group">
                                <label>Enviado:</label>
                                <input type="number" class="form-control" v-model="form.sent" placeholder="0">
                            </div>
                            <div class="form-group">
                            
                                <label>Entregado:</label>
                                <input type="number" class="form-control" v-model="form.delivered" placeholder="0">
                            </div>
                        </div>

                        <div class="form-content">
                            <div class="form-group">
                                <label>Rechazado:</label>
                                <input type="number" class="form-control" v-model="form.bounced" placeholder="0">
                            </div>
                            <div class="form-group">
                                <label>Aperturas únicas:</label>
                                <input type="number" class="form-control" v-model="form.unique_opens" placeholder="0">
                            </div>
                        </div>

                        <div class="form-content">
                            <div class="form-group">
                                <label>Clics únicos:</label>
                                <input type="number" class="form-control" v-model="form.unique_clicks" placeholder="0">
                            </div>
                            <div class="form-group">
                                <label>Replied:</label>
                                <input type="number" class="form-control" v-model="form.replied" placeholder="0">
                            </div>
                        </div>

                        <div class="form-content">
                            <div class="form-group">
                                <label>Desuscrito:</label>
                                <input type="number" class="form-control" v-model="form.unsubscribed" placeholder="0">
                            </div>
                            <div class="form-group">
                                <label>Clics Totales:</label>
                                <input type="number" class="form-control" v-model="form.total_clicks" placeholder="0">
                            </div>
                        </div>

                        <div class="form-content">
                            <div class="form-group">
                                <label>Total de veces abierto:</label>
                                <input type="number" class="form-control" v-model="form.total_opens" placeholder="0">
                            </div>
                            <div class="form-group">
                                <label>Total no abierto:</label>
                                <input type="number" class="form-control" v-model="form.not_opened" placeholder="0">
                            </div>
                        </div>
                      
                        <div class="form-content">
                            <div class="form-group">
                                <label>Spam:</label>
                                <input type="number" class="form-control" v-model="form.spam" placeholder="0">
                            </div>
                            <div class="form-group"> 
                                <label>PC:</label>
                                <input type="number" class="form-control" v-model="form.pc" placeholder="0">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Mobile</label>
                            <input type="number" class="form-control" v-model="form.mobile" placeholder="0">
                        </div>

                            <div class="modal-footer">             
                                <button type="button" class="btn btn-warning" v-if="updating" @click="update">Actualizar</button>
                                <button type="button" class="btn btn-primary" v-else @click="store">Guardar</button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>  
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    props:{
        id_email_campaign:{
            required: true
        },
        company_id:{
            required: true
        },
        email_campaign:{
            require:true
        },
        url_end_point:{
            type: String,
            require: true
        },
        type:{
            type: String,
            require: true
        }
    },
    computed: {
        canCreateNewRecord() {
            return !this.records || this.records.length === 0;
        },

        isCreationDisabled() {
            return this.records && this.records.length > 0;
        }
    },
    data() {
        return {
            records: [],
            form: {
                date: 0,
                email_campaign_id: null,
                nombre: '',
                sent: 0,
                delivered: 0,
                bounced: 0,
                unique_opens: 0,
                unique_clicks: 0,
                replied: 0,
                unsubscribed: 0,
                total_clicks: 0,
                total_opens: 0,
                not_opened: 0,
                spam: 0,
                pc: 0,
                mobile: 0
            },
            modal: null,
            updating: false,   //  modo edición
            editingId: null, // guarda el ID del registro que se edita
        };
    },
    methods:{
        resetForm() {
            this.updating = false;
            this.editingId = null;
            this.form = {
                date: '', nombre: '', sent: 0, delivered: 0, bounced: 0, unique_opens: 0,
                unique_clicks: 0, replied: 0, unsubscribed: 0, total_clicks: 0,
                total_opens: 0, not_opened: 0, spam: 0, pc: 0, mobile: 0
            };
        },
        async fetchRecords() {
            try {
                // const url = `${this.url_end_point}/email-campaigns/manual-detalle/`;
                const url = `${this.url_end_point}/email-campaigns/manual-detalle/?email_campaign_id=${this.id_email_campaign}`;

                
                const response = await axios.get(url);
                this.records = response.data;
            } catch (error) {
                console.error("Error al cargar los registros:", error);
                alert("No se pudieron cargar los registros.");
            }
        },
        
        open_modal(){
            this.modal.show();
            this.resetForm();
            this.form.email_campaign_id = this.id_email_campaign;
        },
        async store() {
            try {
            // console.log(this.company_id);
            // console.log('POST a:', this.url_end_point + '/email-campaigns/manual-detalle/');

            const response = await axios.post(this.url_end_point + '/email-campaigns/manual-detalle/', {
                date: this.form.date,
                company_id: this.company_id,
                email_campaign_id: this.form.email_campaign_id,
                nombre: this.form.nombre,
                sent: this.form.sent,
                delivered: this.form.delivered,
                bounced: this.form.bounced,
                unique_opens: this.form.unique_opens,
                unique_clicks: this.form.unique_clicks,
                replied: this.form.replied,
                unsubscribed: this.form.unsubscribed,
                total_clicks: this.form.total_clicks,
                total_opens: this.form.total_opens,
                not_opened: this.form.not_opened,
                spam: this.form.spam,
                pc: this.form.pc,
                mobile: this.form.mobile,
            });

                // console.log('Respuesta:', response.data);
                this.modal.hide();         // Cierra el modal
                await this.fetchRecords(); // Refresca la lista de la tabla
            } catch (error) {
                if (error.response && error.response.status === 409) {
                    alert(error.response.data.message);
                    this.modal.hide(); 
                    await this.fetchRecords(); // Refresca la lista
                } else {
                    // Para cualquier otro error
                    console.error('Error al guardar:', error.response?.data || error.message);
                    alert('Ocurrió un error al guardar.');
                }
            }
        },
        openEditModal(record) {
            this.updating = true;          // Activa el modo edición
            this.editingId = record.id;    // Guarda el ID
            this.form = { ...record };     // Rellena el formulario con los datos del registro
            this.modal.show();             // Abre el modal
        },

        async update() {
            if (!this.editingId) return;
            try {
                const url = `${this.url_end_point}/email-campaigns/manual-detalle/${this.editingId}`;
                console.log(url);
                
                await axios.put(url, this.form);

                alert('Actualizado correctamente');
                this.modal.hide();
                await this.fetchRecords();
            } catch (error) {
                console.error('Error al actualizar:', error.response?.data || error.message);
                alert('Ocurrió un error al actualizar.');
            }
        },
        async deleteRecord(record) {
            if (!confirm(`¿Estás seguro de que quieres eliminar el registro "${record.nombre}"?`)) {
                return; 
            }

            try {
                const url = `${this.url_end_point}/email-campaigns/manual-detalle/${record.id}`;
                console.log(url);
                
                await axios.delete(url);

                alert('Registro eliminado correctamente.');
                await this.fetchRecords();

            } catch (error) {
                console.error('Error al eliminar:', error.response?.data || error.message);
                alert('Ocurrió un error al eliminar el registro.');
            }
        }
    
    },

    mounted() {
        const vm = this;
        //Update on close add and edit
        let elModal = $('#formAddRule');
        elModal.on('hidden.bs.modal', function (event) {
            console.log("Close");
            vm.resetForm();
        })
        this.modal = new bootstrap.Modal( document.querySelector('#formAddRule'), {});
        this.fetchRecords(); 
    }
}
</script>

<style scoped>

.form-group {
    display: flex;
    align-items: center;
}

.form-group label {
    margin-right: 10px;
    font-weight: 800!important;
}

.form-group input {
    border: 1px solid #beb8b8;
}

.form-group .l_campo {
    margin-left: 10px;
}

.form-content {
    display: flex;
    justify-content: space-between;
}

.form-content .form-group {
    flex-direction: column;
    align-items: baseline;
}

.date-input {
    width: 203px;
}
</style>