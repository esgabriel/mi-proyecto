<template>
    <div class="d-flex align-items-center cursor-pointer" >
        <div class="avatar avatar-image">
            <img :src="data.UrlLogo" alt="">
        </div>
        <div class="m-l-10">
            <div class="m-b-0 text-dark font-weight-semibold">{{ data.name }}</div>
        </div>
    </div>
</template>

<script>
export default {
    name: "Branches-logo-vue",
    props: {
        data: {},
        click: {
            type: Function,
            default: () => {}
        },
    }
}
</script>
