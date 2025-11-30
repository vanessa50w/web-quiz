<template>
  <div class="min-h-screen bg-[#F3F4F6] flex flex-col items-center justify-center p-4">
    
    <div v-if="loading" class="text-center">
      <div class="text-4xl animate-bounce mb-4">⏳</div>
      <p class="text-gray-600 font-bold">Preparando seu Quiz...</p>
    </div>

    <div v-else-if="error" class="text-center bg-white p-8 rounded-xl shadow-lg">
      <div class="text-4xl mb-4">😕</div>
      <h2 class="text-xl font-bold text-red-500 mb-2">Ops! Algo deu errado.</h2>
      <p class="text-gray-600 mb-6">{{ error }}</p>
      <button @click="fetchQuestions" class="px-6 py-2 bg-purple-600 text-white rounded-lg">Tentar Novamente</button>
    </div>

    <div v-else-if="!isFinished && currentQuestion" class="w-full max-w-md">
      
      <div class="flex justify-between items-center mb-6 px-2">
        <h1 class="text-xl font-bold text-purple-700">Quiz Master</h1>
        <Timer ref="timerRef" />
      </div>

      <div class="flex justify-between text-gray-500 text-xs font-bold uppercase tracking-widest mb-2 px-1">
        <span>Questão {{ currentQuestionIndex + 1 }}</span>
        <span>{{ questions.length }} Total</span>
      </div>

      <QuizCard 
        :key="currentQuestion.id"
        :question="currentQuestion"
        :current-index="currentQuestionIndex"
        :total-questions="questions.length"
        @confirm="handleNext" 
      />
    </div>

    <div v-else class="text-center bg-white p-8 rounded-3xl shadow-xl w-full max-w-md animate-fade-in-up">
      <div class="text-6xl mb-4">🏆</div>
      <h2 class="text-3xl font-extrabold text-gray-800 mb-2">Quiz Finalizado!</h2>
      
      <div v-if="finalResults" class="my-6 space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div class="bg-green-50 p-4 rounded-xl">
            <span class="block text-3xl font-bold text-green-600">{{ finalResults.correct }}</span>
            <span class="text-xs text-gray-500 uppercase font-bold">Acertos</span>
          </div>
          <div class="bg-red-50 p-4 rounded-xl">
            <span class="block text-3xl font-bold text-red-500">{{ finalResults.wrong }}</span>
            <span class="text-xs text-gray-500 uppercase font-bold">Erros</span>
          </div>
        </div>
        
        <div class="bg-purple-50 p-6 rounded-xl border border-purple-100">
          <p class="text-sm text-purple-400 font-bold uppercase mb-1">Pontuação Final</p>
          <p class="text-5xl font-black text-purple-700">{{ finalResults.score }}</p>
        </div>
      </div>

      <div v-else class="my-10 text-gray-500 animate-pulse">
        Calculando sua nota...
      </div>

      <a href="/" class="block w-full py-4 bg-gray-800 text-white rounded-xl font-bold hover:bg-black transition">
        Voltar ao Dashboard
      </a>
    </div>

  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';
import QuizCard from '../components/QuizCard.vue';
import Timer from '../components/Timer.vue';

// Estado
const questions = ref([]);
const currentQuestionIndex = ref(0);
const userAnswers = ref([]);
const isFinished = ref(false);
const loading = ref(true);
const error = ref(null);
const timerRef = ref(null);
const finalResults = ref(null); // Guarda o retorno do backend

// Computada: Pergunta atual
const currentQuestion = computed(() => questions.value[currentQuestionIndex.value]);

// 1. BUSCAR PERGUNTAS DA API (Ao carregar a tela)
const fetchQuestions = async () => {
  loading.value = true;
  error.value = null;
  try {
    const response = await axios.get('/api/quiz/start');
    questions.value = response.data;
    
    if (questions.value.length === 0) {
      error.value = "Nenhuma pergunta encontrada no banco de dados. Rode o seeder!";
    }
  } catch (err) {
    console.error(err);
    error.value = "Erro ao carregar perguntas. Você está logado?";
    // Se der erro de auth (401), manda pro login
    if (err.response && err.response.status === 401) {
      window.location.href = '/login';
    }
  } finally {
    loading.value = false;
  }
};

// 2. AVANÇAR
const handleNext = (selectedOptionId) => {
  userAnswers.value.push({
    question_id: currentQuestion.value.id,
    option_id: selectedOptionId
  });

  if (currentQuestionIndex.value < questions.value.length - 1) {
    currentQuestionIndex.value++;
  } else {
    finishQuiz();
  }
};

// 3. FINALIZAR E ENVIAR PARA API
const finishQuiz = async () => {
  // Pega o tempo do componente filho
  const timeSpent = timerRef.value ? timerRef.value.seconds : 0;
  isFinished.value = true;

  try {
    // Envia tudo para o backend corrigir
    const response = await axios.post('/api/quiz/submit', {
      answers: userAnswers.value,
      time_spent: timeSpent
    });

    // Guarda o resultado oficial que veio do servidor
    finalResults.value = response.data.results;
    
  } catch (err) {
    console.error("Erro ao salvar resultado", err);
    alert("Erro ao salvar sua pontuação. Verifique o console.");
  }
};

// Inicia tudo ao montar
onMounted(() => {
  fetchQuestions();
});
</script>