<template>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-header-2">
                        Featured
                    </div>
                    <div class="card-body">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width: 25%;" aria-valuenow="25"
                                aria-valuemin="0" aria-valuemax="100">25%</div>
                        </div>
                    </div>
                </div>

                <!-- Accordion START -->
                <div class="col-md-12">
                    <menu-component></menu-component>
                </div>
                <!-- Accordion END -->
            </div>
            <!-- <div> -->
            <div class="col-md-9">
                <h1>{{ enlist_id }}</h1>
                <!--     <video-component :options="playerOptions"></video-component>-->

            </div>
            <!-- </div> -->
        </div>
    </div>



</template>

<script>
import { mapMutations } from 'vuex';
import { mapState } from 'vuex';
import menuComponent from '../menu/MenuComponent';
import videoComponent from '../video/VideoComponent';
export default {
    components: {
        menuComponent,
        videoComponent,

    },
    data() {
        return {

        }
    },
    mounted() {
        /* let enlist_id = document.getElementById("enlist_id").value */
        /* this.$store.state.enlist_id = enlist_id; */
        /* this.$store.commit('setMenuLessons',enlist_id) */
       /*  this.$store.dispatch('definedEnlistId', enlist_id) */
    },
    methods: {
        /* ...mapMutations(['definedEnlistId']) */
    },
    computed: {
        ...mapState(['enlist_id'])
    }
}
</script>
<style scoped>
.card-header-2:first-child {
    border-radius: calc(0.25rem - 1px) calc(0.25rem - 1px) 0 0;
}

.card-header-2 {
    padding: 0.5rem 1rem;
    margin-bottom: 0;
    background-color: rgba(0, 0, 0, .03);
    border-bottom: 1px px solid rgba(0, 0, 0, .125);
}
</style>