<template>
  <section class="container">
    <h3
      class="text-primary"
      v-if="typeof currentLesson.lesson.lessonContent.title === 'object'"
    >
      {{ currentLesson.lesson.lessonContent.title.es }}
    </h3>

    <h3 class="text-primary" v-else>
      {{ currentLesson.lesson.lessonContent.title }}
    </h3>
    <br />
    <h6>Estado de actividad</h6>

    <p class="mb-3">
      <i
        v-if="getStatus(currentLesson.enlist.status_lesson_id)"
        class="fas fa-times-circle"
        :class="result.color"
      ></i>
      {{ result.title }}
    </p>

    <!-- <p v-if="currentLesson.enlist.status_lesson_id == 2">
      <i class="fas fa-times-circle text-danger"></i> Sin Realizar
    </p>
    <p v-if="currentLesson.enlist.status_lesson_id == 3">
      <i class="fas fa-info-circle text-warning"></i> En Revisión
    </p>
    <p v-if="currentLesson.enlist.status_lesson_id == 1">
      <i class="fas fa-check-circle text-success"></i> Aprobada
    </p> -->

    <p>Instrucciones:</p>
    <div>
      <p>{{ currentLesson.lesson.lessonContent.instructions }}</p>
    </div>
    <div class="bg-grey py-3">
      <div class="mx-15">
        <h5>Descripción de la actividad</h5>
        <div class="mr-2">
          <div class="ms-2">
            {{ currentLesson.lesson.lessonResource.description }}
          </div>

          <h6 class="mt-3">Observaciones</h6>
          <p>
            {{ observations }}
          </p>
        </div>
      </div>
    </div>
    <template v-if="currentLesson.lesson.lessonResource.activity_type_id == 1">
      <testComponent></testComponent :key="currentLesson.lesson.lessonResource.id">
    </template>
    <template v-if="currentLesson.lesson.lessonResource.activity_type_id == 2">
      <select-multiple-component></select-multiple-component :key="currentLesson.lesson.lessonResource.id">
    </template>
    <template v-if="currentLesson.lesson.lessonResource.activity_type_id == 3">
      <upload-file-component></upload-file-component :key="currentLesson.lesson.lessonResource.id">
    </template>
  </section>
</template>

<script>
import { mapMutations, mapState } from "vuex";
import testComponent from "./test/TestComponent.vue";
import selectMultipleComponent from "./selectMultiple/SelectMultipleComponent.vue";
import uploadFileComponent from "./uploadFile/UploadFileComponent.vue";
export default {
  components: {
    testComponent,
    selectMultipleComponent,
    uploadFileComponent,
  },
  data() {
    return {
      observations: null,
      result: {},
    };
  },
  mounted() {
    this.loadObservation();
  },
  methods: {
    ...mapMutations(["setCurrentLessons"]),

    getStatus(value) {
      if (value == 2) {
        return this.result = { color: "text-danger", title: "Sin realizar" };
      }else if (value == 3){
        return this.result = { color: "text-warning", title: "En revisión" };
      }else if (value == 4){
        return this.result = { color: "text-danger", title: "Rechazada" };
      }else {
        return this.result = { color: "text-success", title: "Aprobada" };
      }
    },

    loadObservation() {
      let status_lesson_id =
        this.$store.state.currentLesson.enlist.status_lesson_id;
      let enlist_id = this.$store.state.currentLesson.enlist.id;

      if (status_lesson_id != 2) {
        axios
          .get(
            `${window.location.origin}/api/resource/lesson/get/observation/${enlist_id}`
          )
          .then((response) => {
            this.observations = response.data.mensaje;
          });
      }
    } /*
        nextLesson(lesson_type_id) {

            if (lesson_type_id) {
                this.$store.dispatch('approvedLesson');
            }
        } */,
  },
  computed: {
    ...mapState(["position", "currentLesson"]),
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
