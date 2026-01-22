<template>
    <div class="row">
        <div class="col-md-12 d-flex justify-content-center mt-4">
            <div class="col-md-9">
                <div class="mb-3">
                    <label for="formFile" class="form-label">Archivo adjunto</label>
                    <input class="form-control" type="file" id="formFile" ref="uploadFileInput" @change="handleFileUpload">
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-center">
            <button class="btn btn-primary mt-3" disabled>Guardar</button>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';

const file = ref(null);
const uploadFileInput = ref(null);

const handleFileUpload = () => {
    file.value = uploadFileInput.value.files[0];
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