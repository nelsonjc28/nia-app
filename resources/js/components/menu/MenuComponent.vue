<template>
    <div class="accordion accordion-icon accordion-border h-menu" id="menuAccordion">
        <div class="card rounded-0" v-for="item in store.menuLessons" :key="item[0].id">
            <div class="card-header p-0">
                <button 
                    class="btn btn-link w-100 text-start text-decoration-none" 
                    type="button" 
                    data-bs-toggle="collapse" 
                    :data-bs-target="'#collapse-' + item[0].id"
                    :aria-expanded="false"
                    :aria-controls="'collapse-' + item[0].id"
                >
                    <ul class="custom_ul mb-0">
                        <li>{{ item[0].name }}</li>
                    </ul>
                </button>
            </div>

            <div 
                :id="'collapse-' + item[0].id" 
                class="collapse" 
                data-bs-parent="#menuAccordion"
            >
                <div class="card-body">
                    <div v-for="lesson in item[1]" :key="'lesson' + lesson.id">
                        <div class="d-inline-flex align-items-center ms-3 cursor-pointer" @click="loadLesson(lesson)">
                            <a v-if="lesson.status_lesson_id == 1" href="#" class="p-2 mb-0 text-success"
                                data-bs-toggle="tooltip" data-bs-placement="top" title="Completed">
                                <i class="bi bi-check-circle-fill"></i>
                            </a>
                            <a v-if="lesson.status_lesson_id == 2" href="#" class="p-2 mb-0 text-secondary"
                                data-bs-toggle="tooltip" data-bs-placement="top" title="Completed">
                                <i class="bi bi-lock-fill"></i>
                            </a>
                            <a v-if="lesson.status_lesson_id == 3" href="#" class="p-2 mb-0 text-warning"
                                data-bs-toggle="tooltip" data-bs-placement="top" title="Completed">
                                <i class="bi bi-unlock-fill"></i>
                            </a>
                            <a v-if="lesson.status_lesson_id == 4" href="#" class="p-2 mb-0 text-danger"
                                data-bs-toggle="tooltip" data-bs-placement="top" title="Completed">
                                <i class="bi bi-x-circle-fill"></i>
                            </a>
                            <div class="ms-1 d-flex flex-column justify-content-center my-2">
                                <a href="#"
                                    class="d-inline-block text-primary mb-0 h6 fw-normal w-100px w-sm-200px w-md-200px">
                                    <span>{{ lesson.lesson_title }} </span>
                                </a>
                                <ul class="nav nav-divider small mb-0">
                                    <li class="nav-item">
                                        <a href="#" class="text-success" v-if="lesson.status_lesson_id == 1">Aprobado</a>
                                        <a href="#" class="text-secondary" v-if="lesson.status_lesson_id == 2">Sin
                                            realizar</a>
                                        <a href="#" class="text-warning" v-if="lesson.status_lesson_id == 3">Sin revisar</a>
                                        <a href="#" class="text-danger" v-if="lesson.status_lesson_id == 4">Rechazado</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { useToast } from 'vue-toastification';
import { useLessonStore } from '../../store/store';

const store = useLessonStore();
const toast = useToast();

onMounted(() => {
    store.getMenuLessons(toast);
});

const loadLesson = (lesson) => {
    if (lesson.status_lesson_id != 2) {
        store.loadLesson(lesson.enlist_lessons_id, toast);
    }
};
</script>

<style lang="scss" scoped>
.pointer {
    cursor: pointer;
}

ul.custom_ul {
    list-style: none !important;
    padding: 10px 0px;
    margin-left: 20px;
    margin-bottom: 0px;
}

.h-menu {
    height: calc(100vh - 195px);
    min-height: 100%;
    overflow-y: auto;
    overflow-x: hidden;

    &::-webkit-scrollbar {
        width: 0.5em;
    }

    &::-webkit-scrollbar-track {
        box-shadow: inset 0 0 6px rgba(0, 0, 0, 0.3);
    }

    &::-webkit-scrollbar-thumb {
        background-color: rgb(97, 97, 97);
        border-radius: 50px;
        outline: 1px solid rgb(111, 120, 129);
    }
}

.nameLesson {
    width: 85%;
    font-size: 14px;
}

.accordion.accordion-border .accordion-button {
    border-top: 1px solid #dde0e3 !important;
    border-bottom: 1px solid #dde0e3 !important;
    border-left: 1px solid transparent !important;
    border-right: 1px solid transparent !important;
}
</style>
