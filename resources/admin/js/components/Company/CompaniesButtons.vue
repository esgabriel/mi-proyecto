<template>
    <div>
        <button class="btn btn-sm btn-info" v-on:click="click( data.id, 'go_to_edit' )" > Editar </button>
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
