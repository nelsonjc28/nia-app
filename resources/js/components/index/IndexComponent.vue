<template>
  <div class="container-fluid">
    <div class="row">
      <div
        class="col-12 col-md-3 order-2 order-md-1 px-0"
        style="background-color: rgb(250 250 250)"
      >
        <div class="card">
          <!-- <div class="card-header-2">Featured</div> -->
          <div class="card-body">
            <div class="progress">
              <div
                class="progress-bar progress-bar-striped progress-bar-animated"
                role="progressbar"
                style="width: 25%"
                aria-valuenow="25"
                aria-valuemin="0"
                aria-valuemax="100"
              >
                25%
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
        <!-- <h1>{{ enlist_id }}</h1> -->
        <content-class></content-class>
        <!--     <video-component :options="playerOptions"></video-component>-->
      </div>
    </div>
  </div>
</template>

<script>
import { mapMutations, mapState } from "vuex";
import menuComponent from "../menu/MenuComponent";
import contentClass from "../content/ContentClass";
import videoComponent from "../video/VideoComponent";
export default {
  components: {
    menuComponent,
    videoComponent,
    contentClass,
  },
  data() {
    return {};
  },
  mounted() {
    /* let enlist_id = document.getElementById("enlist_id").value */
    /* this.$store.state.enlist_id = enlist_id; */
    /* this.$store.commit('setMenuLessons',enlist_id) */
    /*  this.$store.dispatch('definedEnlistId', enlist_id) */
  },
  methods: {
    /* ...mapMutations(['definedEnlistId']) */
  },
  computed: {
    ...mapState(["enlist_id"]),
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
@media  (width < 767px) {
  .min-h-responsive {
    min-height: 40vh;
    max-height: 50vh;
    overflow-y: auto;
  }
}
</style>