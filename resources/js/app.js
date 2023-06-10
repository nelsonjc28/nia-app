require('./bootstrap');

import { BootstrapVue } from 'bootstrap-vue'

// Import Bootstrap and BootstrapVue CSS files (order is important)
import 'bootstrap/dist/css/bootstrap.css'
import 'bootstrap-vue/dist/bootstrap-vue.css'

// Make BootstrapVue available throughout your project

import route from './routes/route';
import App from './components/index/IndexComponent';
import store from './store/store';
import VueVideoPlayer from 'vue-video-player'
/* import VueToastr from "vue-toastr"; */
import moment from 'moment';
import Notifications from 'vue-notification'
/* import VueQuillEditor from 'vue-quill-editor'
import 'quill/dist/quill.core.css' // import styles
import 'quill/dist/quill.snow.css' // for snow theme
import 'quill/dist/quill.bubble.css' // for bubble theme
import 'video.js/dist/video-js.css'
 */
window.Vue = require('vue').default;

/* Vue.use(VueQuillEditor) */
/* Vue.component('example-component', require('./components/ExampleComponent.vue').default); */
// use plugin
/* Vue.use(VueToastr); */
Vue.prototype.moment = moment
Vue.use(VueVideoPlayer);
Vue.use(BootstrapVue);
Vue.use(Notifications)
/* Vue.use(axios); */


const app = new Vue({
    route,
    store,

    el: '#app',
    render: h => h(App)
});

