<template>
  <div class="min-h-screen p-6">
    <div class="max-w-4xl mx-auto">
      <div class="bg-white rounded-lg shadow-xl p-8">
        <!-- Header -->
        <div class="text-center mb-8">
          <div class="text-6xl mb-4">
            {{ result.percentage >= 70 ? '🎉' : result.percentage >= 50 ? '👍' : '📚' }}
          </div>
          <h1 class="text-4xl font-bold text-purple-900 mb-2">
            {{ result.percentage >= 70 ? 'Parabéns!' : result.percentage >= 50 ? 'Bom trabalho!' : 'Continue estudando!' }}
          </h1>
          <p class="text-gray-600">Você completou o quiz!</p>
        </div>

        <!-- Score Summary -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
          <div class="bg-purple-50 rounded-lg p-6 text-center">
            <div class="text-3xl font-bold text-purple-900">{{ result.score }}</div>
            <div class="text-sm text-gray-600 mt-1">Acertos</div>
          </div>
          <div class="bg-indigo-50 rounded-lg p-6 text-center">
            <div class="text-3xl font-bold text-indigo-900">{{ result.percentage }}%</div>
            <div class="text-sm text-gray-600 mt-1">Aproveitamento</div>
          </div>
          <div class="bg-blue-50 rounded-lg p-6 text-center">
            <div class="text-3xl font-bold text-blue-900">{{ formatTime(result.total_time) }}</div>
            <div class="text-sm text-gray-600 mt-1">Tempo Total</div>
          </div>
        </div>

        <!-- Detailed Results -->
        <div class="mb-8">
          <h2 class="text-2xl font-bold text-gray-800 mb-4">Respostas Detalhadas</h2>
          <div class="space-y-4">
            <div
              v-for="(item, index) in result.results"
              :key="index"
              :class="[
                'border-2 rounded-lg p-4',
                item.is_correct ? 'border-green-300 bg-green-50' : 'border-red-300 bg-red-50',
              ]"
            >
              <div class="flex items-start">
                <div class="mr-3 mt-1">
                  <span v-if="item.is_correct" class="text-2xl">✅</span>
                  <span v-else class="text-2xl">❌</span>
                </div>
                <div class="flex-1">
                  <h3 class="font-semibold text-gray-800 mb-2">
                    {{ index + 1 }}. {{ item.question }}
                  </h3>
                  <div class="space-y-1 text-sm">
                    <p>
                      <span class="font-medium">Sua resposta:</span>
                      <span :class="item.is_correct ? 'text-green-700' : 'text-red-700'">
                        {{ item.selected_option }}
                      </span>
                    </p>
                    <p v-if="!item.is_correct">
                      <span class="font-medium">Resposta correta:</span>
                      <span class="text-green-700">{{ item.correct_option }}</span>
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="flex gap-4 justify-center">
          <router-link
            to="/quiz"
            class="px-8 py-3 bg-purple-600 text-white rounded-lg font-semibold hover:bg-purple-700 transition-colors"
          >
            Jogar Novamente
          </router-link>
          <router-link
            to="/dashboard"
            class="px-8 py-3 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300 transition-colors"
          >
            Ver Ranking
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();
const result = ref(null);

const formatTime = (seconds) => {
  const mins = Math.floor(seconds / 60);
  const secs = seconds % 60;
  return `${mins}:${secs.toString().padStart(2, '0')}`;
};

onMounted(() => {
  if (history.state && history.state.result) {
    result.value = history.state.result;
  } else {
    router.push('/dashboard');
  }
});
</script>
