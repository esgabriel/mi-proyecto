<template>
    <div>
        <button class="btn btn-warning btn-sm" v-on:click="click( data.id, 'edit' )" v-show="(data.status === 0 )" > Procesar </button>
        <button class="btn btn-success btn-sm" v-on:click="click( data.id, 'show' )" v-show="(data.status === 2 )" > Detalle </button>
        <button class="btn btn-success btn-sm" v-on:click="click( data.id, 'show' )" v-show="(data.status === 1 )" > Detalle </button>
        <button class="btn btn-danger btn-sm"  v-on:click="click( data.id, 'destroy' )" > Eliminar </button>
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
