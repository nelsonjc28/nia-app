import Vue from "vue";
import Vuex from "vuex";

Vue.use(Vuex);

const store = new Vuex.Store({
    state: {
        currentLesson: {
            enlist: "",
            lesson: {
                lessonContent: "",
                lessonResource: "",
                selectMultiple: null,
                lesson_type_id: 0,
                urlFile: null,
            },
        },
        certificate: {
            certificate: null,
            course: null,
            user: null,
            urlDownload: null,
        },
        isDisabledButtonNext: false,
        isLoading: false,
        position: null,
        last_position: null,
        menuLessons: [],
        progress: 0,
        chapter_id: "",
        enlist_lesson_id: document.getElementById("enlist_lesson_id").value,
        enlist_id: document.getElementById("enlist_id").value,
    },
    mutations: {
        setMenuLessons(state, menu) {
            state.menuLessons = [...menu];
        },
        setCurrentLesson(state, currentLesson) {
            state.position = currentLesson.lesson.lessonContent.position;
            state.currentLesson.enlist = currentLesson.enlist;
            state.currentLesson.lesson.lessonContent =
                currentLesson.lesson.lessonContent;
            state.currentLesson.lesson.lessonResource =
                currentLesson.lesson.lessonResource;
            if (currentLesson.lesson.selectMultiple) {
                state.currentLesson.lesson.selectMultiple =
                    currentLesson.lesson.selectMultiple;
            }

            let lesson_type_id = currentLesson.lesson.lesson_type_id;
            state.currentLesson.lesson.lesson_type_id = lesson_type_id;
            state.chapter_id = currentLesson.lesson.lessonContent.chapter_id;

            if (lesson_type_id == 4) {
                state.currentLesson.lesson.urlFile = `${window.location.origin}/courses/lessons/pdf/${currentLesson.lesson.lessonResource.url}`;
            } else if (lesson_type_id == 3) {
                state.currentLesson.lesson.urlFile = `${window.location.origin}/download/compressed/${currentLesson.lesson.lessonResource.url}`;
            } else if (lesson_type_id == 2) {
                state.currentLesson.lesson.urlFile = `${window.location.origin}/courses/lessons/image/${currentLesson.lesson.lessonResource.image}`;
            } else if (lesson_type_id == 1) {
                state.currentLesson.lesson.urlFile = `${window.location.origin}/courses/lessons/video/${currentLesson.lesson.lessonResource.url}`;
            } else {
                state.currentLesson.lesson.urlFile = null;
            }
        },
        setIsDisabledButtonNext(state, booleanVal) {
            //las lecciones con el tipo 1,2,4,6 no necesitan bloquear el paso a la siguiente porque estas no requieren subir info
            state.isDisabledButtonNext = booleanVal;
        },
        setLessonStatus(state, val) {
            state.currentLesson.enlist.status_lesson_id = val;
        },
        setLastLesson(state, val) {
            state.last_position = val;
        },
        setCertificate(state, certificate) {
            state.certificate.certificate = certificate.certificate || null;
            state.certificate.user = certificate.user || null;
            state.certificate.course = certificate.course || null;
            state.certificate.urlDownload = certificate.certificate ? 
                `${window.location.origin}/certificate/download/${this.state.enlist_id}` : null;
        },
        setClientProgress(state, progress) {
            state.progress = progress;
        },
        setIsLoading(state, booleanVal) {
            state.isLoading = booleanVal;
        },
        setEnlistLessonId(state) {
            state.enlist_lesson_id = null;
        },
    },
    actions: {
        definedEnlistId(context, enlist_id) {
            /*  context.commit('definedEnlistId', enlist_id) */
        },
        getMenuLessons(context) {
            axios
                .get(
                    `${window.location.origin}/api/menu/data/${this.state.enlist_id}`
                )
                .then(function (response) {
                    context.commit("setMenuLessons", response.data);
                });
        },
        getClientProgress(context) {
            axios
                .get(
                    `${window.location.origin}/api/menu/client/progress/${this.state.enlist_id}`
                )
                .then(function (response) {
                    context.commit("setClientProgress", response.data);
                });
        },
        getCurrentLessons({ context, commit }, nextPosition) {
            let url = "";
            if (this.state.enlist_lesson_id != null && nextPosition == null) {
                url = `${window.location.origin}/api/get/lesson/${this.state.enlist_id}/${this.state.enlist_lesson_id}`;
                commit("setEnlistLessonId");
            } else if (nextPosition != null) {
                url = `${window.location.origin}/api/get/lesson/${this.state.enlist_id}/0/${nextPosition}`;
            } else {
                url = `${window.location.origin}/api/get/lesson/${this.state.enlist_id}`;
            }
            axios.get(url).then(function (response) {
                commit("setCurrentLesson", response.data);
                let lesson_type_id = response.data.lesson.lesson_type_id;

                let booleanVal = true;
                if (
                    lesson_type_id == 1 ||
                    lesson_type_id == 2 ||
                    lesson_type_id == 3 ||
                    lesson_type_id == 4 ||
                    lesson_type_id == 6
                ) {
                    booleanVal = false;
                }

                commit("setIsDisabledButtonNext", booleanVal);
                commit("setIsLoading", false);
            });
        },

        getPreviousLesson({ context, commit }, position) {
            commit("setIsLoading", true);
            axios
                .get(
                    `${window.location.origin}/api/get/previous/lesson/${this.state.enlist_id}/${position}`
                )
                .then(function (response) {
                    commit("setCurrentLesson", response.data);
                    let lesson_type_id = response.data.lesson.lesson_type_id;
                    let booleanVal = true;
                    if (
                        lesson_type_id == 1 ||
                        lesson_type_id == 2 ||
                        lesson_type_id == 3 ||
                        lesson_type_id == 4 ||
                        lesson_type_id == 6
                    ) {
                        booleanVal = false;
                    }
                    commit("setIsDisabledButtonNext", booleanVal);
                    commit("setIsLoading", false);
                });
        },

        getLastLesson(context) {
            axios
                .get(
                    `${window.location.origin}/api/get/last/lesson/${this.state.enlist_id}`
                )
                .then(function (response) {
                    context.commit("setLastLesson", response.data);
                });
        },

        getCertificate(context) {
            axios
                .get(
                    `${window.location.origin}/api/get/certificate/${this.state.enlist_id}`
                )
                .then(function (response) {
                    context.commit("setCertificate", response.data);
                })
                .catch(function (error) {
                    console.error("Error al obtener el certificado:", error);
                    // Set null certificate data when error occurs
                    context.commit("setCertificate", {
                        certificate: null,
                        course: null,
                        user: null
                    });
                });
        },

        approvedLesson({ context, dispatch, commit }, toast) {
            this.commit("setIsLoading", true);
            let lesson_type_id =
                this.state.currentLesson.lesson.lessonContent.lesson_type_id;
            let currentPosition =
                this.state.currentLesson.lesson.lessonContent.position + 1;
            let last_position = this.state.last_position;

            axios
                .post(
                    `${window.location.origin}/api/activity/answer/approved/lesson/${this.state.currentLesson.enlist.id}`
                )
                .then(function (response) {
                    if (currentPosition != last_position) {
                        dispatch("getCurrentLessons", currentPosition);
                    }

                    dispatch("getClientProgress");
                    dispatch("getMenuLessons");

                    if (lesson_type_id != 4) {
                        toast({
                            group: "foo",
                            title: "Exito!",
                            text: "Clase aprobada",
                            type: "success",
                        });
                    } else {
                        toast({
                            group: "foo",
                            title: "Exito!",
                            text: "Realizado",
                            type: "info",
                        });
                    }
                });
        },

        saveTest({ context, dispatch, commit }, responseActivity) {
            this.commit("setIsLoading", true);
            let currentPosition =
                this.state.currentLesson.lesson.lessonContent.position;
            axios
                .post(
                    `${window.location.origin}/api/activity/answer/save/test/${this.state.currentLesson.enlist.id}`,
                    { response: responseActivity.response }
                )
                .then(function (response) {
                    responseActivity.toast({
                        group: "foo",
                        title: "Exito!",
                        text: "La clase se a guardado",
                        type: "info",
                    });
                    dispatch("getCurrentLessons", currentPosition);
                    dispatch("getMenuLessons");
                    commit("setIsLoading", false);
                });
        },

        send({ context, dispatch, commit }, responseActivity) {
            this.commit("setIsLoading", true);
            let currentPosition =
                this.state.currentLesson.lesson.lessonContent.position + 1;
            let last_position = this.state.last_position;

            axios
                .post(
                    `${window.location.origin}/api/activity/answer/send/${this.state.currentLesson.enlist.id}`,
                    { response: responseActivity.response }
                )
                .then(function (response) {
                    responseActivity.toast({
                        group: "foo",
                        title: "Exito!",
                        text: "La clase se encuentra en revision",
                        type: "info",
                    });

                    if (currentPosition != last_position) {
                        dispatch("getCurrentLessons", currentPosition);
                    } else {
                        commit(
                            "setLessonStatus",
                            response.data.status_lesson_id
                        );
                    }
                    dispatch("getMenuLessons");
                    commit("setIsLoading", false);
                });
        },

        saveMultiple({ context, dispatch, commit }, responseActivity) {
            this.commit("setIsLoading", true);
            let currentPosition =
                this.state.currentLesson.lesson.lessonContent.position + 1;
            let last_position = this.state.last_position;

            axios
                .post(
                    `${window.location.origin}/api/activity/answer/save/multiple/${this.state.currentLesson.enlist.id}`,
                    { response: responseActivity.response }
                )
                .then(function (response) {
                    responseActivity.toast({
                        group: "foo",
                        title: "Exito!",
                        text: "La clase se encuentra en revision",
                        type: "info",
                    });
                    if (currentPosition != last_position) {
                        dispatch("getCurrentLessons", currentPosition);
                    } else {
                        commit(
                            "setLessonStatus",
                            response.data.status_lesson_id
                        );
                    }
                    dispatch("getMenuLessons");
                    commit("setIsLoading", false);
                });
        },
        saveFinalSurvey({ context, dispatch, commit }, finalSurvey) {
            this.commit("setIsLoading", true);
            axios
                .post(
                    `${window.location.origin}/api/activity/answer/final/survey/${this.state.currentLesson.enlist.id}`,
                    { response: finalSurvey.response }
                )
                .then(function (response) {
                    finalSurvey.toast({
                        group: "foo",
                        title: "Exito!",
                        text: "Encuesta completada",
                        type: "info",
                    });
                    dispatch("getCurrentLessons");
                    dispatch("getMenuLessons");
                    commit("setIsLoading", false);
                });
        },
        submitFile({ context, dispatch, commit }, fileData) {
            this.commit("setIsLoading", true);
            let currentPosition =
                this.state.currentLesson.lesson.lessonContent.position;
            let last_position = this.state.last_position;

            axios
                .post(
                    `${window.location.origin}/api/activity/answer/save/file/${this.state.currentLesson.enlist.id}`,
                    fileData.file,
                    {
                        headers: {
                            "Content-Type": "multipart/form-data",
                            "X-CSRF-TOKEN": document
                                .querySelector('meta[name="csrf-token"]')
                                .getAttribute("content"),
                        },
                    }
                )
                .then((response) => {
                    fileData.toast({
                        group: "foo",
                        title: "Exito!",
                        text: "La clase se encuentra en revision",
                        type: "info",
                    });
                    if (currentPosition != last_position) {
                        dispatch("getCurrentLessons", currentPosition);
                    } else {
                        commit(
                            "setLessonStatus",
                            response.data.status_lesson_id
                        );
                    }
                    dispatch("getMenuLessons");
                    commit("setIsLoading", false);
                });
        },
        sendFile({ context, dispatch, commit }, fileData) {
            this.commit("setIsLoading", true);
            let currentPosition =
                this.state.currentLesson.lesson.lessonContent.position + 1;
            let last_position = this.state.last_position;

            axios
                .post(
                    `${window.location.origin}/api/activity/answer/send/file/${this.state.currentLesson.enlist.id}`,
                    fileData.file,
                    {
                        headers: {
                            "Content-Type": "multipart/form-data",
                            "X-CSRF-TOKEN": document
                                .querySelector('meta[name="csrf-token"]')
                                .getAttribute("content"),
                        },
                    }
                )
                .then((response) => {
                    fileData.toast({
                        group: "foo",
                        title: "Exito!",
                        text: "La clase se encuentra en revision",
                        type: "info",
                    });
                    if (currentPosition != last_position) {
                        dispatch("getCurrentLessons", currentPosition);
                    } else {
                        commit(
                            "setLessonStatus",
                            response.data.status_lesson_id
                        );
                    }
                    dispatch("getMenuLessons");
                    commit("setIsLoading", false);
                });
        },
        loadLesson(context, enlist_lesson_id) {
            context.commit("setIsLoading", true);
            axios
                .get(
                    `${window.location.origin}/api/load/lesson/${enlist_lesson_id}`
                )
                .then(function (response) {
                    context.commit("setCurrentLesson", response.data);
                    let lesson_type_id = response.data.lesson.lesson_type_id;
                    let booleanVal = true;
                    if (
                        lesson_type_id == 1 ||
                        lesson_type_id == 2 ||
                        lesson_type_id == 3 ||
                        lesson_type_id == 4 ||
                        lesson_type_id == 6
                    ) {
                        booleanVal = false;
                    }
                    context.commit("setIsLoading", false);
                    context.commit("setIsDisabledButtonNext", booleanVal);
                });
        },
    },
});
export default store;
