<template>
  <section class="container">
    <h3 class="text-primary" v-if="typeof currentLesson.lesson.lessonContent.title === 'object'">
      {{ currentLesson.lesson.lessonContent.title.es }}
    </h3>

    <h3 class="text-primary" v-else>
      {{ currentLesson.lesson.lessonContent.title }}
    </h3>
    <br />
    <h6>Estado de actividad</h6>
    
    <p>
      <i class="fas fa-check-circle text-success"></i> Aprobada
    </p>
    <p>Instrucciones:</p>
    <div>
      <p>{{ currentLesson.lesson.lessonContent.instructions  }}</p>

      <div class="container-iframe p-0" v-if="currentLesson.lesson.lessonResource.type == 'url'">

        <pdf-component :source="currentLesson.lesson.urlFile" class="col-md-12"  :id="currentLesson.lesson.lessonResource.id"></pdf-component>

      </div>

      <div class="container-iframe" v-else>
        <iframe :src="currentLesson.lesson.urlFile + '#zoom=100'" class="col-md-12 responsive-iframe"
          style="height: 500px"></iframe>
      </div>

    </div>
    
  </section>
</template>

<script>
import { mapMutations, mapState } from "vuex";

import VuePdfEmbed from "vue-pdf-embed/dist/vue2-pdf-embed";
export default {
  components: {
    pdfComponent: VuePdfEmbed,
  },
  data() {
    return {
      response: "",
    };
  },
  mounted() {
    this.loadResponse();
  },
  methods: {
    ...mapMutations(["setCurrentLessons"]),
    saveTest() {
      if (this.response.length > 0) {
        this.$store.dispatch("saveTest", {
          response: this.response,
          toast: this.$toastr,
        });
      } else {
        this.$toastr.e("Debe responder a la actividad");
      }
    },
    loadResponse() {
      
    },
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

.container-iframe {
  position: relative;
  width: 100%;
  overflow: hidden;
  padding-top: 56.25%;
  /* 16:9 Aspect Ratio */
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
