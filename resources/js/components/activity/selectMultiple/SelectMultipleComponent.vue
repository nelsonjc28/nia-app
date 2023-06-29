<template>
    <div class="row">
        <div class="col-md-12 d-flex justify-content-center mt-4"
            v-for="(selectMultiple, index) in currentLesson.lesson.selectMultiple  " :key="index">
            <div class="col-md-9">
                <!-- Title -->
                <h5 class="mb-3">{{ selectMultiple.response.question }}</h5>

                <div class="row ">
                    <!-- Feed ques item -->
                    <div class="col-12 col-md-6">
                        <input type="radio" class="btn-check" :name="'ques' + index" :id="'option1' + index" :checked="selectMultiple.responseActivity ? (selectMultiple.response.option_a == selectMultiple.responseActivity.selected_option ? true
                            : false) : false">
                        <label class="btn btn-outline-primary w-100 text-wrap" :for="'option1' + index"
                            @click="selectOption(index, selectMultiple.response.id, selectMultiple.response.option_a)">{{
                                selectMultiple.response.option_a
                            }}</label>
                    </div>
                    <!-- Feed ques item -->
                    <div class="col-12 col-md-6">
                        <input type="radio" class="btn-check" :name="'ques' + index" :id="'option2' + index" :checked="selectMultiple.responseActivity ? (selectMultiple.response.option_b == selectMultiple.responseActivity.selected_option ? true : false
                        ) : false">
                        <label class="btn btn-outline-primary w-100 text-wrap" :for="'option2' + index"
                            @click="selectOption(index, selectMultiple.response.id, selectMultiple.response.option_b)">{{
                                selectMultiple.response.option_b
                            }}</label>
                    </div>
                    <!-- Feed ques item -->
                    <div class="col-12 col-md-6">
                        <input type="radio" class="btn-check" :name="'ques' + index" :id="'option3' + index" :checked="selectMultiple.responseActivity ? (selectMultiple.response.option_c == selectMultiple.responseActivity.selected_option ? true : false
                        ) : false">
                        <label class="btn btn-outline-primary w-100 text-wrap" :for="'option3' + index"
                            @click="selectOption(index, selectMultiple.response.id, selectMultiple.response.option_c)">{{
                                selectMultiple.response.option_c
                            }}</label>
                    </div>
                    <!-- Feed ques item -->
                    <div class="col-12 col-md-6">
                        <input type="radio" class="btn-check" :name="'ques' + index" :id="'option4' + index" :checked="selectMultiple.responseActivity ? (selectMultiple.response.option_d == selectMultiple.responseActivity.selected_option ? true : false
                        ) : false">
                        <label class="btn btn-outline-primary w-100 text-wrap" :for="'option4' + index"
                            @click="selectOption(index, selectMultiple.response.id, selectMultiple.response.option_d)">{{
                                selectMultiple.response.option_d
                            }}</label>
                    </div>
                </div>

                <!-- Step 1 button -->
                <!--  <div class="d-flex justify-content-center mt-3">
                    <button type="button" class="btn btn-primary next-btn mb-0">Next question</button>
                </div> -->

            </div>
        </div>
        <div class="d-flex justify-content-center">
            <button class="btn btn-primary mt-3" @click="saveMultiple()">Guardar</button>
        </div>
    </div>
</template>

<script>
import { mapMutations, mapState } from "vuex";
import 'quill/dist/quill.core.css'
import 'quill/dist/quill.snow.css'
/*import 'quill/dist/quill.bubble.css' */
import { quillEditor } from 'vue-quill-editor'

