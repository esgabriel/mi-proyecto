<template>
    <div>
        <button class="btn btn-danger btn-sm" @click="click(data)" > Detalle </button>
    </div>
</template>

<script>
export default {
    props:{
        data: {},
        click: {
            type: Function,
            default: () => {}
        },
    }
}
</script>
