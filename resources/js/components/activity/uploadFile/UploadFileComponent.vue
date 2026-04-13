<template>
    <div class="row">
        <div class="col-md-12 d-flex justify-content-center mt-4">
            <div class="col-md-9">
                <div class="mb-3">
                    <label for="formFile" class="form-label">Archivo adjunto</label>
                    <input class="form-control" type="file" id="formFile" ref="uploadFileRef" @change="handleFileUpload">
                </div>
            </div>
            <div class="col-md-1" v-if="isUploadedFile">
                <a :href="uploadedFileUrl" class="btn btn-success next-btn mb-0" style="margin: 30px;">
                    <i class="fas fa-download"></i>
                </a>
            </div>
        </div>
        <div class="d-flex justify-content-center row">
            <div class="col-md-2 me-4">
                <button 
                    class="btn btn-primary mt-3" 
                    @click="submitFile"
                    :disabled="![2, 3, 4].includes(store.currentLesson.enlist.status_lesson_id)"
                >
                    Guardar
                </button>
            </div>
            <div class="col-md-2">
                <button 
                    class="btn btn-success mt-3" 
                    @click="sendFile"
                    :disabled="![2, 3, 4].includes(store.currentLesson.enlist.status_lesson_id)"
                >
                    Enviar
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import { useLessonStore } from '../../../store/store';
import { useToast } from 'vue-toastification';
import axios from 'axios';

const store = useLessonStore();
const toast = useToast();
const file = ref(null);
const isUploadedFile = ref(false);
const uploadedFileUrl = ref('');
const uploadFileRef = ref(null);

const enlistLessonId = () =>
    store.enlist_lesson_id ||
    store.currentLesson?.lesson?.lessonContent?.enlist_lesson_id ||
    store.currentLesson?.enlist?.id;

const handleFileUpload = () => {
    file.value = uploadFileRef.value.files[0];
};

const submitFile = async () => {
    if (!file.value) {
        toast.error('Debes adjuntar un archivo dentro del campo');
        return;
    }
    
    const formData = new FormData();
    formData.append('file', file.value);
    await store.submitFile(formData, toast);
    await loadFile();
};

const sendFile = async () => {
    if (!file.value && uploadedFileUrl.value === '') {
        toast.error('Debes adjuntar un archivo dentro del campo');
        return;
    }
    
    const formData = new FormData();
    formData.append('file', file.value);
    await store.sendFile(formData, toast);
    await loadFile();
};

const loadResponse = () => {
    const status_lesson_id = store.currentLesson.enlist.status_lesson_id;
    
    if (status_lesson_id == 2) {
        store.setIsDisabledButtonNext(true);
    } else {
        store.setIsDisabledButtonNext(false);
    }
};

const loadFile = async () => {
    const id = enlistLessonId();
    if (!id) {
        return;
    }
    try {
        const response = await axios.get(
            `${window.location.origin}/api/lesson/get/response/file/${id}`
        );
        if (response.data && Object.prototype.hasOwnProperty.call(response.data, 'id')) {
            uploadedFileUrl.value =
                window.location.origin + '/download/activity/file/' + id + '/direct';
            isUploadedFile.value = true;
        } else {
            isUploadedFile.value = false;
            uploadedFileUrl.value = '';
        }
    } catch {
        isUploadedFile.value = false;
        uploadedFileUrl.value = '';
    }
};

onMounted(() => {
    loadResponse();
    loadFile();
});

watch(
    () => store.currentLesson?.enlist?.id,
    (id) => {
        if (id) {
            loadFile();
        }
    }
);

watch(
    () => store.currentLesson?.enlist?.status_lesson_id,
    () => {
        if (enlistLessonId()) {
            loadFile();
        }
    }
);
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