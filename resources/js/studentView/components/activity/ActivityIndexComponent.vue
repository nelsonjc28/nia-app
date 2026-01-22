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

    <p class="mb-3">
      <i class="fas fa-check-circle text-success"></i>
      Aprobada
    </p>

    <p>Instrucciones:</p>
    <div>
      <p>{{ store.currentLesson.lesson.lessonContent.instructions }}</p>
    </div>
    <div class="py-3">
      <div class="mx-15">
        <h5>Descripción de la actividad</h5>
        <div class="mr-2">
          <div class="ms-2" v-html="store.currentLesson.lesson.lessonResource?.full_description">
          </div>

          <h6 class="mt-3">Observaciones</h6>
          <p>{{ observations }}</p>
        </div>
      </div>
    </div>
    <template v-if="store.currentLesson.lesson.lessonResource?.activity_type_id == 1">
      <TestComponent :key="store.currentLesson.lesson.lessonResource?.id" />
    </template>
    <template v-if="store.currentLesson.lesson.lessonResource?.activity_type_id == 2">
      <SelectMultipleComponent :key="store.currentLesson.lesson.lessonResource?.id" />
    </template>
    <template v-if="store.currentLesson.lesson.lessonResource?.activity_type_id == 3">
      <UploadFileComponent :key="store.currentLesson.lesson.lessonResource?.id" />
    </template>
  </section>
</template>

<script setup>
import { ref } from 'vue';
import { useLessonStore } from '../../store/store';
import TestComponent from './test/TestComponent.vue';
import SelectMultipleComponent from './selectMultiple/SelectMultipleComponent.vue';
import UploadFileComponent from './uploadFile/UploadFileComponent.vue';

const store = useLessonStore();
const observations = ref(null);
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
