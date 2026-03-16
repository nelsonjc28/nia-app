import { defineStore } from 'pinia';
import axios from 'axios';

export const useLessonStore = defineStore('lesson', {
    state: () => ({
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
        enlist_lesson_id: document.getElementById("enlist_lesson_id")?.value || null,
        enlist_id: document.getElementById("enlist_id")?.value || null,
    }),

    actions: {
        setMenuLessons(menu) {
            this.menuLessons = [...menu];
        },

        setCurrentLesson(currentLesson) {
            this.position = currentLesson.lesson.lessonContent.position;
            this.currentLesson.enlist = currentLesson.enlist;
            this.currentLesson.lesson.lessonContent = currentLesson.lesson.lessonContent;
            this.currentLesson.lesson.lessonResource = currentLesson.lesson.lessonResource;
            
            if (currentLesson.lesson.selectMultiple) {
                this.currentLesson.lesson.selectMultiple = currentLesson.lesson.selectMultiple;
            }

            const lesson_type_id = currentLesson.lesson.lesson_type_id;
            this.currentLesson.lesson.lesson_type_id = lesson_type_id;
            this.chapter_id = currentLesson.lesson.lessonContent.chapter_id;

            const res = currentLesson.lesson.lessonResource;
            if (lesson_type_id == 4) {
                this.currentLesson.lesson.urlFile = res?.Full_url || `${window.location.origin}/courses/lessons/pdf/${res?.url || ''}`;
            } else if (lesson_type_id == 3) {
                this.currentLesson.lesson.urlFile = res?.url_full || `${window.location.origin}/download/compressed/${res?.url || ''}`;
            } else if (lesson_type_id == 2) {
                this.currentLesson.lesson.urlFile = res?.url || `${window.location.origin}/courses/lessons/image/${res?.image || ''}`;
            } else if (lesson_type_id == 1) {
                this.currentLesson.lesson.urlFile = res?.url_full || `${window.location.origin}/courses/lessons/video/${res?.url || ''}`;
            } else {
                this.currentLesson.lesson.urlFile = null;
            }
        },

        setIsDisabledButtonNext(booleanVal) {
            this.isDisabledButtonNext = booleanVal;
        },

        setLessonStatus(val) {
            this.currentLesson.enlist.status_lesson_id = val;
        },

        setLastLesson(val) {
            this.last_position = val;
        },

        setCertificate(certificate) {
            this.certificate.certificate = certificate.certificate || null;
            this.certificate.user = certificate.user || null;
            this.certificate.course = certificate.course || null;
            this.certificate.urlDownload = certificate.certificate 
                ? `${window.location.origin}/certificate/download/${this.enlist_id}` 
                : null;
        },

        setClientProgress(progress) {
            this.progress = progress;
        },

        setIsLoading(booleanVal) {
            this.isLoading = booleanVal;
        },

        clearEnlistLessonId() {
            this.enlist_lesson_id = null;
        },

        async getMenuLessons() {
            const response = await axios.get(
                `${window.location.origin}/api/menu/data/${this.enlist_id}`
            );
            this.setMenuLessons(response.data);
        },

        async getClientProgress() {
            const response = await axios.get(
                `${window.location.origin}/api/menu/client/progress/${this.enlist_id}`
            );
            this.setClientProgress(response.data);
        },

        async getCurrentLessons(nextPosition = null) {
            let url = "";
            if (this.enlist_lesson_id != null && nextPosition == null) {
                url = `${window.location.origin}/api/get/lesson/${this.enlist_id}/${this.enlist_lesson_id}`;
                this.clearEnlistLessonId();
            } else if (nextPosition != null) {
                url = `${window.location.origin}/api/get/lesson/${this.enlist_id}/0/${nextPosition}`;
            } else {
                url = `${window.location.origin}/api/get/lesson/${this.enlist_id}`;
            }
            
            const response = await axios.get(url);
            this.setCurrentLesson(response.data);
            const lesson_type_id = response.data.lesson.lesson_type_id;

            const booleanVal = ![1, 2, 3, 4, 6].includes(lesson_type_id);
            this.setIsDisabledButtonNext(booleanVal);
            this.setIsLoading(false);
        },

        async getPreviousLesson(position) {
            this.setIsLoading(true);
            const response = await axios.get(
                `${window.location.origin}/api/get/previous/lesson/${this.enlist_id}/${position}`
            );
            this.setCurrentLesson(response.data);
            const lesson_type_id = response.data.lesson.lesson_type_id;
            const booleanVal = ![1, 2, 3, 4, 6].includes(lesson_type_id);
            this.setIsDisabledButtonNext(booleanVal);
            this.setIsLoading(false);
        },

        async getLastLesson() {
            const response = await axios.get(
                `${window.location.origin}/api/get/last/lesson/${this.enlist_id}`
            );
            this.setLastLesson(response.data);
        },

        async getCertificate() {
            try {
                const response = await axios.get(
                    `${window.location.origin}/api/get/certificate/${this.enlist_id}`
                );
                this.setCertificate(response.data);
            } catch (error) {
                    console.error("Error al obtener el certificado:", error);
                this.setCertificate({
                        certificate: null,
                        course: null,
                        user: null
                });
            }
        },

        async approvedLesson(toast) {
            this.setIsLoading(true);
            const lesson_type_id = this.currentLesson.lesson.lessonContent.lesson_type_id;
            const currentPosition = this.currentLesson.lesson.lessonContent.position + 1;
            const last_position = this.last_position;

            await axios.post(
                `${window.location.origin}/api/activity/answer/approved/lesson/${this.currentLesson.enlist.id}`
            );

                    if (currentPosition != last_position) {
                await this.getCurrentLessons(currentPosition);
                    }

            await this.getClientProgress();
            await this.getMenuLessons();

                    if (lesson_type_id != 4) {
                toast.success("Clase aprobada");
                    } else {
                toast.info("Realizado");
            }
        },

        async saveTest(responseActivity, toast) {
            this.setIsLoading(true);
            const currentPosition = this.currentLesson.lesson.lessonContent.position;
            
            await axios.post(
                `${window.location.origin}/api/activity/answer/save/test/${this.currentLesson.enlist.id}`,
                { response: responseActivity }
            );
            
            toast.info("La clase se ha guardado");
            await this.getCurrentLessons(currentPosition);
            await this.getMenuLessons();
            this.setIsLoading(false);
        },

        async send(responseActivity, toast) {
            this.setIsLoading(true);
            const currentPosition = this.currentLesson.lesson.lessonContent.position + 1;
            const last_position = this.last_position;

            const response = await axios.post(
                `${window.location.origin}/api/activity/answer/send/${this.currentLesson.enlist.id}`,
                { response: responseActivity }
            );
            
            toast.info("La clase se encuentra en revisión");

                    if (currentPosition != last_position) {
                await this.getCurrentLessons(currentPosition);
                    } else {
                this.setLessonStatus(response.data.status_lesson_id);
            }
            await this.getMenuLessons();
            this.setIsLoading(false);
        },

        async saveMultiple(responseActivity, toast) {
            this.setIsLoading(true);
            const currentPosition = this.currentLesson.lesson.lessonContent.position + 1;
            const last_position = this.last_position;

            const response = await axios.post(
                `${window.location.origin}/api/activity/answer/save/multiple/${this.currentLesson.enlist.id}`,
                { response: responseActivity }
            );
            
            toast.info("La clase se encuentra en revisión");
            
                    if (currentPosition != last_position) {
                await this.getCurrentLessons(currentPosition);
                    } else {
                this.setLessonStatus(response.data.status_lesson_id);
            }
            await this.getMenuLessons();
            this.setIsLoading(false);
        },

        async saveFinalSurvey(finalSurveyResponse, toast) {
            this.setIsLoading(true);
            
            await axios.post(
                `${window.location.origin}/api/activity/answer/final/survey/${this.currentLesson.enlist.id}`,
                { response: finalSurveyResponse }
            );
            
            toast.info("Encuesta completada");
            await this.getCurrentLessons();
            await this.getMenuLessons();
            this.setIsLoading(false);
        },

        async submitFile(fileData, toast) {
            this.setIsLoading(true);
            const currentPosition = this.currentLesson.lesson.lessonContent.position;
            const last_position = this.last_position;

            const response = await axios.post(
                `${window.location.origin}/api/activity/answer/save/file/${this.currentLesson.enlist.id}`,
                fileData,
                    {
                        headers: {
                            "Content-Type": "multipart/form-data",
                            "X-CSRF-TOKEN": document
                                .querySelector('meta[name="csrf-token"]')
                            ?.getAttribute("content"),
                    },
                }
            );
            
            toast.info("La clase se encuentra en revisión");
            
                    if (currentPosition != last_position) {
                await this.getCurrentLessons(currentPosition);
                    } else {
                this.setLessonStatus(response.data.status_lesson_id);
            }
            await this.getMenuLessons();
            this.setIsLoading(false);
        },

        async sendFile(fileData, toast) {
            this.setIsLoading(true);
            const currentPosition = this.currentLesson.lesson.lessonContent.position + 1;
            const last_position = this.last_position;

            const response = await axios.post(
                `${window.location.origin}/api/activity/answer/send/file/${this.currentLesson.enlist.id}`,
                fileData,
                    {
                        headers: {
                            "Content-Type": "multipart/form-data",
                            "X-CSRF-TOKEN": document
                                .querySelector('meta[name="csrf-token"]')
                            ?.getAttribute("content"),
                    },
                }
            );
            
            toast.info("La clase se encuentra en revisión");
            
                    if (currentPosition != last_position) {
                await this.getCurrentLessons(currentPosition);
                    } else {
                this.setLessonStatus(response.data.status_lesson_id);
            }
            await this.getMenuLessons();
            this.setIsLoading(false);
        },

        async loadLesson(enlist_lesson_id) {
            this.setIsLoading(true);
            const response = await axios.get(
                    `${window.location.origin}/api/load/lesson/${enlist_lesson_id}`
            );
            this.setCurrentLesson(response.data);
            const lesson_type_id = response.data.lesson.lesson_type_id;
            const booleanVal = ![1, 2, 3, 4, 6].includes(lesson_type_id);
            this.setIsLoading(false);
            this.setIsDisabledButtonNext(booleanVal);
        },
    },
});
