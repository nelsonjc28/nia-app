import './bootstrap';
import { createApp } from 'vue';
import { createPinia } from 'pinia';

// Import Bootstrap CSS
import 'bootstrap/dist/css/bootstrap.css';

// Import components and plugins
import router from './routes/route';
import App from './components/index/IndexComponent.vue';
import { useLessonStore } from './store/store';
import dayjs from 'dayjs';
import Toast from 'vue-toastification';
import 'vue-toastification/dist/index.css';

// Create Vue app
const app = createApp(App);

// Create Pinia store
const pinia = createPinia();

// Global properties
app.config.globalProperties.$dayjs = dayjs;

// Use plugins
app.use(pinia);
app.use(router);
app.use(Toast, {
    position: 'top-right',
    timeout: 3000,
    closeOnClick: true,
    pauseOnHover: true,
});

// Mount app
app.mount('#app');

