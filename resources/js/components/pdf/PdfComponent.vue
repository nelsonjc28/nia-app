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
    <p v-if="currentLesson.enlist.status_lesson_id == 2">
      <i class="fas fa-times-circle text-danger"></i> Sin Realizar
    </p>
    <p v-if="currentLesson.enlist.status_lesson_id == 3">
      <i class="fas fa-info-circle text-warning"></i> En Revisión
    </p>
    <p v-if="currentLesson.enlist.status_lesson_id == 1">
      <i class="fas fa-check-circle text-success"></i> Aprobada
    </p>
    <p>Instrucciones:</p>
    <div>
      <p>{{ currentLesson.lesson.lessonContent.instructions }}</p>

      <div class="container-iframe">
        <!-- <iframe
          :src="currentLesson.lesson.urlFile"
          class="embed-responsive-item responsive-iframe"
        >
        </iframe> -->
        <embed v-if="currentLesson.lesson.lessonResource.type == 'url'" :src="currentLesson.lesson.urlFile + '#toolbar=0&navpanes=0&scrollbar=0&statusbar=0&messages=0&scrollbar=0&#zoom=100'"
          class="col-md-12 responsive-iframe" style="height: 500px" />
        <iframe v-else :src="currentLesson.lesson.urlFile+ '#zoom=100'" class="col-md-12 responsive-iframe" style="height: 500px"></iframe>

      </div>
    </div>
    <!-- <div class="container-sm" >
            <div class="col align-self-center">
                <embed src="{{ asset('/files/pdf/' . $clas->url . '#toolbar=0') }}" class="pdf">

            </div>
        </div>

    @else
        <div class="container-sm">
            <div class="row">
                <iframe src="{{ asset('/files/pdf/' . $clas->pdf) }}" class="pdf col-12"></iframe>
            </div>

        </div>
    @endif -->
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
      let status_lesson_id =
        this.$store.state.currentLesson.enlist.status_lesson_id;
      let enlist_id = this.$store.state.currentLesson.enlist.id;
      if (status_lesson_id == 2) {
        this.$store.commit("setIsDisabledButtonNext", true);
      } else {
        axios
          .get(
            `${window.location.origin}/api/lesson/get/response/test/${enlist_id}`
          )
          .then((response) => {
            this.response = JSON.parse(response.data.response);
            this.$store.commit("setIsDisabledButtonNext", false);
          });
      }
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
