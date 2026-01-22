<template>
    <div class="row">
        <div class="col-md-12 d-flex justify-content-center mt-4"
            v-for="(selectMultiple, index) in store.currentLesson.lesson.selectMultiple" :key="index">
            <div class="col-md-9">
                <h5 class="mb-3">{{ selectMultiple.response.question }}</h5>

                <div class="row">
                    <div class="col-12 col-sm-6">
                        <input type="radio" class="btn-check" :name="'ques' + index" :id="'option1' + index" 
                            :checked="selectMultiple.responseActivity ? (selectMultiple.response.option_a == selectMultiple.responseActivity.selected_option) : false">
                        <label class="btn btn-outline-primary w-100" :for="'option1' + index"
                            @click="selectOption(index, selectMultiple.response.id, selectMultiple.response.option_a)">
                            {{ selectMultiple.response.option_a }}
                        </label>
                    </div>
                    <div class="col-12 col-sm-6">
                        <input type="radio" class="btn-check" :name="'ques' + index" :id="'option2' + index" 
                            :checked="selectMultiple.responseActivity ? (selectMultiple.response.option_b == selectMultiple.responseActivity.selected_option) : false">
                        <label class="btn btn-outline-primary w-100" :for="'option2' + index"
                            @click="selectOption(index, selectMultiple.response.id, selectMultiple.response.option_b)">
                            {{ selectMultiple.response.option_b }}
                        </label>
                    </div>
                    <div class="col-12 col-sm-6">
                        <input type="radio" class="btn-check" :name="'ques' + index" :id="'option3' + index" 
                            :checked="selectMultiple.responseActivity ? (selectMultiple.response.option_c == selectMultiple.responseActivity.selected_option) : false">
                        <label class="btn btn-outline-primary w-100" :for="'option3' + index"
                            @click="selectOption(index, selectMultiple.response.id, selectMultiple.response.option_c)">
                            {{ selectMultiple.response.option_c }}
                        </label>
                    </div>
                    <div class="col-12 col-sm-6">
                        <input type="radio" class="btn-check" :name="'ques' + index" :id="'option4' + index" 
                            :checked="selectMultiple.responseActivity ? (selectMultiple.response.option_d == selectMultiple.responseActivity.selected_option) : false">
                        <label class="btn btn-outline-primary w-100" :for="'option4' + index"
                            @click="selectOption(index, selectMultiple.response.id, selectMultiple.response.option_d)">
                            {{ selectMultiple.response.option_d }}
                        </label>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-center">
            <button class="btn btn-primary mt-3" @click="saveMultiple">Guardar</button>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { useToast } from 'vue-toastification';
import { useLessonStore } from '../../../store/store';

const store = useLessonStore();
const toast = useToast();
const response = ref([]);
const attempts = ref([]);
const hit = ref([]);

const saveMultiple = async () => {
    const selectMultiple = store.currentLesson.lesson.selectMultiple;
    if (response.value.length > 0 && selectMultiple.length == response.value.length) {
        await store.saveMultiple({
            response: { response: response.value, attempts: attempts.value, hits: hit.value },
            toast
        });
    } else {
        toast.error('Debe responder a la actividad');
    }
};

const selectOption = (index, response_id, val) => {
    const selectMultiple = store.currentLesson.lesson.selectMultiple[index].response;
    validateResponse(selectMultiple, index, val);
    response.value[index] = { response_id, val };
};

const validateResponse = (selectMultiple, index, val) => {
    if (attempts.value[index] !== undefined) {
        attempts.value[index] = attempts.value[index] + 1;
    } else {
        attempts.value[index] = 1;
    }

    const correctOptions = {
        1: selectMultiple.option_a,
        2: selectMultiple.option_b,
        3: selectMultiple.option_c,
        4: selectMultiple.option_d
    };

    if (val == correctOptions[selectMultiple.response_type_id]) {
        toast.success('Respuesta exitosa');
        hits(index, 1);
    } else {
        toast.error('Respuesta incorrecta');
        hits(index, 0);
    }
};

const hits = (index, val) => {
    hit.value[index] = val;
};

const loadResponse = async () => {
    const status_lesson_id = store.currentLesson.enlist.status_lesson_id;
    const enlist_id = store.currentLesson.enlist.id;

    if (status_lesson_id == 2) {
        store.setIsDisabledButtonNext(true);
    } else {
        try {
            const res = await axios.get(`${window.location.origin}/api/resource/lesson/get/response/multiple/${enlist_id}`);
            for (let i in res.data) {
                const response_id = res.data[i][0].response_id;
                const val = res.data[i][0].selected_option;
                response.value[i] = { response_id, val };
                hit.value[i] = res.data[i][2].quantity;
                attempts.value[i] = res.data[i][1].quantity;
            }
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
