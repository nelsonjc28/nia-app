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
        :disabled="store.isDisabledButtonNext"
      >
        <span v-if="store.currentLesson.lesson.lessonContent.position + 1 == store.last_position">Finalizar curso</span>
        <span v-else>Siguiente</span>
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

const nextLesson = async (lesson_type_id, nextPosition) => {
  nextPosition = nextPosition + 1;
  if ([1, 2, 3, 4, 6].includes(lesson_type_id)) {
    await store.approvedLesson(toast);
    const currentPosition = store.position + 1;
    // Dispara el cambio a la ultima leccion
    if (currentPosition == store.last_position) {
      await store.getCurrentLessons(nextPosition);
    }
  } else {
    await store.getCurrentLessons(nextPosition);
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
