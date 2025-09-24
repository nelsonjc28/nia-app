import Vue from 'vue'
import Vuex from 'vuex';

Vue.use(Vuex)

const store = new Vuex.Store({
    state: {
        currentLesson: {
            enlist: '',
            lesson: {
                lessonContent: '',
                lessonResource: '',
                selectMultiple: null,
                lesson_type_id: 0,
                urlFile: null
            },
        },
        certificate: {
            certificate: null,
            course: null,
            user: null,
            urlDownload: null,
        },
        isDisabledNextButton: false,
        isLoading: false,
        position: null,
        last_position: null,
        menuLessons: [],
        progress: 0,
        chapter_id: '',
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
            state.currentLesson.lesson.lessonContent = currentLesson.lesson.lessonContent;
            state.currentLesson.lesson.lessonResource = currentLesson.lesson.lessonResource;
            if (currentLesson.lesson.selectMultiple) {
                state.currentLesson.lesson.selectMultiple = currentLesson.lesson.selectMultiple;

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
        setLastLesson(state, val) {
            state.last_position = val;
        },
        setCertificate(state, certificate) {
            state.certificate.certificate = certificate.certificate;
            state.certificate.user = certificate.user;
            state.certificate.course = certificate.course;
            state.certificate.urlDownload = `${window.location.origin}/certificate/download/${this.state.enlist_id}`;
        },
        setClientProgress(state, progress) {
            state.progress = progress;
        },
        setIsLoading(state, booleanVal) {
            state.isLoading = booleanVal;
        },
        setEnlistLessonId(state) {
            state.enlist_lesson_id = null;
        }

    },
    actions: {
        definedEnlistId(context, enlist_id) {
            /*  context.commit('definedEnlistId', enlist_id) */
        },
        getMenuLessons(context) {
            axios.get(`${window.location.origin}/api/menu/resource/data/${this.state.enlist_id}`)
                .then(function (response) {
                    context.commit('setMenuLessons', response.data)
                })
        },
        getClientProgress(context) {
            axios.get(`${window.location.origin}/api/menu/client/progress/resource/${this.state.enlist_id}`)
                .then(function (response) {
                    context.commit('setClientProgress', response.data)
                })
        },
        getCurrentLessons({ context, commit }, position) {
            let url = '';
            if (position) {
                url = `${window.location.origin}/api/get/resource/lesson/${this.state.enlist_id}/${position}`
                commit('setEnlistLessonId')
            } else {
                url = `${window.location.origin}/api/get/resource/lesson/${this.state.enlist_id}`
            }
            axios.get(url)
                .then(function (response) {
                    commit('setCurrentLesson', response.data)
                    let lesson_type_id = response.data.lesson.lesson_type_id;

                    let booleanVal = false;
                    if (lesson_type_id == 1 || lesson_type_id == 2 || lesson_type_id == 4 || lesson_type_id == 6) {
                        booleanVal = false;
                    }

                    commit('setIsDisabledButtonNext', booleanVal)
                })
        },

        getPreviousLesson({ context, commit }, position) {
            axios.get(`${window.location.origin}/api/get/resource/previous/lesson/${this.state.enlist_id}/${position}`)
                .then(function (response) {
                    commit('setCurrentLesson', response.data)
                })
        },

        getLastLesson(context) {
            axios.get(`${window.location.origin}/api/get/resource/last/lesson/${this.state.enlist_id}`)
                .then(function (response) {
                    context.commit('setLastLesson', response.data)
                })
        },

        getCertificate(context) {
            axios.get(`${window.location.origin}/api/get/certificate/${this.state.enlist_id}`)
                .then(function (response) {
                    context.commit('setCertificate', response.data)
                })
                .catch(function (error) {
                    console.error("Error al obtener el certificado:", error);
                    context.commit("setCertificate", {
                        certificate: null,
                        course: null,
                        user: null
                    });
                });
        },

        approvedLesson({ context, dispatch, commit }, toast) {

            this.commit('setIsLoading', true);
            let position = this.state.position;
            axios.post(`${window.location.origin}/api/resource/activity/answer/approved/lesson/${this.state.currentLesson.enlist.id}`)
                .then(function (response) {
                    dispatch('getCurrentLessons', position + 1);
                    dispatch('getClientProgress');
                    dispatch('getMenuLessons');
                    commit('setIsLoading', false);

                    toast.s("Exito!", "clase aprobada");
                })
        },

        saveTest({ context, dispatch, commit }, responseActivity) {
            this.commit('setIsLoading', true);
            axios.post(`${window.location.origin}/api/resource/activity/answer/save/test/${this.state.currentLesson.enlist.id}`, { response: responseActivity.response })
                .then(function (response) {
                    responseActivity.toast.i("Exito!", "La clase se encuentra en revision");
                    dispatch('getCurrentLessons');
                    dispatch('getMenuLessons');
                    commit('setIsLoading', false);

                })
        },

        saveMultiple({ context, dispatch, commit }, responseActivity) {
            this.commit('setIsLoading', true);
            axios.post(`${window.location.origin}/api/resource/activity/answer/save/multiple/${this.state.currentLesson.enlist.id}`, { response: responseActivity.response })
                .then(function (response) {
                    responseActivity.toast.i("Exito!", "La clase se encuentra en revision");
                    dispatch('getCurrentLessons');
                    dispatch('getMenuLessons');
                    commit('setIsLoading', false);

                })
        },
        saveFinalSurvey({ context, dispatch, commit }, finalSurvey) {
            this.commit('setIsLoading', true);
            axios.post(`${window.location.origin}/api/resource/activity/answer/final/survey/${this.state.currentLesson.enlist.id}`, { response: finalSurvey.response })
                .then(function (response) {
                    finalSurvey.toast.i("Exito!", "Encuesta completada");
                    dispatch('getCurrentLessons');
                    dispatch('getMenuLessons');
                    commit('setIsLoading', false);

                })
        },
        submitFile({ context, dispatch, commit }, fileData) {
            this.commit('setIsLoading', true);
            axios.post(`${window.location.origin}/api/resource/activity/answer/save/file/${this.state.currentLesson.enlist.id}`, fileData.file,
                {
                    headers:
                    {
                        'Content-Type': 'multipart/form-data',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),

                    }
                }).then((response) => {
                    fileData.toast.i("Exito!", "La clase se encuentra en revision");
                    dispatch('getCurrentLessons');
                    dispatch('getMenuLessons');
                    commit('setIsLoading', false);
                });
        },
        loadLesson(context, enlist_lesson_id) {
            axios.get(`${window.location.origin}/api/load/resource/lesson/${enlist_lesson_id}`)
                .then(function (response) {
                    context.commit('setCurrentLesson', response.data)
                })
        },
        IsDisabledButtonNext(state, booleanVal) {
            //las lecciones con el tipo 1,2,4,6 no necesitan bloquear el paso a la siguiente porque estas no requieren subir info
            state.isDisabledButtonNext = booleanVal;

        },
    }
})
export default store;
