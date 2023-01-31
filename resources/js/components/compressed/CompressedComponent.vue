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
      <p class="text-center font-italic text-uppercase mb-3 mt-5">Puede proceder a descargar el archivo</p>
      <div class="d-flex justify-content-center">
        <a
          class="btn btn-primary"
          v-if="currentLesson.lesson.lessonResource.type == 'Zip'"
          :href="currentLesson.lesson.urlFile"
          download="16745073283izi1e.rar"
          title="Descargar .Zip"
        >
          <i class="far fa-file-archive"></i>
          &nbsp;Descargar
        </a>

        <a
          class="btn btn-primary"
          v-else
          :href="currentLesson.lesson.lessonResource.url"
          target="_blank"
          download="16745073283izi1e.rar"
          title="Descargar .Zip"
          ><i class="far fa-file-archive"></i>&nbsp;Descargar</a
        >
      </div>
    </div>
  </section>
</template>

<script>
import { mapMutations, mapState } from "vuex";
export default {
  components: {},
  data() {
    return {};
  },
  mounted() {},
  methods: {
    ...mapMutations(["setCurrentLessons"]),
  },
  computed: {
    ...mapState(["position", "currentLesson"]),
  },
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
