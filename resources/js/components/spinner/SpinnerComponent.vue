<template>
    <section class="container">
        <div class="row">
            <div class="col-md-12"></div>
            <div class="col-md-12"></div>
            <div class="col-10 col-md-10 d-flex justify-content-center">
                <pulse-loader></pulse-loader>
            </div>
            <div class="col-md-12"></div>
            <div class="col-md-12"></div>
        </div>
    </section>


</template>
<script>
import { mapMutations, mapState } from "vuex";
import PulseLoader from 'vue-spinner/src/PulseLoader.vue'
export default {
    components: {
        PulseLoader
    },
    data() {
        return {};
    },
    methods: {
        ...mapMutations(["setCurrentLessons"]),
        previousLesson() {
            console.log('PrevLessons')
        },
        nextLesson(lesson_type_id) {

            if (lesson_type_id == 1 || lesson_type_id == 2 || lesson_type_id == 4 || lesson_type_id == 6) {
                this.$store.dispatch('approvedLesson', this.$toastr);
            } else {
                this.$store.dispatch('getCurrentLessons');
            }
        }
    },
    computed: {
        ...mapState(["position", "currentLesson", "isLoading"]),
    },
};
</script>