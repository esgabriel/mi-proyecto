<template >
    <div >
        <span>{{ new Date(data.created_at).toLocaleString('es-MX') }}</span>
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
