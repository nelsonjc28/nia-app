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

    <p class="mb-3">
      <i class="fas fa-times-circle" :class="result.color"></i>
      {{ result.title }}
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
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';
import { useLessonStore } from '../../store/store';
import TestComponent from './test/TestComponent.vue';
import SelectMultipleComponent from './selectMultiple/SelectMultipleComponent.vue';
import UploadFileComponent from './uploadFile/UploadFileComponent.vue';

const store = useLessonStore();
const observations = ref(null);

const result = computed(() => {
  const value = store.currentLesson.enlist.status_lesson_id;
  if (value == 2) {
    return { color: 'text-danger', title: 'Sin realizar' };
  } else if (value == 3) {
    return { color: 'text-warning', title: 'En revisión' };
  } else if (value == 4) {
    return { color: 'text-danger', title: 'Rechazada' };
  } else {
    return { color: 'text-success', title: 'Aprobada' };
  }
});

const loadObservation = async () => {
  const status_lesson_id = store.currentLesson.enlist.status_lesson_id;
  const enlist_id = store.currentLesson.enlist.id;

  if (status_lesson_id != 2) {
    try {
      const response = await axios.get(
        `${window.location.origin}/api/resource/lesson/get/observation/${enlist_id}`
      );
      observations.value = response.data.mensaje;
    } catch (error) {
      console.error('Error loading observation:', error);
    }
  }
};

onMounted(() => {
  loadObservation();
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
