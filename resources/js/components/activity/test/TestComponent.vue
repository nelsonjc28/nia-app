<template>
    <div class="row">
        <div class="col-md-12">
            <QuillEditor 
                v-model:content="response" 
                content-type="html"
                class="mt-3 col-md-12 bg-white"
                theme="snow"
            />
        </div>
        <div class="col-12 d-flex justify-content-center mt-5 pt-4">
            <button 
                class="btn btn-primary me-4" 
                @click="saveTest"
                :disabled="![2, 3, 4].includes(store.currentLesson.enlist.status_lesson_id)"
            >
                Guardar
            </button>
            <button 
                class="btn btn-success" 
                @click="send"
                :disabled="![2, 3, 4].includes(store.currentLesson.enlist.status_lesson_id)"
            >
                Enviar
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useLessonStore } from '../../../store/store';
import { useToast } from 'vue-toastification';
import { QuillEditor } from '@vueup/vue-quill';
import '@vueup/vue-quill/dist/vue-quill.snow.css';
import axios from 'axios';

const store = useLessonStore();
const toast = useToast();
const response = ref('');
const isSavedResponse = ref(false);

const saveTest = async () => {
    if (typeof response.value === 'string' && response.value.length > 0) {
        await store.saveTest(response.value, toast);
    } else {
        toast.error('Debe responder a la actividad');
    }
};

const send = async () => {
    if (typeof response.value === 'string' && response.value.length > 0) {
        await store.send(response.value, toast);
    } else {
        toast.error('Debe responder a la actividad');
    }
};

const loadResponse = async () => {
    const status_lesson_id = store.currentLesson.enlist.status_lesson_id;
    const enlist_id = store.currentLesson.enlist.id;
    
    if (status_lesson_id == 2) {
        store.setIsDisabledButtonNext(true);
    }
    
    const res = await axios.get(`${window.location.origin}/api/lesson/get/response/test/${enlist_id}`);
    response.value = res.data.response_decode || '';
    isSavedResponse.value = response.value !== '' && response.value !== null;
    
    if (status_lesson_id != 2) {
        store.setIsDisabledButtonNext(false);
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

.quill-editor {
    background-color: white;
}
</style>