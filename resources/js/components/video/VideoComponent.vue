<template>
    <video-player :options="playerOptions"></video-player>
</template>
<script>
export default {
    name: 'videoComponent',
    data() {
        return {
            playerOptions: {
                // videojs options
                muted: false,
                responsive: true,
                height: 500,
                width: 900,
                controls: true,
                autoplay: true,
                language: 'en',
                sources: [{
                    type: 'video/mp4',
                    src: window.location.origin + "/courses/lessons/video/video_course_1590539798.mp4"
                }],

            }
        }
    },
}
</script>