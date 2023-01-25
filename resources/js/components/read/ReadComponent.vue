<template>
  <section class="container">
    <div v-if="typeof currentLesson.lesson.lessonContent.title === 'object'">
      <h3 class="text-primary">
        {{ currentLesson.lesson.lessonContent.title.es }}</h3>
      <br />
      <p>Instrucciones:</p>
      <div>
        <p>{{ currentLesson.lesson.lessonContent.instructions }}</p>
        <div>
          <div class="mr-2" v-if="currentLesson.lesson.lessonContent.title.es == 'El curso ha finalizado'">
            <div role="alert" class="alert alert-success">
              <h4 class="alert-heading">El curso ha finalizado!</h4>
              <p>Gracias por haber culminado nuentro curso.
              </p>
            </div>
            <final-survey-component></final-survey-component>
          </div>
          <div class="mr-2" v-else>
            <div class="mr-2" v-html="currentLesson.lesson.lessonResource.content">
            </div>
          </div>
        </div>
      </div>
    </div>
    <div v-else>
      <h3 class="text-primary">
        {{ currentLesson.lesson.lessonContent.title }}</h3>
      <br />
      <p>Instrucciones:</p>
      <div>
        <p>{{ currentLesson.lesson.lessonContent.instructions }}</p>
        <div class="mr-2" v-if="currentLesson.lesson.lessonContent.title == 'El curso ha finalizado'">
          <div role="alert" class="alert alert-success">
            <h4 class="alert-heading">El curso ha finalizado!</h4>
            <p>Gracias por haber culminado nuentro curso.
            </p>
          </div>
          <final-survey-component></final-survey-component>
        </div>
        <div class="mr-2" v-else>
          <div class="mr-2" v-html="currentLesson.lesson.lessonResource.content">
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
import { mapMutations, mapState } from "vuex";
import finalSurveyComponent from "../finalSurvey/FinalSurveyComponent.vue";
export default {
  components: {
    finalSurveyComponent,
  },
  data() {
    return {};
  },
  mounted() {

  },
  methods: {
    ...mapMutations(["setCurrentLessons"]),
  },
  computed: {
    ...mapState(["enlist_id", "currentLesson"]),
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