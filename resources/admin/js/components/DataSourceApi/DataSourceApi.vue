<template>
    <div class="card">
        <div class="card-body">
            <div>
                <span>Se debe enviar una petición de la siguiente manera:</span>
                <br>
                <span>Url:</span>
                <br>
                <span>Type: POST</span>
                <br>
                <span>Content-Type: application/json</span>
                <br>
                <span>Data:</span>
                <span>&nbsp;{</span>
                <br>
                <span>&nbsp;&nbsp;"values": {</span>
                <div v-for="custom_field in data_source.custom_fields" class="labels">
                    <span>"{{custom_field.id}}":"{{custom_field.label}},"</span>
                </div>
                <span>&nbsp;&nbsp;},</span>
                <br>
                <span>&nbsp;&nbsp;"eventId": {{this.data_source.id}},</span>
                <br>
                <br>
                <span>&nbsp;}</span>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "DataSourceApi",
    props: {
        data_source:{
            require: true
        }
    },
}
</script>

<style>
    .labels {
        margin-left: 15px;
    }
</style>
