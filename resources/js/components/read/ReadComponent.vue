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
      <div class="mr-2">
        <div class="mr-2" v-html="currentLesson.lesson.lessonResource.content">
        </div>
      </div>
    </div>
  </section>
</template>

<script>
import { mapMutations, mapState } from "vuex";
export default {
  data() {
    return {};
  },
  mounted() {
    
  },
  methods: {
    ...mapMutations(["setCurrentLessons"]),
  },
  computed: {
    ...mapState(["enlist_id", "currentLesson"]),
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