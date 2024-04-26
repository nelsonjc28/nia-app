<template>
    <div class="row">
        <div class="col-md-12 d-flex justify-content-center mt-4">
            <div class="col-md-9">
                <!-- Title -->
                <div class="mb-3">
                    <label for="formFile" class="form-label">Archivo adjunto</label>
                    <input class="form-control" type="file" id="formFile" ref="uploadFile" @change="uploadFile">
                </div>
            </div>
            <div class="col-md-1" v-if="isUpploadFile">
                <a :href="uploadedFileUrl" class="btn btn-success next-btn mb-0" style="margin: 30px;"><i
                        class="fas fa-download"></i></a>
            </div>

        </div>
        <div class="d-flex justify-content-center row">
            <div class="col-md-2 me-4">
                <button class="btn btn-primary mt-3" @click="submitFile()"
                    :disabled="currentLesson.enlist.status_lesson_id == 3 || currentLesson.enlist.status_lesson_id == 2 || currentLesson.enlist.status_lesson_id == 4 ? false : true">Guardar</button>

            </div>
            <div class="col-md-2">
                <button class="btn btn-success mt-3" @click="sendFile()"
                    :disabled="currentLesson.enlist.status_lesson_id == 3 || currentLesson.enlist.status_lesson_id == 2 || currentLesson.enlist.status_lesson_id == 4 ? false : true">Enviar</button>
            </div>

        </div>
        <!-- <div class="d-flex justify-content-center">
            <button class="btn btn-primary mt-3" @click="submitFile()">Guardar</button>

        </div> -->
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
            file: [],
            isUpploadFile: false,
            uploadedFileUrl: '',
            attempts: [],
            hit: [],
        };
    },
    mounted() {
        this.loadResponse();
        this.loadFile();
    },
    methods: {
        ...mapMutations(["setCurrentLessons"]),
        uploadFile() {
            this.file = this.$refs.uploadFile.files[0];
        },
        submitFile() {
            const formData = new FormData();
            if (this.file.length == 0) {
                this.$notify({
                    group: "foo",
                    title: "Error!",
                    text: "Debes adjuntar un archivo dentro del campo",
                    type: "error",
                });
            } else {
                formData.append('file', this.file);
                this.$store.dispatch('submitFile', {
                    file: formData,
                    toast: this.$notify
                });
            }

        },
        sendFile() {
            const formData = new FormData();
            if (this.file.length == 0 && this.uploadedFileUrl == '') {
                this.$notify({
                    group: "foo",
                    title: "Error!",
                    text: "Debes adjuntar un archivo dentro del campo",
                    type: "error",
                });
            } else {
                formData.append('file', this.file);
                this.$store.dispatch('sendFile', {
                    file: formData,
                    toast: this.$notify
                });
            }
        },
        loadResponse() {
            let status_lesson_id = this.$store.state.currentLesson.enlist.status_lesson_id;
            let enlist_id = this.$store.state.currentLesson.enlist.id;

            if (status_lesson_id == 2) {
                this.$store.commit('setIsDisabledButtonNext', true);
            } else {
                this.$store.commit('setIsDisabledButtonNext', false);
            }
        },
        loadFile() {
            let enlist_id = this.$store.state.currentLesson.enlist.id;

            axios.get(`${window.location.origin}/api/lesson/get/response/file/${enlist_id}`)
                .then((response) => {
                    if (response.data.hasOwnProperty('url')) {
                        this.uploadedFileUrl = window.location.origin + '/download/activity/file/' + enlist_id;
                        this.isUpploadFile = true;
                    }

                })

            /* if (status_lesson_id == 2) {
                this.$store.commit('setIsDisabledButtonNext', true);
            } else {
                this.$store.commit('setIsDisabledButtonNext', false);
            } */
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