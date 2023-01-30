<template>
    <section class="container">

        <h3 class="text-primary" v-if="typeof currentLesson.lesson.lessonContent.title === 'object'">
            {{ currentLesson.lesson.lessonContent.title.es }}</h3>

        <h3 class="text-primary" v-else>
            {{ currentLesson.lesson.lessonContent.title }}</h3>
        <br />
        <p>Instrucciones:</p>
        <div>
            
            <p>{{ currentLesson.lesson.lessonContent.instructions }}</p>

            <h6>Estado de actividad</h6>
            <p v-if="currentLesson.enlist.status_lesson_id == 2">
              <i class="fas fa-times-circle"></i> Sin Realizar
            </p>
            <p v-if="currentLesson.enlist.status_lesson_id == 3">
              <i class="fas fa-info-circle"></i> En Revisión
            </p>
            <p v-if="currentLesson.enlist.status_lesson_id == 1">
              <i class="fas fa-check-circle"></i> Aprobada
            </p>
            <div class="">

                <div class="col align-self-center">
                    <img class="img-fluid" :src="currentLesson.lesson.urlFile"
                        v-if="currentLesson.lesson.lessonResource.type == 'image'"></img>
                    <img class="img-fluid" :src="currentLesson.lesson.image" v-else></img>
                </div>
            </div>
        </div>

    </section>


    <!--                 <a v-if="currentLesson.lesson.lessonResource.type == 'Zip'"
            :href="currentLesson.lesson.urlFile"
            download="16745073283izi1e.rar" title="Descargar .Zip"><i
                class="far fa-file-archive"></i>&nbsp;Descargar</a>

        <a v-else :href="currentLesson.lesson.lessonResource.url" target="_blank"
            download="16745073283izi1e.rar" title="Descargar .Zip"><i
                class="far fa-file-archive"></i>&nbsp;Descargar</a>
                -->
</template>
<script>
import { mapMutations, mapState } from "vuex";
export default {
    name: 'videoComponent',
    data() {
        return {
            playerOptions: {
                // videojs options
                muted: false,
                responsive: true,
                height: 500,
                width: 900,
                controls: true,
                autoplay: true,
                language: 'en',
                sources: [{
                    type: 'video/mp4',
                    src: window.location.origin + "/courses/lessons/video/video_course_1590539798.mp4"
                }],

            }
        }
    },
    computed: {
        ...mapState(["enlist_id", "currentLesson", "progress", "isLoading"]),
    },
}
</script>