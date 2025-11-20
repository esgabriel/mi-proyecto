<template>
    <div>
       <div class="row">
           <div class="col">
               <h2>Datos generales</h2>
           </div>
       </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="name">Nombre</label>
                    <input type="text" class="form-control" maxlength="150" id="name" name="name" placeholder="Nombre" required v-model="data_source.name">
                </div>
                <div class="form-group">
                    <label> Tipo</label>
                    <select name="type" id="type" class="form-control" v-model="data_source.type">
                        <option value="wifi"> WIFI</option>
                        <option value="survey"> Encuesta</option>
                        <option value="api"> API</option>
                        <option value="legacy"> Histórico </option>
                    </select>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label>Marca</label>
                    <select name="brand_id" id="brand_id" class="form-control" v-model="data_source.brand_id" @change="get_branches_by_brand($event)">
                        <option v-for="brand in brands" v-bind:value="brand.id">{{brand.name}}</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Sucursal</label>
                    <select name="brand_id" id="branch_id" class="form-control" v-model="data_source.branch_id">
                        <option v-for="branch in branches" v-bind:value="branch.id">{{branch.name}}</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
export default {
    props:{
        data_source:{
            require: true
        },
        brands:{
            type: Array,
            require: true
        },
        company_id:{
            type: Number,
            require: true
        },
        end_point:{
            type: String,
            require: true
        },
    },
    data(){
        return{
            branches: [],
        }
    },
    methods:{
        async get_branches_by_brand(){
            console.log( "Getting branches of brand selected");
            let brand_id = this.data_source.brand_id;
            try {
                const res = await axios.get(this.end_point + '/companies/' + this.company_id + '/brands/' + brand_id + '/branches' );
                this.branches = res.data;
            }catch (error) {
                this.found_errors = error.response.data.errors;
            }
        },
    },
    mounted() {
        this.get_branches_by_brand()
    }
}
</script>
