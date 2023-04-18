<template>
    <div
        class="accordion accordion-icon accordion-border h-menu"
        id="accordionExample2"
    >
        <h5 class="ms-3 mt-2">Contenido del curso</h5>
        <!-- Item -->
        <div
            class="col-12 accordion-item px-0"
            v-for="item in menuLessons"
            :key="item[0].id"
        >
            <div class="accordion-header font-base" id="heading-1">
                <a
                    class="accordion-button rounded-0 d-flex justify-content-between px-2 pointer"
                    data-bs-toggle="collapse"
                    :data-bs-target="'.collapse-' + item[0].id"
                    aria-expanded="false"
                    :aria-controls="'collapse-' + item[0].id"
                >
                    <!-- Mark button -->
                    <div
                        class="d-flex justify-content-between"
                        style="width: 90%"
                    >
                        <div class="d-flex">
                            <span
                                class="text-secondary pe-2"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Completado"
                            >
                                <i class="bi bi-check-circle-fill"></i>
                            </span>
                            <p
                                class="text-break mb-0 nameLesson"
                                v-if="typeof item[0].name === 'object'"
                            >
                                {{ item[0].name.es }}
                            </p>
                            <span v-else>{{ item[0].name }}</span>
                        </div>

                        <p class="mb-0">
                            {{ item[0].first_lesson }}/{{ item[0].last_lesson }}
                        </p>
                    </div>
                </a>
            </div>

            <div
                :class="'collapse-' + item[0].id"
                class="accordion-collapse collapse row"
                aria-labelledby="heading-1"
                data-bs-parent="#accordionExample2"
            >
                <div class="accordion-body mt-3 col-md-12">
                    <!-- Course lecture -->
                    <div v-for="lesson in item[1]" :key="'lesson' + lesson.id">
                        <div
                            class="d-inline-flex align-items-center ms-3"
                            @click="loadLesson(lesson)"
                        >
                            <a
                                v-if="lesson.status_lesson_id == 1"
                                href="#"
                                class="p-2 mb-0 text-success"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Completed"
                            >
                                <i class="bi bi-check-circle-fill"></i>
                            </a>
                            <a
                                v-if="lesson.status_lesson_id == 2"
                                href="#"
                                class="p-2 mb-0 text-secondary"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Completed"
                            >
                                <i class="bi bi-lock-fill"></i>
                            </a>
                            <a
                                v-if="lesson.status_lesson_id == 3"
                                href="#"
                                class="p-2 mb-0 text-warning"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Completed"
                            >
                                <i class="bi bi-unlock-fill"></i>
                            </a>
                            <a
                                v-if="lesson.status_lesson_id == 4"
                                href="#"
                                class="p-2 mb-0 text-danger"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Completed"
                            >
                                <i class="bi bi-x-circle-fill"></i>
                            </a>
                            <div
                                class="ms-1 d-flex flex-column justify-content-center my-2"
                            >
                                <a
                                    href="#"
                                    class="d-inline-block text-primary mb-0 h6 fw-normal w-100px w-sm-200px w-md-200px"
                                >
                                    <span>{{ lesson.lesson_title }} </span>
                                </a>
                                <ul class="nav nav-divider small mb-0">
                                    <li class="nav-item">
                                        <a
                                            href="#"
                                            class="text-success"
                                            v-if="lesson.status_lesson_id == 1"
                                            >Aprobado</a
                                        >
                                        <a
                                            href="#"
                                            class="text-secondary"
                                            v-if="lesson.status_lesson_id == 2"
                                            >Sin realizar</a
                                        >
                                        <a
                                            href="#"
                                            class="text-warning"
                                            v-if="lesson.status_lesson_id == 3"
                                            >Sin revisar</a
                                        >
                                        <a
                                            href="#"
                                            class="text-danger"
                                            v-if="lesson.status_lesson_id == 4"
                                            >Rechazado</a
                                        >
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
<script>
import { mapMutations, mapState } from "vuex";

export default {
    name: "menuComponent",
    data() {
        return {};
    },
    beforeMount() {
        this.screen();
    },
    mounted() {
        this.$store.dispatch("getMenuLessons");
    },
    methods: {
        ...mapMutations(["setMenuLessons"]),
        loadLesson(lesson) {
            /* if (lesson.status_lesson_id != 2) { */
            this.$store.dispatch("loadLesson", lesson.enlist_lessons_id);
            /* } */
        },

        screen() {
            var alto = window.innerHeight;
        },

        /* getMenuLessons: function () {
            console.log(this.$store.state)
            /* axios.get(`${window.location.origin}/api/menu/data/${state.enlist_id}`)
                .then(function (response) {
                    // handle success
                    console.log(response);
                })
        } */
    },
    computed: {
        ...mapState(["menuLessons", "enlist_id", "chapter_id"]),
    },
};
</script>

<style lang="scss" scoped>
.pointer {
    cursor: pointer;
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
