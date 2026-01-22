<template>
  <div class="row container mx-0">
    <div class="col-6 px-0">
      <button 
        type="button" 
        class="btn btn-sm btn-light" 
        v-if="store.position > 1"
        @click="previousLesson(store.currentLesson.lesson.lessonContent.position)"
      >
        Anterior
      </button>
    </div>
    <div class="col-6 px-0 text-end" v-if="store.currentLesson.lesson.lessonContent.position != store.last_position">
      <button 
        type="button" 
        class="btn btn-success"
        @click="nextLesson(store.currentLesson.lesson.lesson_type_id, store.currentLesson.lesson.lessonContent.position)"
      >
        Siguiente
      </button>
    </div>
  </div>
</template>

<script setup>
import { useToast } from 'vue-toastification';
import { useLessonStore } from '../../store/store';

const store = useLessonStore();
const toast = useToast();

const previousLesson = (currentPosition) => {
  store.getPreviousLesson(currentPosition - 1);
};

const nextLesson = async (lesson_type_id, currentPosition) => {
  if ([1, 2, 3, 4, 6].includes(lesson_type_id)) {
    await store.approvedLesson(toast);
  } else {
    await store.getCurrentLessons(currentPosition + 1);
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
