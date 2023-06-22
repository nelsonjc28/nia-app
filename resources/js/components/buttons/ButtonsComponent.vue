<template>
  <div class="row container mx-0">
    <div class="col-6 px-0">
      <button type="button" class="btn btn-sm btn-light" v-if="position > 1"
        @click="previousLesson(currentLesson.lesson.lessonContent.position)">
        Anterior
      </button>
    </div>
    <div class="col-6 px-0 text-end" v-if="currentLesson.lesson.lessonContent.position != last_position">
      <button type="button" class="btn btn-success"
        @click="nextLesson(currentLesson.lesson.lesson_type_id, currentLesson.lesson.lessonContent.position)"
        :disabled="isDisabledButtonNext">
        <span v-if="currentLesson.lesson.lessonContent.position + 1 == last_position">Finalizar curso</span>
        <span v-else>Siguiente</span>
      </button>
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
    previousLesson(currentPosition) {
      currentPosition = currentPosition - 1;
      this.$store.dispatch("getPreviousLesson", currentPosition);
    },
    nextLesson(lesson_type_id, nextPosition) {
      nextPosition = nextPosition + 1;
      if (
        lesson_type_id == 1 ||
        lesson_type_id == 2 ||
        lesson_type_id == 3 ||
        lesson_type_id == 4 ||
        lesson_type_id == 6
      ) {
        this.$store.dispatch("approvedLesson", this.$notify);
        let currentPosition = this.position + 1;
        let last_position = this.last_position;
        //dispara el cambio a la ultima leccion
        if (currentPosition == last_position) {
          this.$store.dispatch("getCurrentLessons", nextPosition);
        }
      } else {
        this.$store.dispatch("getCurrentLessons", nextPosition);
      }
    },
  },
  computed: {
    ...mapState([
      "position",
      "last_position",
      "currentLesson",
      "isDisabledButtonNext",
    ]),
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
