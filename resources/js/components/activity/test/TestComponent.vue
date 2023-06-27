<template>
    <div class="row">
        <div class="col-md-12">
            <editor-component v-model="response" class="mt-3 col-md-12"></editor-component>
        </div>
        <div class="d-flex justify-content-center row">
            <div class="col-md-2 me-4">
                <button class="btn btn-primary mt-3" @click="saveTest()"
                    :disabled="currentLesson.enlist.status_lesson_id == 3 || currentLesson.enlist.status_lesson_id == 2 || currentLesson.enlist.status_lesson_id == 4 ? false : true">Guardar</button>

            </div>
            <div class="col-md-2">
                <button class="btn btn-success mt-3" @click="send()"
                    :disabled="currentLesson.enlist.status_lesson_id == 3 || currentLesson.enlist.status_lesson_id == 2 || currentLesson.enlist.status_lesson_id == 4 ? false : true">Enviar</button>
            </div>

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
            response: '',
            isSavedResponse: false
        };
    },
    mounted() {
        this.loadResponse()
    },
    methods: {
        ...mapMutations(["setCurrentLessons"]),
        saveTest() {
            if (typeof this.response === 'string') {
                if (this.response.length > 0) {
                    this.$store.dispatch('saveTest', { response: this.response, toast: this.$notify });
                } else {
                    this.$notify({
                        group: 'foo',
                        title: 'Error',
                        text: 'Debe responder a la actividad',
                        type: 'danger'
                    });
                }
            } else {
                this.$notify({
                    group: 'foo',
                    title: 'Error',
                    text: 'Debe responder a la actividad',
                    type: 'danger'
                });
            }
        },
        send() {
            if (typeof this.response === 'string') {
                if (this.response.length > 0) {
                    this.$store.dispatch('send', { response: this.response, toast: this.$notify });

                } else {
                    this.$notify({
                        group: 'foo',
                        title: 'Error',
                        text: 'Debe responder a la actividad',
                        type: 'danger'
                    });
                }
            } else {
                this.$notify({
                    group: 'foo',
                    title: 'Error',
                    text: 'Debe responder a la actividad',
                    type: 'danger'
                });
            }
        },
        loadResponse() {
            let status_lesson_id = this.$store.state.currentLesson.enlist.status_lesson_id;
            let enlist_id = this.$store.state.currentLesson.enlist.id;
            if (status_lesson_id == 2) {
                this.$store.commit('setIsDisabledButtonNext', true);
            }
            axios.get(`${window.location.origin}/api/lesson/get/response/test/${enlist_id}`)
                .then((response) => {

                    this.response = response.data.response_decode;
                    this.isSavedResponse = this.response != '' ? (this.response != null ? true : false) : false;
                    if (status_lesson_id != 2) {
                        this.$store.commit('setIsDisabledButtonNext', false);
                    }
                })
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

.quill-editor {
    background-color: white;
}
</style>