<template >
    <div v-if = "data.status_code === 0" >
        <span class="badge badge-default">Started</span>
    </div >
    <div v-else-if = "data.status_code === 1" >
        <span class="badge badge-secondary">Queue</span>
    </div >
    <div v-else-if= "data.status_code === 2" >
        <span class="badge badge-info">Processing</span>
    </div >
    <div v-else-if= "data.status_code === 3 " >
        <span class="badge badge-success">Success</span>
    </div >
    <div v-else-if= "data.status_code === 4" >
        <span class="badge badge-danger">Fail</span>
    </div >
    <div v-else= "data.status_code === 5" >
        <span class="badge badge-warning">Incomplete</span>
    </div >
</template>
<script>
export  default {
    props:{
        data: {},
    },
    data() {
        return {}
    },
    methods:{

        }

    }
</script>
