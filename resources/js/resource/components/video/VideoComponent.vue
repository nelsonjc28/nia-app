<template>
  <section class="container">
    <h3
      class="text-primary"
      v-if="typeof currentLesson.lesson.lessonContent.title === 'object'"
    >
      {{ currentLesson.lesson.lessonContent.title.es }}
    </h3>

    <h3 class="text-primary" v-else>
      {{ currentLesson.lesson.lessonContent.title }}
    </h3>
    <br />
    <p>Instrucciones:</p>
    <div>
      <p>{{ currentLesson.lesson.lessonContent.instructions }}</p>
      <div class="container-iframe d-flex justify-content-center">
        <video
          class="embed-responsive-item responsive-iframe"
          width="750px"
          height="300px"
          controls
          :key="currentLesson.lesson.lessonResource.url"
          v-if="currentLesson.lesson.lessonResource.type == 'video'"
        >
          <source :src="currentLesson.lesson.urlFile" type="video/mp4" />
        </video>
        <iframe
          :src="currentLesson.lesson.lessonResource.url"
          :key="currentLesson.lesson.lessonResource.url"
          class="embed-responsive-item responsive-iframe"
          controls
          v-else
        >
        </iframe>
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
  name: "videoComponent",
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
        language: "en",
        sources: [
          {
            type: "video/mp4",
            src:
              window.location.origin +
              "/courses/lessons/video/video_course_1590539798.mp4",
          },
        ],
      },
    };
  },
  computed: {
    ...mapState(["enlist_id", "currentLesson", "progress", "isLoading"]),
  },
};
</script>
<style lang="scss" scoped>
.container-iframe {
  position: relative;
  width: 100%;
  overflow: hidden;
  padding-top: 56.25%; /* 16:9 Aspect Ratio */
}

.responsive-iframe {
  position: absolute;
  top: 0;
  left: 0;
  bottom: 0;
  right: 0;
  width: 100%;
  height: 100%;
  max-height: 500px;
}
</style>
