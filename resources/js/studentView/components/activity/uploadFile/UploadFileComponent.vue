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
        </div>
        <div class="d-flex justify-content-center">
            <button class="btn btn-primary mt-3" @click="submitFile()" disabled>Guardar</button>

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
            file: [],
            attempts: [],
            hit: [],
        };
    },
    mounted() {
        this.loadResponse();
    },
    methods: {
        ...mapMutations(["setCurrentLessons"]),
        uploadFile() {
            this.file = this.$refs.uploadFile.files[0];
        },
        submitFile() {
            const formData = new FormData();
            formData.append('file', this.file);
            this.$store.dispatch('submitFile', {
                file: formData,
                toast: this.$toastr
            });
        },

        loadResponse() {
           /*  let status_lesson_id = this.$store.state.currentLesson.enlist.status_lesson_id;
            let enlist_id = this.$store.state.currentLesson.enlist.id;

            if (status_lesson_id == 2) {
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