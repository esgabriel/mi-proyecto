<template >
    <div v-if= "data.JsonRequest['event-data'].event === 'delivered' ">
        
        <span class="badge badge-success">{{data.JsonRequest['event-data'].event}}</span>
    </div >
    <div v-else-if="data.JsonRequest['event-data'].event === 'opened'">
        <span class="badge badge-warning">{{data.JsonRequest['event-data'].event}}</span>
</div>
<div v-else-if="data.JsonRequest['event-data'].event === 'failed'">
        <span class="badge badge-danger">{{data.JsonRequest['event-data'].event}}</span>
</div>
<div v-else-if="data.JsonRequest['event-data'].event === 'unsubscribed'">
        <span class="badge badge-secondary">{{data.JsonRequest['event-data'].event}}</span>
</div>
<div v-else-if="data.JsonRequest['event-data'].event === 'complained'">
        <span class="badge badge-dark">{{data.JsonRequest['event-data'].event}}</span>
</div>
<div v-else-if="data.JsonRequest['event-data'].event === 'clicked'">
        <span class="badge badge-primary">{{data.JsonRequest['event-data'].event}}</span>
</div>
    <div v-else>
        <span class="badge badge-info">{{data.JsonRequest['event-data'].event}}</span>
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
