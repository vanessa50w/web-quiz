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
      <button @click="goToDashboard" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-bold">
        Voltar ao Dashboard
      </button>
    </div>

    <div v-else-if="!isFinished && currentQuestion" class="w-full max-w-md">
      
      <div class="flex justify-between items-center mb-6 px-2">
        <div class="flex items-center gap-3">
          <h1 class="text-xl font-bold text-purple-700">Quiz Master</h1>
          
          <button 
            @click="quitQuiz" 
            class="text-[10px] font-bold text-red-400 hover:text-red-600 border border-red-200 px-2 py-1 rounded hover:bg-red-50 transition uppercase tracking-wider"
          >
            Sair
          </button>
        </div>
        
        <div class="flex items-center gap-2 px-4 py-2 rounded-full bg-white shadow-sm border" 
             :class="timeLeft <= 5 ? 'border-red-500 text-red-600 animate-pulse' : 'border-purple-100 text-purple-700'">
          <span class="text-lg">⏱️</span>
          <span class="font-mono text-xl font-bold">{{ timeLeft }}s</span>
        </div>
      </div>

      <div class="w-full bg-gray-200 rounded-full h-1.5 mb-6 overflow-hidden">
        <div 
          class="h-full transition-all duration-1000 ease-linear"
          :class="timeLeft <= 5 ? 'bg-red-500' : 'bg-purple-500'"
          :style="{ width: (timeLeft / currentQuestion.time_limit * 100) + '%' }"
        ></div>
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

      <div class="flex flex-col gap-3">
        <button @click="goToDashboard" class="block w-full py-4 bg-gray-800 text-white rounded-xl font-bold hover:bg-black transition">
          Voltar ao Dashboard
        </button>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch, onUnmounted } from 'vue';
import axios from 'axios';
import QuizCard from '../components/QuizCard.vue';

const questions = ref([]);
const currentQuestionIndex = ref(0);
const userAnswers = ref([]);
const isFinished = ref(false);
const loading = ref(true);
const error = ref(null);
const finalResults = ref(null);

// --- LÓGICA DE TEMPO ---
const questionStartTime = ref(0);
const timeLeft = ref(0);
let timerInterval = null;

const urlParams = new URLSearchParams(window.location.search);
const quizId = urlParams.get('id');

const currentQuestion = computed(() => questions.value[currentQuestionIndex.value]);

// Monitora a mudança de pergunta para reiniciar o timer
watch(currentQuestion, (newVal) => {
  if (newVal) {
    startTimer(newVal.time_limit);
  }
});

const startTimer = (seconds) => {
  if (timerInterval) clearInterval(timerInterval);
  
  timeLeft.value = seconds;
  questionStartTime.value = Date.now();

  timerInterval = setInterval(() => {
    if (timeLeft.value > 0) {
      timeLeft.value--;
    } else {
      handleTimeout();
    }
  }, 1000);
};

const handleTimeout = () => {
  clearInterval(timerInterval);
  submitAnswer(null, currentQuestion.value.time_limit);
  goToNextOrFinish();
};

const fetchQuestions = async () => {
  if (!quizId) {
    error.value = "Nenhum quiz selecionado.";
    loading.value = false;
    return;
  }

  try {
    const res = await axios.get(`/api/quiz/${quizId}/start`);
    questions.value = res.data.questions || res.data;
    
    if (questions.value.length > 0) {
      startTimer(questions.value[0].time_limit);
    }
    
  } catch (err) {
    error.value = "Erro ao carregar o quiz. Verifique se ele tem perguntas.";
  } finally {
    loading.value = false;
  }
};

const handleNext = (selectedOptionId) => {
  clearInterval(timerInterval);
  const timeNow = Date.now();
  const timeTaken = (timeNow - questionStartTime.value) / 1000;
  submitAnswer(selectedOptionId, timeTaken);
  goToNextOrFinish();
};

const submitAnswer = (optionId, timeTaken) => {
  userAnswers.value.push({
    question_id: currentQuestion.value.id,
    option_id: optionId,
    time_taken: timeTaken
  });
};

const goToNextOrFinish = () => {
  if (currentQuestionIndex.value < questions.value.length - 1) {
    currentQuestionIndex.value++;
  } else {
    finishQuiz();
  }
};

const finishQuiz = async () => {
  isFinished.value = true;
  clearInterval(timerInterval);
  loading.value = true;

  try {
    const res = await axios.post('/api/quiz/submit', {
      answers: userAnswers.value
    });
    finalResults.value = res.data.results;
  } catch (err) {
    alert("Erro ao enviar respostas.");
  } finally {
    loading.value = false;
  }
};

// Função para Voltar ao Dashboard
const goToDashboard = () => {
  window.location.href = '/dashboard';
};

// Função para SAIR no meio do jogo
const quitQuiz = () => {
  if(confirm("Tem certeza que deseja sair? Seu progresso será perdido.")) {
    goToDashboard();
  }
};

onMounted(fetchQuestions);

onUnmounted(() => {
  if (timerInterval) clearInterval(timerInterval);
});
</script>