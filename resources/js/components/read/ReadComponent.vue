<template>
  <section class="container">
    <div v-if="typeof store.currentLesson.lesson.lessonContent.title === 'object'">
      <h3 class="text-primary">
        {{ store.currentLesson.lesson.lessonContent.title.es }}
      </h3>
      <br />
      <p class="font-weigth-bold font-italic">Instrucciones:</p>
      <div>
        <p>{{ store.currentLesson.lesson.lessonContent.instructions }}</p>
        <div>
          <div class="mr-2" v-if="store.currentLesson.lesson.lessonContent.title.es == 'El curso ha finalizado'">
            <div role="alert" class="alert alert-success">
              <h4 class="alert-heading">El curso ha finalizado!</h4>
              <p>Gracias por haber culminado nuestro curso.</p>
            </div>
            <div v-if="store.currentLesson.enlist.status_lesson_id == 2">
              <FinalSurveyComponent />
            </div>
            <div v-else-if="store.progress === 100 && include_certificate == 1">
              <CertificateComponent />
            </div>
            <div v-else-if="include_certificate == 1" class="col-9">
              <div class="col align-self-center">
                <p>Has llegado a la última clase, pero aún tienes clases pendientes por evaluación. Atento a las notificaciones de tu instructor</p>
                <img class="img-fluid" src="https://media.giphy.com/media/26ufmAlKt4ne2JDnq/giphy.gif">
              </div>
            </div>
          </div>
          <div class="mr-2" v-else>
            <div class="mr-2" v-html="sanitizedHtml"></div>
            <div class="mt-3">
              <h6>Estado de actividad</h6>
              <p v-if="store.currentLesson.enlist.status_lesson_id == 2">
                <i class="fas fa-times-circle"></i> Sin Realizar
              </p>
              <p v-if="store.currentLesson.enlist.status_lesson_id == 3">
                <i class="fas fa-info-circle"></i> En Revisión
              </p>
              <p v-if="store.currentLesson.enlist.status_lesson_id == 1">
                <i class="fas fa-check-circle"></i> Aprobada
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div v-else>
      <h3 class="text-primary">
        {{ store.currentLesson.lesson.lessonContent.title }}
      </h3>
      <br />
      <p class="font-weigth-bold font-italic">Instrucciones:</p>
      <div>
        <p>{{ store.currentLesson.lesson.lessonContent.instructions }}</p>

        <h6>Estado de actividad</h6>
        <p v-if="store.currentLesson.enlist.status_lesson_id == 2">
          <i class="fas fa-times-circle"></i> Sin Realizar
        </p>
        <p v-if="store.currentLesson.enlist.status_lesson_id == 3">
          <i class="fas fa-info-circle"></i> En Revisión
        </p>
        <p v-if="store.currentLesson.enlist.status_lesson_id == 1">
          <i class="fas fa-check-circle"></i> Aprobada
        </p>

        <div class="mr-2" v-if="store.currentLesson.lesson.lessonContent.title == 'El curso ha finalizado'">
          <div role="alert" class="alert alert-success">
            <h4 class="alert-heading">¡Haz terminado tu curso!</h4>
            <p>Espera las correcciones de tu Supervisor para obtener tu certificado de terminación.</p>
          </div>

          <div v-if="store.currentLesson.enlist.status_lesson_id == 2">
            <FinalSurveyComponent />
          </div>
          <div v-else-if="store.progress === 100">
            <CertificateComponent />
          </div>
          <div v-else class="col-9">
            <div class="col align-self-center">
              <p>Has llegado a la última clase, pero aún tienes clases pendientes por evaluación. Atento a las notificaciones de tu instructor</p>
              <img class="img-fluid" src="https://media.giphy.com/media/26ufmAlKt4ne2JDnq/giphy.gif">
            </div>
          </div>
        </div>
        <div class="mr-2" v-else>
          <div class="mr-2" v-html="sanitizedHtml"></div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useLessonStore } from '../../store/store';
import FinalSurveyComponent from '../finalSurvey/FinalSurveyComponent.vue';
import CertificateComponent from '../certificate/CertificateComponent.vue';
import axios from 'axios';

const store = useLessonStore();
const include_certificate = ref(0);

const sanitizedHtml = computed(() => {
      try {
    return JSON.parse(store.currentLesson.lesson.lessonResource?.content || '');
      } catch (e) {
    return store.currentLesson.lesson.lessonResource?.content || '';
  }
});

const loadCourse = async () => {
  const status_lesson_id = store.currentLesson.enlist.status_lesson_id;
  const enlist_id = store.currentLesson.enlist.enlist_id;

  if (status_lesson_id == 1 && store.position == store.last_position) {
    const response = await axios.get(`${window.location.origin}/api/lesson/get/course/${enlist_id}`);
    include_certificate.value = response.data.includes_certificate;
      }
};

onMounted(() => {
  loadCourse();
});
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
