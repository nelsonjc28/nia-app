<template>
  <div
    class="accordion accordion-icon accordion-border h-menu"
    id="accordionExample2"
  >
    <h4 class="ms-3 p-2">Contenido del curso</h4>
    <!-- Item -->
    <div
      class="col-12 accordion-item px-0"
      v-for="item in menuLessons"
      :key="item[0].id"
    >
      <div class="accordion-header font-base" id="heading-1">
        <a
          class="
            accordion-button
            rounded-0
            d-flex
            justify-content-between
            collapsed
            px-2
            pointer
          "
          data-bs-toggle="collapse"
          :data-bs-target="'.collapse-' + item[0].id"
          aria-expanded="true"
          aria-controls="collapse-1"
        >
          <!-- Mark button -->
          <div class="d-flex justify-content-between" style="width:90%">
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
              <span v-else>{{ item[0].name.es }}</span>
            </div>

            <p class="mb-0">1/1</p>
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
            <div class="d-inline-flex align-items-center ms-3">
              <!-- Video button -->
              <!-- <a
                  data-glightbox
                  data-gallery="office-tour"
                  href="https://www.youtube.com/embed/tXHviS-4ygo"
                  class="icon-md position-relative"
                >
                  <img
                    src="assets/images/courses/4by3/01.jpg"
                    class="rounded-1"
                    alt=""
                  />
                  <small
                    class="
                      text-white
                      position-absolute
                      top-50
                      start-50
                      translate-middle
                    "
                    ><i class="fas fa-play me-0"></i
                  ></small>
                </a> -->

              <!-- Content -->
              <!-- Actions Mark button -->
              <a
                href="#"
                class="p-2 mb-0 text-success"
                data-bs-toggle="tooltip"
                data-bs-placement="top"
                title="Completed"
              >
                <i class="bi bi-check-circle-fill"></i>
              </a>
              <div class="ms-3">
                <a
                  href="#"
                  class="
                    d-inline-block
                    text-truncate
                    mb-0
                    h6
                    fw-normal
                    w-100px w-sm-200px w-md-200px
                  "
                >
                  <span v-html="lesson.lesson_title"></span>
                </a>
                <ul class="nav nav-divider small mb-0">
                  <li class="nav-item">
                    <a href="#" class="text-success">Enviado</a>
                  </li>
                </ul>
              </div>
            </div>
          </div>

          <!-- Course assignment -->
          <!-- <div class="d-flex justify-content-between align-items-center">
                        <div class="position-relative d-flex align-items-center">
                            <div class="d-flex align-items-center">
                                 Video button -
                                <a href="#" class="icon-md mb-0 position-static flex-shrink-0 text-body">
                                    <i class="fas fa-fw fa-file-signature fs-5"></i>
                                </a>
                                 Content -
                                <div class="ms-3">
                                    <a href="#"
                                        class="d-inline-block text-truncate mb-0 h6 fw-normal w-100px w-sm-200px w-md-400px">Assignments
                                        1 - Research about marketing</a>
                                    <ul class="nav nav-divider small mb-0">
                                        <li class="nav-item">20pts</li>
                                        <li class="nav-item"><a href="#">Submit</a></li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                        Actions Mark button -
                        <a href="#" class="p-2 mb-0 text-success" data-bs-toggle="tooltip" data-bs-placement="top"
                            title="Completed">
                            <i class="bi bi-check-circle-fill"></i>
                        </a>
                    </div>

                    <hr>  Divider -

                     Course slide -
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="position-relative d-flex align-items-center">
                            <div class="d-flex align-items-center">
                                Video button -
                                <a href="#" class="icon-md mb-0 position-static flex-shrink-0 text-body">
                                    <i class="fas fa-fw fa-file-alt fs-5"></i>
                                </a>
                                Content -
                                <div class="ms-3">
                                    <a href="#"
                                        class="d-inline-block text-truncate mb-0 h6 fw-normal w-100px w-sm-200px w-md-400px"
                                        data-bs-toggle="modal" data-bs-target="#slideModal">
                                        Slide - Digital Marketing
                                    </a>
                                    <ul class="nav nav-divider small mb-0">
                                        <li class="nav-item">View</li>
                                        <li class="nav-item">05 Slide</li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                         Actions -
                        <div class="hstack gap-2 align-items-center">
                            Resume button -
                            <a class="btn btn-sm btn-primary mb-0" data-bs-toggle="collapse" href="#addnote-1"
                                role="button" aria-expanded="false">
                                <span class="d-none d-sm-block">Resume</span>
                                <span class="d-sm-none"><i class="bi bi-play-fill"></i></span>
                            </a>

                             Mark button -
                            <a href="#" class="p-2 mb-0 text-secondary" data-bs-toggle="tooltip" data-bs-placement="top"
                                title="Mark as Complete">
                                <i class="bi bi-check-circle-fill"></i>
                            </a>
                        </div>
                    </div>

                    <hr>  Divider -

                     Course slide -
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="position-relative d-flex align-items-center">
                            <div class="d-flex align-items-center">
                                 Video button -
                                <a href="#" class="icon-md mb-0 position-static flex-shrink-0 text-body">
                                    <i class="fas fa-question-circle fa-fw fs-5"></i>
                                </a>
                                 Content -
                                <div class="ms-3">
                                    <a href="#"
                                        class="d-inline-block text-truncate mb-0 h6 fw-normal w-100px w-sm-200px w-md-400px">Quiz
                                        - Digital Marketing</a>
                                    <ul class="nav nav-divider small mb-0">
                                        <li class="nav-item">12 April</li>
                                        <li class="nav-item">10 pts</li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                         Actions Mark button -
                        <a href="#" class="p-2 mb-0 text-secondary" data-bs-toggle="tooltip" data-bs-placement="top"
                            title="Mark as Complete">
                            <i class="bi bi-check-circle-fill"></i>
                        </a>
                    </div> -->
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

    screen() {
      var alto = window.innerHeight;
      console.log("alto: ", alto);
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
    ...mapState(["menuLessons", "enlist_id"]),
  },
};
</script>

<style lang="scss" scoped>
.pointer {
  cursor: pointer;
}

.h-menu {
  height: calc(100vh - 195px);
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
  width: 75%;
  line-height: 1;
  font-size: 14px;
}

.accordion.accordion-border .accordion-button {
  border-top: 1px solid #dde0e3 !important;
  border-bottom: 1px solid #dde0e3 !important;
  border-left: 1px solid transparent !important;
  border-right: 1px solid transparent !important;
}
</style>