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
    <p>Instrucciones:</p>
    <div>
      <p>{{ store.currentLesson.lesson.lessonContent.instructions }}</p>
      <div class="container-iframe d-flex justify-content-center">
        <video
          class="embed-responsive-item responsive-iframe"
          width="750px"
          height="300px"
          controls
          :key="store.currentLesson.lesson.lessonResource?.url"
          v-if="store.currentLesson.lesson.lessonResource?.type == 'video'"
        >
          <source :src="store.currentLesson.lesson.urlFile" type="video/mp4" />
        </video>
        <iframe
          :src="store.currentLesson.lesson.lessonResource?.url"
          :key="store.currentLesson.lesson.lessonResource?.url"
          class="embed-responsive-item responsive-iframe"
          v-else
        >
        </iframe>
      </div>
    </div>
  </section>
</template>

<script setup>
import { useLessonStore } from '../../store/store';

const store = useLessonStore();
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
