require('./bootstrap');

import route from './routes/route';
import App from './components/index/IndexComponent';
import store from './store/store';
import VueVideoPlayer from 'vue-video-player'
import axios from 'axios';
import 'video.js/dist/video-js.css'

window.Vue = require('vue').default;

/* Vue.component('example-component', require('./components/ExampleComponent.vue').default); */

Vue.use(VueVideoPlayer);
Vue.use(axios);


const app = new Vue({
    route,
    store,

    el: '#app',
    render: h => h(App)
});

