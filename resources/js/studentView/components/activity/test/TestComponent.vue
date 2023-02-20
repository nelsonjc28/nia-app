<template>
    <div class="row">
        <div class="col-md-12">
            <editor-component v-model="response" class="mt-3 col-md-12"></editor-component>
        </div>
        <div class="d-flex justify-content-center">
            <button class="btn btn-primary mt-3" @click="saveTest()" disabled
                >Guardar</button>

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
            response: ''
        };
    },
    mounted() {
        this.loadResponse()
    },
    methods: {
        ...mapMutations(["setCurrentLessons"]),
        saveTest() {
            if (this.response.length > 0) {
                this.$store.dispatch('saveTest', { response: this.response, toast: this.$toastr });
            } else {
                this.$toastr.e("Debe responder a la actividad");
            }
        },
        loadResponse() {
           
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