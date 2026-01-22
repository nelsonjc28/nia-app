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
                        <label class="btn btn-outline-primary w-100" :for="'option1' + index">
                            {{ selectMultiple.response.option_a }}
                        </label>
                    </div>
                    <div class="col-12 col-sm-6">
                        <input type="radio" class="btn-check" :name="'ques' + index" :id="'option2' + index" 
                            :checked="selectMultiple.responseActivity ? (selectMultiple.response.option_b == selectMultiple.responseActivity.selected_option) : false">
                        <label class="btn btn-outline-primary w-100" :for="'option2' + index">
                            {{ selectMultiple.response.option_b }}
                        </label>
                    </div>
                    <div class="col-12 col-sm-6">
                        <input type="radio" class="btn-check" :name="'ques' + index" :id="'option3' + index" 
                            :checked="selectMultiple.responseActivity ? (selectMultiple.response.option_c == selectMultiple.responseActivity.selected_option) : false">
                        <label class="btn btn-outline-primary w-100" :for="'option3' + index">
                            {{ selectMultiple.response.option_c }}
                        </label>
                    </div>
                    <div class="col-12 col-sm-6">
                        <input type="radio" class="btn-check" :name="'ques' + index" :id="'option4' + index" 
                            :checked="selectMultiple.responseActivity ? (selectMultiple.response.option_d == selectMultiple.responseActivity.selected_option) : false">
                        <label class="btn btn-outline-primary w-100" :for="'option4' + index">
                            {{ selectMultiple.response.option_d }}
                        </label>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-center">
            <button class="btn btn-primary mt-3" disabled>Guardar</button>
        </div>
    </div>
</template>

<script setup>
import { useLessonStore } from '../../../store/store';

const store = useLessonStore();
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
