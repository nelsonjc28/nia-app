<template>
    <div class="row">
        <div class="col-md-12">
            <QuillEditor v-model:content="response" contentType="html" theme="snow" class="mt-3 col-md-12" />
        </div>
        <div class="d-flex justify-content-center">
            <button class="btn btn-primary mt-3" @click="saveTest">Guardar</button>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { useToast } from 'vue-toastification';
import { useLessonStore } from '../../../store/store';
import { QuillEditor } from '@vueup/vue-quill';
import '@vueup/vue-quill/dist/vue-quill.snow.css';

const store = useLessonStore();
const toast = useToast();
const response = ref('');

const saveTest = async () => {
    if (response.value.length > 0) {
        await store.saveTest({ response: response.value, toast });
    } else {
        toast.error('Debe responder a la actividad');
    }
};

const loadResponse = async () => {
    const status_lesson_id = store.currentLesson.enlist.status_lesson_id;
    const enlist_id = store.currentLesson.enlist.id;
    
    if (status_lesson_id == 2) {
        store.setIsDisabledButtonNext(true);
    } else {
        try {
            const res = await axios.get(`${window.location.origin}/api/resource/lesson/get/response/test/${enlist_id}`);
            response.value = res.data.response_decode;
            store.setIsDisabledButtonNext(false);
        } catch (error) {
            console.error('Error loading response:', error);
        }
    }
};

onMounted(() => {
    loadResponse();
});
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