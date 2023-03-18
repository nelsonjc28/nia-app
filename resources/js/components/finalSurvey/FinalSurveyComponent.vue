<template>
    <div id=" question_block" class="question-block">
        <div class="question" id="question-div">
            <label class="form-control-label h4">Encuesta final de curso</label>
            <div class="content-description-class"></div>
            <br />

            <div class="col-md-12 d-flex justify-content-center">
                <div class="row">
                    <div class="col-md-12 mb-4">
                        <div class="row">
                            <div class="col-12">
                                <p class="h5">
                                    ¿Qué fue lo que más te gusto del curso?
                                </p>
                            </div>
                            <div class="col-12">
                                <textarea
                                    class="form-control"
                                    required
                                    placeholder="Escribe tu respuesta"
                                    v-model="finalSurvey.q1"
                                    name="q1"
                                    cols="3"
                                    rows="3"
                                ></textarea>
                            </div>
                        </div>
                    </div>
                    <hr />

                    <div class="col-md-12 mt-2 mb-4">
                        <div class="row">
                            <div class="col-12 col-md-12">
                                <p class="h5">
                                    Califica el curso por su valor y utilidad.
                                </p>
                            </div>
                            <div class="col-12 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    v-model="finalSurvey.q2"
                                    name="q2"
                                    id="q24"
                                    value="4"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q24"
                                    >Mejor de lo esperado</label
                                >
                            </div>
                            <div class="col-12 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    v-model="finalSurvey.q2"
                                    name="q2"
                                    id="q23"
                                    value="3"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q23"
                                    >Muy bueno</label
                                >
                            </div>
                            <div class="col-12 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q2"
                                    v-model="finalSurvey.q2"
                                    id="q22"
                                    value="2"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q22"
                                >
                                    Bueno</label
                                >
                            </div>
                            <div class="col-12 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q2"
                                    v-model="finalSurvey.q2"
                                    id="q21"
                                    value="1"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q21"
                                    >No me gustó</label
                                >
                            </div>
                        </div>
                    </div>
                    <hr />

                    <div class="col-md-12 mt-2 mb-4">
                        <div class="row">
                            <div class="col-12 col-md-12">
                                <p class="h5">
                                    ¿Sientes que puedes aplicar el curso a tu
                                    puesto y a tu vida? Explica tu respuesta
                                </p>
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q3"
                                    v-model="finalSurvey.q3"
                                    id="q34"
                                    value="4"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q34"
                                    >Si mucho</label
                                >
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q3"
                                    v-model="finalSurvey.q3"
                                    id="q33"
                                    value="3"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q33"
                                >
                                    Algunas cosas</label
                                >
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q3"
                                    v-model="finalSurvey.q3"
                                    id="q32"
                                    value="2"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q32"
                                >
                                    Muy pocas cosas</label
                                >
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q3"
                                    v-model="finalSurvey.q3"
                                    id="q31"
                                    value="1"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q31"
                                >
                                    No</label
                                >
                            </div>
                            <div class="col-12">
                                <textarea
                                    class="form-control"
                                    required
                                    placeholder="Escribe tu respuesta"
                                    name="q3_explanation"
                                    v-model="finalSurvey.q3_explanation"
                                    cols="3"
                                    rows="3"
                                ></textarea>
                            </div>
                        </div>
                    </div>
                    <hr />
                    <div class="col-md-12 mt-2 mb-4">
                        <div class="row">
                            <div class="col-12 col-md-12">
                                <p class="h5">
                                    ¿Se te hizo práctico realizar el curso en
                                    línea? Explica tu respuesta
                                </p>
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q4"
                                    v-model="finalSurvey.q4"
                                    id="q42"
                                    value="2"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q42"
                                    >Si</label
                                >
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q4"
                                    v-model="finalSurvey.q4"
                                    id="q41"
                                    value="1"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q41"
                                >
                                    No</label
                                >
                            </div>
                            <div class="col-12">
                                <textarea
                                    class="form-control"
                                    required
                                    placeholder="Escribe tu respuesta"
                                    name="q4_explanation"
                                    v-model="finalSurvey.q4_explanation"
                                    cols="3"
                                    rows="3"
                                ></textarea>
                            </div>
                        </div>
                    </div>
                    <hr />
                    <div class="col-md-12 mt-2 mb-4">
                        <div class="row">
                            <div class="col-12 col-md-12">
                                <p class="h5">
                                    Califica la longitud del curso. Explica tu
                                    respuesta
                                </p>
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q5"
                                    v-model="finalSurvey.q5"
                                    id="q54"
                                    value="4"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q54"
                                    >Mejor de lo esperado</label
                                >
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q5"
                                    v-model="finalSurvey.q5"
                                    id="q53"
                                    value="3"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q53"
                                    >Muy bien</label
                                >
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q5"
                                    v-model="finalSurvey.q5"
                                    id="q52"
                                    value="2"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q52"
                                    >Bien</label
                                >
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q5"
                                    v-model="finalSurvey.q5"
                                    id="q51"
                                    value="1"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q51"
                                    >Muy largo</label
                                >
                            </div>
                            <div class="col-12">
                                <textarea class="form-control" required
                                name="q5_explanation"
                                v-model="finalSurvey.q5_explanation" cols="3"
                                rows="3"
                            </div>
                        </div>
                    </div>
                    <hr />
                    <div class="col-md-12 mt-2 mb-4">
                        <div class="row">
                            <div class="col-12 col-md-12">
                                <p class="h5">
                                    Califica las referencias y los datos del
                                    curso. Explica tu respuesta.
                                </p>
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q6"
                                    v-model="finalSurvey.q6"
                                    id="q64"
                                    value="4"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q64"
                                    >Mejor de lo esperado</label
                                >
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q6"
                                    v-model="finalSurvey.q6"
                                    id="q63"
                                    value="3"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q63"
                                    >Muy bueno</label
                                >
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q6"
                                    v-model="finalSurvey.q6"
                                    id="q62"
                                    value="2"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q62"
                                    >Bueno</label
                                >
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q6"
                                    v-model="finalSurvey.q6"
                                    id="q61"
                                    value="1"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q61"
                                    >No me gustó</label
                                >
                            </div>
                            <div class="col-12">
                                <textarea
                                    class="form-control"
                                    required
                                    placeholder="Escribe tu respuesta"
                                    name="q6_explanation"
                                    v-model="finalSurvey.q6_explanation"
                                    cols="3"
                                    rows="3"
                                ></textarea>
                            </div>
                        </div>
                    </div>
                    <hr />
                    <div class="col-md-12 mt-2 mb-4">
                        <div class="row">
                            <div class="col-12 col-md-12">
                                <p class="h5">
                                    ¿Los ensayos te hicieron reflexionar y te
                                    ayudaron a retener y aplicar el
                                    conocimiento? Explica tu respuesta.
                                </p>
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q7"
                                    v-model="finalSurvey.q7"
                                    id="q74"
                                    value="4"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q74"
                                    >Si</label
                                >
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q7"
                                    v-model="finalSurvey.q7"
                                    id="q73"
                                    value="3"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q73"
                                >
                                    En su mayoría</label
                                >
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q7"
                                    v-model="finalSurvey.q7"
                                    id="q72"
                                    value="2"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q72"
                                    >Algunos</label
                                >
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q7"
                                    v-model="finalSurvey.q7"
                                    id="q71"
                                    value="1"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q71"
                                    >No
                                </label>
                            </div>
                            <div class="col">
                                <textarea
                                    class="form-control"
                                    required
                                    placeholder="Escribe tu respuesta"
                                    name="q7_explanation"
                                    v-model="finalSurvey.q7_explanation"
                                    cols="3"
                                    rows="3"
                                ></textarea>
                            </div>
                        </div>
                    </div>
                    <hr />

                    <div class="col-md-12 mt-2 mb-4">
                        <div class="row">
                            <div class="col-12 col-md-12">
                                <p class="h5">
                                    ¿Los demos te ayudaron a comprender mejor
                                    los conceptos y a aplicarlos a tu puesto?
                                    Explica tu respuesta.
                                </p>
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q8"
                                    v-model="finalSurvey.q8"
                                    id="q84"
                                    value="4"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q84"
                                    >Si</label
                                >
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q8"
                                    v-model="finalSurvey.q8"
                                    id="q83"
                                    value="3"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q83"
                                >
                                    En su mayoría</label
                                >
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q8"
                                    v-model="finalSurvey.q8"
                                    id="q82"
                                    value="2"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q82"
                                    >Algunos</label
                                >
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q8"
                                    v-model="finalSurvey.q8"
                                    id="q81"
                                    value="1"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q81"
                                    >No
                                </label>
                            </div>
                            <textarea
                                class="form-control"
                                required
                                name="q8_explanation"
                                v-model="finalSurvey.q8_explanation"
                                cols="3"
                                rows="3"
                            ></textarea>
                        </div>
                    </div>
                    <hr />
                    <div class="col-md-12 mt-2 mb-4">
                        <div class="row">
                            <div class="col-12 col-md-12">
                                <p class="h5">
                                    ¿Los ejercicios prácticos presenciales te
                                    ayudaron a aplicar los escenarios en tu
                                    puesto y en tu vida? Explica tu respuesta.
                                </p>
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q9"
                                    v-model="finalSurvey.q9"
                                    id="q94"
                                    value="4"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q94"
                                    >Si</label
                                >
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q9"
                                    v-model="finalSurvey.q9"
                                    id="q93"
                                    value="3"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q93"
                                >
                                    En su mayoría</label
                                >
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q9"
                                    v-model="finalSurvey.q9"
                                    id="q92"
                                    value="2"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q92"
                                    >Algunos</label
                                >
                            </div>
                            <div class="col-3 col-md-3">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="q9"
                                    v-model="finalSurvey.q9"
                                    id="q91"
                                    value="1"
                                    required
                                />
                                <label
                                    class="btn btn-outline-primary w-100"
                                    for="q91"
                                    >No
                                </label>
                            </div>
                            <div class="col-12">
                                <textarea
                                    class="form-control"
                                    required
                                    placeholder="Escribe tu respuesta"
                                    name="q9_explanation"
                                    v-model="finalSurvey.q9_explanation"
                                    cols="3"
                                    rows="3"
                                ></textarea>
                            </div>
                        </div>
                    </div>
                    <hr />
                    <div class="col-md-12 mt-2 mb-4">
                        <div class="row">
                            <div class="col-12 col-md-12">
                                <p class="h5">
                                    10. ¿Qué mejorarías del curso? Se detallado.
                                    De esta forma nos ayudas a que el resto del
                                    personal se beneficie de los cambios
                                    realizados.
                                </p>
                            </div>
                            <div class="col-12 col-md-12">
                                <textarea
                                    class="form-control"
                                    name="q10"
                                    placeholder="Escribe tu respuesta"
                                    v-model="finalSurvey.q10"
                                    cols="3"
                                    rows="3"
                                    required
                                ></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12 d-flex justify-content-center">
            <button
                type="submit"
                class="btn btn-md btn-primary"
                @click="savefinalSurvey()"
            >
                Enviar encuesta
            </button>
        </div>
    </div>
