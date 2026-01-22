<template>
    <div class="row">
        <div class="col-md-12">
            <QuillEditor v-model:content="response" contentType="html" theme="snow" class="mt-3 col-md-12" />
        </div>
        <div class="d-flex justify-content-center">
            <button class="btn btn-primary mt-3" disabled>Guardar</button>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { QuillEditor } from '@vueup/vue-quill';
import '@vueup/vue-quill/dist/vue-quill.snow.css';

const response = ref('');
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