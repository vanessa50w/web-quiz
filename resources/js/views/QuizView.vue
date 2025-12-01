<template>
  <div class="min-h-screen p-6">
    <div class="max-w-5xl mx-auto">
      <!-- Header -->
      <div class="mb-8 flex justify-between items-center">
        <h1 class="text-3xl font-bold text-purple-900">Quiz Master</h1>
        <Timer v-if="!loading && questions.length > 0" @update="updateTime" ref="timerRef" />
      </div>

      <!-- Loading -->
      <div v-if="loading" class="flex justify-center items-center min-h-[400px]">
        <div class="text-center">
          <div class="animate-spin rounded-full h-16 w-16 border-b-4 border-purple-600 mx-auto mb-4"></div>
          <p class="text-gray-600">Carregando questões...</p>
        </div>
      </div>

      <!-- Error -->
      <div v-else-if="error" class="bg-red-50 border border-red-200 rounded-lg p-6 text-center">
        <p class="text-red-600 mb-4">{{ error }}</p>
        <button
          @click="loadQuestions"
          class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700"
        >
          Tentar Novamente
        </button>
      </div>

      <!-- Quiz -->
      <div v-else-if="questions.length > 0" class="flex justify-center">
        <QuizCard
          :question="currentQuestion"
          :current-index="currentIndex"
          :total-questions="questions.length"
          :saved-answer="userAnswers[currentIndex]?.option_id"
          @next="handleNext"
          @previous="handlePrevious"
          @answer="saveAnswer"
        />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import Timer from '@/components/Timer.vue';
import QuizCard from '@/components/QuizCard.vue';

const router = useRouter();

const questions = ref([]);
const currentIndex = ref(0);
const userAnswers = ref([]);
const totalTime = ref(0);
const loading = ref(true);
const error = ref(null);
const timerRef = ref(null);

const currentQuestion = computed(() => questions.value[currentIndex.value]);

const loadQuestions = async () => {
  loading.value = true;
  error.value = null;

  try {
    const response = await axios.get('/api/quiz/start');
    questions.value = response.data.questions;
    userAnswers.value = new Array(questions.value.length).fill(null);
  } catch (err) {
    error.value = 'Erro ao carregar questões. Tente novamente.';
    console.error('Erro ao carregar questões:', err);
  } finally {
    loading.value = false;
  }
};

const saveAnswer = (answer) => {
  userAnswers.value[currentIndex.value] = answer;
};

const handleNext = () => {
  if (currentIndex.value < questions.value.length - 1) {
    currentIndex.value++;
  } else {
    submitQuiz();
  }
};

const handlePrevious = () => {
  if (currentIndex.value > 0) {
    currentIndex.value--;
  }
};

const updateTime = (time) => {
  totalTime.value = time;
};

const submitQuiz = async () => {
  const answeredQuestions = userAnswers.value.filter(answer => answer !== null);

  if (answeredQuestions.length !== questions.value.length) {
    alert('Por favor, responda todas as questões antes de finalizar.');
    return;
  }

  loading.value = true;

  try {
    const response = await axios.post('/api/quiz/submit', {
      answers: answeredQuestions,
      total_time: totalTime.value,
    });

    router.push({
      name: 'result',
      state: { result: response.data },
    });
  } catch (err) {
    error.value = 'Erro ao enviar respostas. Tente novamente.';
    console.error('Erro ao enviar quiz:', err);
    loading.value = false;
  }
};

onMounted(() => {
  loadQuestions();
});
</script>
