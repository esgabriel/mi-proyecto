<template>
    <div>
        <button class="btn btn-info btn-sm" v-on:click="click( data.id, 'show' )" > Registros </button>
        <button class="btn btn-warning btn-sm" v-on:click="click( data.id, 'edit' )" > Editar </button>
        <button class="btn btn-danger btn-sm"  v-on:click="click( data.id, 'delete_confirm' )" > Eliminar </button>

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
