<template>
  <section class="container">
    <div v-if="typeof currentLesson.lesson.lessonContent.title === 'object'">
      <h3 class="text-primary">
        {{ currentLesson.lesson.lessonContent.title.es }}</h3>
      <br />
      <p class="font-weigth-bold font-italic">Instrucciones:</p>
      <div>
        <p>{{ currentLesson.lesson.lessonContent.instructions }}</p>
        <div>
          <div class="mr-2" v-if="currentLesson.lesson.lessonContent.title.es == 'El curso ha finalizado'">
            <div role="alert" class="alert alert-success">
              <h4 class="alert-heading">El curso ha finalizado!</h4>
              <p>Gracias por haber culminado nuentro curso.
              </p>
            </div>
            <div v-if="currentLesson.enlist.status_lesson_id == 2">
              <final-survey-component></final-survey-component>
            </div>
            <div v-else>
              <div v-if="include_certificate == 1">
                <certificate-component></certificate-component>
              </div>
            </div>
          </div>
          <div class="mr-2" v-else>
            <div class="mr-2" v-html="sanitizedHtml">

              <h6>Estado de actividad</h6>
              <p v-if="currentLesson.enlist.status_lesson_id == 2">
                <i class="fas fa-times-circle"></i> Sin Realizar
              </p>
              <p v-if="currentLesson.enlist.status_lesson_id == 3">
                <i class="fas fa-info-circle"></i> En Revisión
              </p>
              <p v-if="currentLesson.enlist.status_lesson_id == 1">
                <i class="fas fa-check-circle"></i> Aprobada
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div v-else>
      <h3 class="text-primary">
        {{ currentLesson.lesson.lessonContent.title }}</h3>
      <br />
      <p class="font-weigth-bold font-italic">Instrucciones:</p>
      <div>
        <p>{{ currentLesson.lesson.lessonContent.instructions }}</p>

        <h6>Estado de actividad</h6>
        <p v-if="currentLesson.enlist.status_lesson_id == 2">
          <i class="fas fa-times-circle"></i> Sin Realizar
        </p>
        <p v-if="currentLesson.enlist.status_lesson_id == 3">
          <i class="fas fa-info-circle"></i> En Revisión
        </p>
        <p v-if="currentLesson.enlist.status_lesson_id == 1">
          <i class="fas fa-check-circle"></i> Aprobada
        </p>

        <div class="mr-2" v-if="currentLesson.lesson.lessonContent.title == 'El curso ha finalizado'">
          <div role="alert" class="alert alert-success">
            <h4 class="alert-heading">¡Haz terminado tu curso!</h4>
            <p>Espera las correcciones de tu Supervisor para obtener tu certificado de terminación.
            </p>
          </div>

          <div class="col-9" v-if="progress != 100">
            <div class="col align-self-center">
              <p> Haz llegado a la ultima clase, pero aun tienes clases pendientes por evaluación. Atento a las
                notificaciones de tu instructor</p>
              <img class="img-fluid" src="https://media.giphy.com/media/26ufmAlKt4ne2JDnq/giphy.gif">
            </div>
          </div>

          <div v-if="currentLesson.enlist.status_lesson_id == 2">
            <final-survey-component></final-survey-component>

          </div>
          <div v-else>
            <div v-if="include_certificate == 1"></div>
            <certificate-component></certificate-component>
          </div>
        </div>
        <div class="mr-2" v-else>
          <div class="mr-2" v-html="sanitizedHtml">
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
import { mapMutations, mapState } from "vuex";
import finalSurveyComponent from "../finalSurvey/FinalSurveyComponent.vue";
import CertificateComponent from "../certificate/CertificateComponent.vue";
export default {
  components: {
    finalSurveyComponent,
    CertificateComponent,
  },
  data() {
    return {
      include_certificate: 0,
    };
  },
  mounted() {
    this.loadCourse();
  },
  methods: {
    ...mapMutations(["setCurrentLessons"]),

    loadCourse() {
      let status_lesson_id = this.$store.state.currentLesson.enlist.status_lesson_id;
      let enlist_id = this.$store.state.currentLesson.enlist.enlist_id;

      if (status_lesson_id == 1 && this.$store.state.position == this.$store.state.last_position) {

        axios.get(`${window.location.origin}/api/lesson/get/course/${enlist_id}`)
          .then((response) => {
            this.include_certificate = response.data.includes_certificate;
            console.log(this.include_certificate);
          })

      }
    }
  },
  computed: {
    ...mapState(["enlist_id", "currentLesson", "position", "last_position", "progress"]),
    sanitizedHtml() {
      // Eliminar las comillas extras si las hay
      try {
        return JSON.parse(this.$store.state.currentLesson.lesson.lessonResource.content);
      } catch (e) {
        return this.$store.state.currentLesson.lesson.lessonResource.content; // Si ocurre un error, no es un JSON válido
      }
    }
  }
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
