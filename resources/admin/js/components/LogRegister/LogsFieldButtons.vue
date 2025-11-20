<template>
    <div>
        <button class="btn btn-info btn-sm"  v-on:click="click( data.request, 'show' )" > Ver </button>
    </div>
</template>
<script>
export  default {
    props:{
        data: {},
        click: {
            type: Function,
            default: () => {}
        },
    },
    data() {
        return {}
    },
    methods:{
    }
}
</script>
