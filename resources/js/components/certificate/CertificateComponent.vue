<template>
  <section id="cirtificate" class="course-cirtificate">
    <div class="container-fluid">
      <div v-if="isLoading" class="text-center p-5">
        <div class="spinner-border text-primary" role="status">
          <span class="sr-only">Cargando certificado...</span>
        </div>
        <p class="mt-3">Cargando certificado...</p>
      </div>
      <div v-else class="row">
        <div class="col-lg-12">
          <div class="logo-certificate">
            <img src="https://niacursos.789.com.mx/images/Logo_png_chico-02.png" style="width:25%; rigth:30%; "
              alt="logo">
          </div>
          <div class="heading-certificate">
            <p
              style="font-size: 22px;text-align:center;color: #507DBE;font-family:'Mulish', sans-serif;margin-left:13%;margin-right:10%;">
              La División de Calidad y el Departamento de Certificación de <strong>Nia School</strong>
              certifica que:
            </p>
          </div>
          <div class="body-certifcate" style="text-align:center;">
            <span style="font-size: 40px;text-align:center;color: #507DBE;font-family:'Mulish', sans-serif;">
              <strong>{{ certificate && certificate.user ? certificate.user.full_name : 'Cargando...' }} </strong> </span>
            <br>
            <p style="font-size:21px;text-align:center;color: #507DBE;font-family:'Mulish', sans-serif;">
              ha
              completado y logrado de forma satisfactoria los requerimientos necesarios y se le otorga el
              certificado de: </p>
            <span
              style="font-size:28px;text-align:center;color: #4978BC;font-family:'Mulish', sans-serif;margin-left: 5%; margin-right: 5%;">
              <strong v-if="certificate && certificate.course && typeof currentLesson.lesson.lessonContent.title === 'object'">{{
                certificate.course.title.es
              }}</strong>
              <strong v-else-if="certificate && certificate.course">{{ certificate.course.title }}</strong>
              <strong v-else>Cargando...</strong> <br></span>
          </div>
          <div class="footer-certificate" style="text-align:center;">
            <div class="row" style="margin-top:15%">
              <div class="col-md-12 d-flex justify-content-between">

                <div class="col-4" style="margin-top: 39px; right: 20%;">
                  <span style="right:40%;">{{ certificate && certificate.certificate ? moment(certificate.certificate.created_at).format('L') : 'Cargando...' }}</span>
                  <p style="border-top:2px solid #507DBE;color: #507DBE;">Fecha</p>
                </div>
                <div class="col-4" style="left:60%">
                  <!-- {{asset('images/default/firma-coordinador.png')}} -->
                  <img :src="image" class="img-fluid" style="width: 45%;" alt="firma">
                  <p style="border-top:2px solid #507DBE;color:#507DBE;">Coordinador de Certificación</p>
                  <p style="color: #507DBE;"><strong>Jaquelin Kalach</strong></p>
                </div>
              </div>
            </div>
            <div style="padding-top:5%;">
              <p class="col-12" style="color:#507DBE;"> Cert- No.{{ certificate && certificate.certificate ? certificate.certificate.id : 'Cargando...' }}
              </p>
            </div>
            <div class="row">
              <div class="col-3" style="background: #A5D281; height:50px;right: 10%;"></div>
              <div class="col-9" style="background:#4978BC; height:50px;left:20%;"></div>
            </div>


          </div>

        </div>
      </div>
      <div class="d-flex justify-content-center">
        <a v-if="certificate && certificate.urlDownload" class="btn btn-primary mt-3" :href="certificate.urlDownload" target="_blank">Descargar
          certificado</a>
        <button v-else class="btn btn-secondary mt-3" disabled>Cargando certificado...</button>
      </div>
      </div>
    </div>
  </section>
</template>

<script>
import { mapMutations, mapState } from "vuex";
import finalSurveyComponent from "../finalSurvey/FinalSurveyComponent.vue";
export default {
  components: {
    finalSurveyComponent,
  },
  data() {
    return {
      image: `${window.location.origin}/default/firma-coordinador.png`,
    };
  },
  mounted() {
    this.$store.dispatch("getCertificate");
  },
  methods: {
    ...mapMutations(["setCurrentLessons"]),

    loadCourse() {
      let status_lesson_id = this.$store.state.currentLesson.enlist.status_lesson_id;
      let enlist_id = this.$store.state.currentLesson.enlist.enlist_id;

      let lessonTitle = '';

      console.log(lessonTitle);
      console.log('El curso ha finalizado');
      if (status_lesson_id == 1 && this.$store.state.position == this.$store.state.last_position) {

        console.log('se ejecuto')
        axios.get(`${window.location.origin}/api/lesson/get/course/${enlist_id}`)
          .then((response) => {
            this.include_certificate = response.data.includes_certificate;
            console.log(this.include_certificate);
          })

      }
    }
  },
  computed: {
    ...mapState(["enlist_id", "currentLesson", "certificate"]),
    
    isLoading() {
      return !this.certificate || !this.certificate.user || !this.certificate.course;
    },
    
    certificateData() {
      return this.certificate || { user: null, course: null, certificate: null };
    }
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