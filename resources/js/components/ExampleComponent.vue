<template>
    <section class="container">

        <h3 class="text-primary" v-if="typeof currentLesson.lesson.lessonContent.title === 'object'">
            {{ currentLesson.lesson.lessonContent.title.es }}</h3>

        <h3 class="text-primary" v-else>
            {{ currentLesson.lesson.lessonContent.title }}</h3>
        <br />
        <p>Instrucciones:</p>
        <div>
            <p>{{ currentLesson.lesson.lessonContent.instructions }}</p>
            <div class="">
                <section id="iframe-video" class="iframe-video-class">

                    <div class="container-sm">
                        <div class="col align-self-center">
                            <video class="embed-responsive-item" width="750px" height="300px" controls>
                                <source src="{{ asset('/video/class/' . $clas['video']) }}" type="video/mp4">
                            </video>
                        </div>
                    </div>


                </section>
                <section id="iframe-video" class="iframe-video-class">

                    <div class="container-sm">
                        <div class="col align-self-center">
                            <iframe src="https://www.youtube.com/embed/{{ $clas['url'] }}" class="embed-responsive-item"
                                width="750px" height="300px" controls>
                            </iframe>
                        </div>
                    </div>

                </section>


                <!--                 <a v-if="currentLesson.lesson.lessonResource.type == 'Zip'"
                    :href="currentLesson.lesson.urlFile"
                    download="16745073283izi1e.rar" title="Descargar .Zip"><i
                        class="far fa-file-archive"></i>&nbsp;Descargar</a>

                <a v-else :href="currentLesson.lesson.lessonResource.url" target="_blank"
                    download="16745073283izi1e.rar" title="Descargar .Zip"><i
                        class="far fa-file-archive"></i>&nbsp;Descargar</a>
                        -->
            </div>
        </div>
    </section>

</template>

<script>
export default {
    mounted() {
        console.log('Component mounted.')
    }
}
</script>