export default {
    components: {
        'editorComponent': quillEditor,
    },
    data() {
        return {
            response: [],
            attempts: [],
            hit: [],
        };
    },
    mounted() {
        this.loadResponse();
    },
    methods: {
        ...mapMutations(["setCurrentLessons"]),
        saveMultiple() {

            let selectMultiple = this.$store.state.currentLesson.lesson.selectMultiple;
            if (this.response.length > 0 && selectMultiple.length == this.response.length && this.response.includes(undefined) == false) {
                this.$store.dispatch('saveMultiple', {
                    response:
                        { response: this.response, attempts: this.attempts, hits: this.hit }
                    , toast: this.$notify
                });
            } else {
                this.$notify({
                    group: 'foo',
                    title: 'Error',
                    text: 'Debe responder a la actividad',
                    type: 'danger'
                });
            }
        },
        selectOption(index, response_id, val) {
            let selectMultiple = this.$store.state.currentLesson.lesson.selectMultiple[index].response;
            this.validateResponse(selectMultiple, index, val);

            this.response[index] = { response_id, val };
        },
        validateResponse(selectMultiple, index, val) {
            if (this.attempts[index] !== undefined) {
                this.attempts[index] = this.attempts[index] + 1;
            } else {
                this.attempts[index] = 1;
            }

            if (selectMultiple.response_type_id == 1) {
                if (val == selectMultiple.option_a) {
                    this.$notify({
                        group: 'foo',
                        title: 'Exito',
                        text: 'Respuesta excitosa',
                        type: 'success'
                    });
                    this.hits(index, 1);
                } else {
                    this.$notify({
                        group: 'foo',
                        title: 'Error',
                        text: 'Respuesta incorrecta',
                        type: 'danger',
                    });
                    this.hits(index, 0);
                }

            } else if (selectMultiple.response_type_id == 2) {
                if (val == selectMultiple.option_b) {
                    this.$notify({
                        group: 'foo',
                        title: 'Exito',
                        text: 'Respuesta excitosa',
                        type: 'success'
                    });
                    this.hits(index, 1);

                } else {
                    this.$notify({
                        group: 'foo',
                        title: 'Error',
                        text: 'Respuesta incorrecta',
                        type: 'danger',
                    });
                    this.hits(index, 0);
                }
            } else if (selectMultiple.response_type_id == 3) {
                if (val == selectMultiple.option_c) {
                    this.$notify({
                        group: 'foo',
                        title: 'Exito',
                        text: 'Respuesta excitosa',
                        type: 'success'
                    });
                    this.hits(index, 1);
                } else {
                    this.$notify({
                        group: 'foo',
                        title: 'Error',
                        text: 'Respuesta incorrecta',
                        type: 'danger',
                    });
                    this.hits(index, 0);
                }
            } else if (selectMultiple.response_type_id == 4) {
                if (val == selectMultiple.option_d) {
                    this.$notify({
                        group: 'foo',
                        title: 'Exito',
                        text: 'Respuesta excitosa',
                        type: 'success'
                    });
                    this.hits(index, 1);
                } else {
                    this.$notify({
                        group: 'foo',
                        title: 'Error',
                        text: 'Respuesta incorrecta',
                        type: 'danger',
                    });
                    this.hits(index, 1);
                }
            }
        },
        hits(index, val) {
            this.hit[index] = val;
        },
        loadResponse() {
            let status_lesson_id = this.$store.state.currentLesson.enlist.status_lesson_id;
            let enlist_id = this.$store.state.currentLesson.enlist.id;

            if (status_lesson_id == 2) {
                this.$store.commit('setIsDisabledButtonNext', true);
            } else {
                axios.get(`${window.location.origin}/api/lesson/get/response/multiple/${enlist_id}`)
                    .then((response) => {
                        for (let i in response.data) {
                            let response_id = response.data[i][0].response_id;
                            let val = response.data[i][0].selected_option;
                            this.response[i] = { response_id, val };
                            if (response.data[i][2] != null) {
                                this.hit[i] = response.data[i][2].quantity;
                            } else {
                                this.hit[i] = 0;
                            }

                            if (response.data[i][1] != null) {
                                this.attempts[i] = response.data[i][1].quantity;
                            } else {
                                this.attempts[i] = 0;
                            }

                        }
                        /*  = response.data.forEach(($item) => {
                            console.log($item);
                        }); */
                        this.$store.commit('setIsDisabledButtonNext', false);
                    })
            }
        }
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
