<template>
    <div class="container-fluid">
        <div class="row">
            <div
                class="col-12 col-md-3 order-2 order-md-1 px-0"
            >
                <div class="card rounded-0">
                    <!-- <div class="card-header-2">Featured</div> -->
                    <div class="card-body">
                        <div class="progress">
                            <div
                                class="progress-bar progress-bar-striped progress-bar-animated"
                                role="progressbar"
                                :style="{
                                    width: progress + '%',
                                }"
                                aria-valuenow="25"
                                aria-valuemin="0"
                                aria-valuemax="100"
                            >
                                {{ progress }}%
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Accordion START -->
                <div class="">
                    <menu-component></menu-component>
                </div>
                <!-- Accordion END -->
            </div>
            <div class="col-12 col-md-9 order-1 order-md-2 min-h-responsive">
                <!-- <p>{{ currentLesson[1][0].lesson_type_id }}</p> -->
                <template v-if="isLoading">
                    <spinner-component></spinner-component>
                </template>
                <template v-else>
                    <template v-if="currentLesson.lesson.lesson_type_id == 1">
                        <video-component
                            :key="currentLesson.lesson.lessonResource.id"
                        ></video-component>
                    </template>

                    <template v-if="currentLesson.lesson.lesson_type_id == 2">
                        <image-component
                            :key="currentLesson.lesson.lessonResource.id"
                        ></image-component>
                    </template>

                    <template v-if="currentLesson.lesson.lesson_type_id == 3">
                        <compressed-component></compressed-component>
                    </template>
                    <template v-if="currentLesson.lesson.lesson_type_id == 4">
                        <pdf-component
                            :key="currentLesson.lesson.lessonResource.id"
                        ></pdf-component>
                    </template>

                    <template v-if="currentLesson.lesson.lesson_type_id == 5">
                        <activity-component
                            :key="currentLesson.lesson.lessonResource.id"
                        ></activity-component>
                    </template>

                    <template
                        v-else-if="currentLesson.lesson.lesson_type_id == 6"
                    >
                        <read-component
                            :key="currentLesson.lesson.id"
                        ></read-component>
                    </template>
                </template>

                <buttons-component></buttons-component>
                <!--     <video-component :options="playerOptions"></video-component>-->
            </div>
        </div>
    </div>
</template>

<script>
import { mapMutations, mapState } from "vuex";
import menuComponent from "../menu/MenuComponent";
import readComponent from "../read/ReadComponent";
import activityComponent from "../activity/ActivityIndexComponent";
import buttonsComponent from "../buttons/ButtonsComponent";
import videoComponent from "../video/VideoComponent";
import pdfComponent from "../pdf/PdfComponent";
import compressedComponent from "../compressed/CompressedComponent";
import imageComponent from "../image/imageComponent";
import spinnerComponent from "../spinner/SpinnerComponent";
export default {
    components: {
        menuComponent,
        videoComponent,
        readComponent,
        activityComponent,
        buttonsComponent,
        spinnerComponent,
        pdfComponent,
        compressedComponent,
        imageComponent,
    },
    data() {
        return {};
    },
    mounted() {
        this.$store.dispatch("getLastLesson");
        this.$store.dispatch("getCurrentLessons");
        this.$store.dispatch("getClientProgress");
    },
    methods: {
        ...mapMutations(["setCurrentLessons", "setClientProgress"]),
    },
    computed: {
        ...mapState(["enlist_id", "currentLesson", "progress", "isLoading"]),
    },
};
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
