<template>
  <section class="container">
    <h3
      class="text-primary"
      v-if="typeof store.currentLesson.lesson.lessonContent.title === 'object'"
    >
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

      <div class="">
        <div class="col-12 d-flex justify-content-center">
          <img
            class="img-fluid"
            :src="store.currentLesson.lesson.urlFile"
            v-if="store.currentLesson.lesson.lessonResource?.type == 'image'"
          />
          <img class="img-fluid" :src="store.currentLesson.lesson.image" v-else />
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { useLessonStore } from '../../store/store';

const store = useLessonStore();
</script>
