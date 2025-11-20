<template >
    <div v-if = "data.source === 'type_form'" >
        <span><i class="fas fa-edit"></i> Type form</span>
    </div >
    <div v-else = "data.source === 'aiwifi'" >
        <span><i class="fas fa-rss"></i> AiWifi</span>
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