</template>

<script>
import { mapMutations, mapState } from "vuex";
export default {
    data() {
        return {
            finalSurvey: {
                q1: null,
                q2: null,
                q3: null,
                q3_explanation: null,
                q4: null,
                q4_explanation: null,
                q5: null,
                q5_explanation: null,
                q6: null,
                q6_explanation: null,
                q7: null,
                q7_explanation: null,
                q8: null,
                q8_explanation: null,
                q9: null,
                q9_explanation: null,
                q10: null,
            },
        };
    },
    mounted() {},
    methods: {
        ...mapMutations(["setCurrentLessons"]),
        savefinalSurvey() {
            if (
                this.finalSurvey.q1 != null &&
                this.finalSurvey.q2 != null &&
                this.finalSurvey.q3 != null &&
                this.finalSurvey.q3_explanation != null &&
                this.finalSurvey.q4 != null &&
                this.finalSurvey.q4_explanation != null &&
                this.finalSurvey.q5 != null &&
                this.finalSurvey.q5_explanation != null &&
                this.finalSurvey.q6 != null &&
                this.finalSurvey.q6_explanation != null &&
                this.finalSurvey.q7 != null &&
                this.finalSurvey.q7_explanation != null &&
                this.finalSurvey.q8 != null &&
                this.finalSurvey.q8_explanation != null &&
                this.finalSurvey.q9 != null &&
                this.finalSurvey.q9_explanation != null &&
                this.finalSurvey.q10 != null
            ) {
                this.$store.dispatch("saveFinalSurvey", {
                    response: this.finalSurvey,
                    toast: this.$toastr,
                });
            } else {
                this.$toastr.e("Debe responder a la actividad");
            }
        },
    },
    computed: {
        ...mapState(["enlist_id", "currentLesson"]),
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
