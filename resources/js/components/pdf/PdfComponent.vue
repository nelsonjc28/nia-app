<template>
  <section class="container">
    <h3 class="text-primary" v-if="typeof store.currentLesson.lesson.lessonContent.title === 'object'">
      {{ store.currentLesson.lesson.lessonContent.title.es }}
    </h3>

    <h3 class="text-primary" v-else>
      {{ store.currentLesson.lesson.lessonContent.title }}
    </h3>
    <br />
    <h6>Estado de actividad</h6>
    <p v-if="store.currentLesson.enlist.status_lesson_id == 2">
      <i class="fas fa-times-circle text-danger"></i> Sin Realizar
    </p>
    <p v-if="store.currentLesson.enlist.status_lesson_id == 3">
      <i class="fas fa-info-circle text-warning"></i> En Revisión
    </p>
    <p v-if="store.currentLesson.enlist.status_lesson_id == 1">
      <i class="fas fa-check-circle text-success"></i> Aprobada
    </p>
    <p>Instrucciones:</p>
    <div>
      <p>{{ store.currentLesson.lesson.lessonContent.instructions }}</p>

      <div class="container-iframe" v-if="store.currentLesson.lesson.lessonResource?.type == 'url'">
        <iframe 
          :src="store.currentLesson.lesson.urlFile + '#zoom=100'" 
          class="col-md-12 responsive-iframe"
          style="height: 500px"
        ></iframe>
      </div>

      <div class="container-iframe" v-else>
        <iframe 
          :src="store.currentLesson.lesson.urlFile + '#zoom=100'" 
          class="col-md-12 responsive-iframe"
          style="height: 500px"
        ></iframe>
      </div>

    </div>
  </section>
</template>

<script setup>
import { useLessonStore } from '../../store/store';

const store = useLessonStore();
</script>

<style lang="scss" >
.vue-pdf-embed canvas {
  display: block !important;
  padding: 10px !important;
  margin: 10px 0px !important;
}

.textLayer {
  position: absolute;
  text-align: initial;
  left: 0;
  top: 0;
  right: 0;
  bottom: 0;
  overflow: hidden;
  opacity: 1 !important;
  line-height: 1;
  -webkit-text-size-adjust: none;
  -moz-text-size-adjust: none;
  text-size-adjust: none;
  forced-color-adjust: none;
  outline: 4px solid #212321 !important;
  outline-offset: -4px !important;
}

.pdf-container {
  max-width: 871px;
  margin: auto;
}

.pdf-pages {
  display: flex;
  justify-content: center !important;
  flex-wrap: wrap;
}

.pdf-page {
  flex: 1 0 calc(33.33% - 20px);
  margin: 10px;
}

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

.container-iframe {
  position: relative;
  width: 100%;
  overflow: hidden;
  padding-top: 56.25%;
}

.iframe-center {
  margin: 0 auto;
}

.responsive-iframe {
  position: absolute;
  top: 0;
  left: 0;
  bottom: 0;
  right: 0;
  width: 100%;
  height: 100%;
  max-height: 500px;
}
</style>

