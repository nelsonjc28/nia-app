<template>
    <div class="row d-flex justify-content-center">

        <div class="col-md-2" v-if="position > 1">
            <button type="button" class="btn btn-primary"
                @click="previousLesson(currentLesson.lesson.lesson_type_id)">Anterior</button>
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-primary" @click="nextLesson(currentLesson.lesson.lesson_type_id)"
                :disabled="isDisabledButtonNext">Siguiente</button>
        </div>

    </div>
</template>

<script>
import { mapMutations, mapState } from "vuex";
export default {
    data() {
        return {};
    },
    methods: {
        ...mapMutations(["setCurrentLessons"]),
        previousLesson() {
            console.log('PrevLessons')
        },
        nextLesson(lesson_type_id) {

            if (lesson_type_id == 1 || lesson_type_id == 2 || lesson_type_id == 3 || lesson_type_id == 4 || lesson_type_id == 6) {
                this.$store.dispatch('approvedLesson',this.$toastr);
            } else {
                this.$store.dispatch('getCurrentLessons');
            }
        }
    },
    computed: {
        ...mapState(["position", "currentLesson", "isDisabledButtonNext"]),
    },
};
</script>

<style lang="scss" scoped>
.bg-grey {
    background-color: rgb(240, 240, 240);
}

.mx-15 {
    margin-left: 10%;
    margin-right: 10%;
}

.list-item {
    list-style-type: lower-alpha;
}
</style>