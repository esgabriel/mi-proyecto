<template >
    <div v-if= "data.status_code === 0 ">
        
        <span class="badge badge-success">Proceseed</span>
    </div >
    <div v-else-if="data.status_code === 1">
        <span class="badge badge-warning">Enqueue</span>
</div>
<div v-else-if="data.status_code === 2">
        <span class="badge badge-danger">Error</span>
</div>
<div v-else-if="data.status_code === 3">
        <span class="badge badge-secondary">Draft</span>
</div>

    <div v-else>
        <span class="badge badge-dark">{{data.status_code}}</span>
</div>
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
