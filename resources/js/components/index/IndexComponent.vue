<template>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-md-3 order-2 order-md-1 px-0">
                <div class="card rounded-0">
                    <div class="card-body">
                        <div class="progress">
                            <div 
                                class="progress-bar progress-bar-striped progress-bar-animated" 
                                role="progressbar" 
                                :style="{ width: store.progress + '%' }" 
                                aria-valuenow="25" 
                                aria-valuemin="0" 
                                aria-valuemax="100"
                            >
                                {{ store.progress }}%
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Accordion START -->
                <div class="">
                    <MenuComponent />
                </div>
                <!-- Accordion END -->
            </div>
            <div class="col-12 col-md-9 order-1 order-md-2 min-h-responsive">
                <template v-if="store.isLoading">
                    <SpinnerComponent />
                </template>
                <template v-else>
                    <template v-if="store.currentLesson.lesson.lesson_type_id == 1">
                        <VideoComponent :key="store.currentLesson.lesson.lessonResource?.id" />
                    </template>

                    <template v-if="store.currentLesson.lesson.lesson_type_id == 2">
                        <ImageComponent :key="store.currentLesson.lesson.lessonResource?.id" />
                    </template>

                    <template v-if="store.currentLesson.lesson.lesson_type_id == 3">
                        <CompressedComponent />
                    </template>
                    
                    <template v-if="store.currentLesson.lesson.lesson_type_id == 4">
                        <PdfComponent :key="store.currentLesson.lesson.lessonResource?.id" />
                    </template>

                    <template v-if="store.currentLesson.lesson.lesson_type_id == 5">
                        <ActivityComponent :key="store.currentLesson.lesson.lessonResource?.id" />
                    </template>

                    <template v-else-if="store.currentLesson.lesson.lesson_type_id == 6">
                        <ReadComponent :key="store.currentLesson.lesson?.id" />
                    </template>
                </template>

                <ButtonsComponent />
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { useToast } from 'vue-toastification';
import { useLessonStore } from '../../store/store';
import MenuComponent from '../menu/MenuComponent.vue';
import ReadComponent from '../read/ReadComponent.vue';
import ActivityComponent from '../activity/ActivityIndexComponent.vue';
import ButtonsComponent from '../buttons/ButtonsComponent.vue';
import VideoComponent from '../video/VideoComponent.vue';
import PdfComponent from '../pdf/PdfComponent.vue';
import CompressedComponent from '../compressed/CompressedComponent.vue';
import ImageComponent from '../image/imageComponent.vue';
import SpinnerComponent from '../spinner/SpinnerComponent.vue';

const store = useLessonStore();
const toast = useToast();

const extractErrorMessage = (error) => {
    if (error?.response?.data?.error) {
        return error.response.data.error;
    }
    if (error?.response?.data?.message) {
        return error.response.data.message;
    }
    if (error?.response?.status === 401) {
        return 'Tu sesión ha expirado. Inicia sesión nuevamente.';
    }
    if (error?.response?.status === 403) {
        return 'No tienes permiso para acceder a esta lección.';
    }
    if (error?.response?.status === 404) {
        return 'No se encontró la lección solicitada.';
    }
    return 'Ocurrió un error inesperado. Intenta de nuevo.';
};

onMounted(async () => {
    store.setIsLoading(true);
    try {
        await store.getLastLesson(toast);
        await store.getCurrentLessons(null, toast);
        await store.getClientProgress(toast);
    } catch (error) {
        console.error('Error al cargar el curso:', error);
    } finally {
        store.setIsLoading(false);
    }
});
</script>
<style scoped>
.card-header-2:first-child {
    border-radius: calc(0.25rem - 1px) calc(0.25rem - 1px) 0 0;
}

.card-header-2 {
    padding: 0.5rem 1rem;
    margin-bottom: 0;
    background-color: rgba(0, 0, 0, 0.03);
    border-bottom: 1px px solid rgba(0, 0, 0, 0.125);
}

.fill {
    min-height: calc(100vh - 0px);
    height: 100%;
}

.min-h-responsive {
    min-height: 40vh;
    max-height: 100%;
    overflow-y: auto;
}

@media (max-width: 767px) {
    .min-h-responsive {
        min-height: 40vh;
        max-height: 50vh;
        overflow-y: auto;
    }
}
</style>
