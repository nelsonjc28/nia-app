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
  store.getPreviousLesson(currentPosition - 1, toast);
};

const nextLesson = async (lesson_type_id, nextPosition) => {
  nextPosition = nextPosition + 1;

  // Ensayo (tipo 5 + activity_type_id 1) rechazado (estado 4): reenviar la
  // corrección al instructor antes de avanzar a la siguiente lección.
  const isEssay = lesson_type_id == 5 && store.currentLesson.lesson.lessonResource?.activity_type_id == 1;
  const isRejected = store.currentLesson.enlist.status_lesson_id == 4;

  if (isEssay && isRejected) {
    const essayContent = store.essayResponse;
    if (typeof essayContent === 'string' && essayContent.length > 0) {
      // send() guarda el texto, notifica al instructor (estado "En revisión") y navega.
      await store.send(essayContent, toast);
    } else {
      toast.error('Debe responder a la actividad');
    }
  } else if ([1, 2, 3, 4, 6].includes(lesson_type_id)) {
    await store.approvedLesson(toast);
    const currentPosition = store.position + 1;
    // Dispara el cambio a la ultima leccion
    if (currentPosition == store.last_position) {
      await store.getCurrentLessons(nextPosition, toast);
    }
  } else {
    await store.getCurrentLessons(nextPosition, toast);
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
