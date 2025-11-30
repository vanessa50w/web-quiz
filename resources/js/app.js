import './bootstrap';
import { createApp } from 'vue';

// Importando os componentes (ajuste o nome dos arquivos se necessário)
import HomeView from './views/HomeView.vue';
import LoginView from './views/LoginView.vue';
import RegisterView from './views/RegisterView.vue';
import QuizView from './views/QuizView.vue';

const app = createApp({});

// Registrando as tags
app.component('home-view', HomeView);
app.component('login-view', LoginView);
app.component('register-view', RegisterView);
app.component('quiz-view', QuizView);

app.mount('#app');