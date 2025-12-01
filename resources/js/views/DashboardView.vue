<template>
  <div class="min-h-screen p-6">
    <div class="max-w-6xl mx-auto">
      <!-- Header -->
      <div class="mb-8 flex justify-between items-center">
        <div>
          <h1 class="text-3xl font-bold text-purple-900">Dashboard</h1>
          <p class="text-gray-600 mt-1">Bem-vindo, {{ authStore.user?.name }}!</p>
        </div>
        <button
          @click="handleLogout"
          class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors"
        >
          Sair
        </button>
      </div>

      <!-- Quick Actions -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <router-link
          to="/quiz"
          class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-lg p-8 shadow-lg hover:shadow-xl transition-shadow"
        >
          <div class="text-4xl mb-3">🎯</div>
          <h2 class="text-2xl font-bold mb-2">Iniciar Quiz</h2>
          <p class="text-purple-100">Teste seus conhecimentos agora!</p>
        </router-link>

        <div class="bg-white rounded-lg p-8 shadow-lg">
          <div class="text-4xl mb-3">📊</div>
          <h2 class="text-2xl font-bold text-gray-800 mb-2">Suas Estatísticas</h2>
          <div v-if="myAttempts.length > 0" class="space-y-2">
            <p class="text-gray-600">
              Total de tentativas: <span class="font-bold">{{ myAttempts.length }}</span>
            </p>
            <p class="text-gray-600">
              Melhor pontuação: <span class="font-bold">{{ bestScore }}/10</span>
            </p>
          </div>
          <p v-else class="text-gray-500">Você ainda não jogou nenhum quiz.</p>
        </div>
      </div>

      <!-- Ranking -->
      <div class="bg-white rounded-lg shadow-xl p-8 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
          <span class="text-3xl mr-3">🏆</span>
          Ranking Global
        </h2>

        <div v-if="loadingRanking" class="text-center py-8">
          <div class="animate-spin rounded-full h-12 w-12 border-b-4 border-purple-600 mx-auto"></div>
        </div>

        <div v-else-if="ranking.length > 0" class="overflow-x-auto">
          <table class="w-full">
            <thead>
              <tr class="border-b-2 border-gray-200">
                <th class="text-left py-3 px-4 font-semibold text-gray-700">Posição</th>
                <th class="text-left py-3 px-4 font-semibold text-gray-700">Jogador</th>
                <th class="text-center py-3 px-4 font-semibold text-gray-700">Pontuação</th>
                <th class="text-center py-3 px-4 font-semibold text-gray-700">Tempo</th>
                <th class="text-left py-3 px-4 font-semibold text-gray-700">Data</th>
              </tr>
            </thead>
            <tbody>
              <tr
                v-for="item in ranking"
                :key="item.position"
                :class="[
                  'border-b border-gray-100 hover:bg-gray-50',
                  item.user_name === authStore.user?.name ? 'bg-purple-50' : '',
                ]"
              >
                <td class="py-3 px-4">
                  <div class="flex items-center">
                    <span v-if="item.position === 1" class="text-2xl mr-2">🥇</span>
                    <span v-else-if="item.position === 2" class="text-2xl mr-2">🥈</span>
                    <span v-else-if="item.position === 3" class="text-2xl mr-2">🥉</span>
                    <span class="font-semibold">{{ item.position }}º</span>
                  </div>
                </td>
                <td class="py-3 px-4">
                  <span :class="item.user_name === authStore.user?.name ? 'font-bold text-purple-700' : ''">
                    {{ item.user_name }}
                    <span v-if="item.user_name === authStore.user?.name" class="text-xs">(Você)</span>
                  </span>
                </td>
                <td class="py-3 px-4 text-center">
                  <span class="font-bold text-purple-600">{{ item.score }}/10</span>
                </td>
                <td class="py-3 px-4 text-center text-gray-600">
                  {{ formatTime(item.total_time) }}
                </td>
                <td class="py-3 px-4 text-gray-600 text-sm">{{ item.created_at }}</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div v-else class="text-center py-8 text-gray-500">
          Nenhuma tentativa registrada ainda. Seja o primeiro!
        </div>
      </div>

      <!-- My Attempts -->
      <div class="bg-white rounded-lg shadow-xl p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Minhas Tentativas</h2>

        <div v-if="loadingAttempts" class="text-center py-8">
          <div class="animate-spin rounded-full h-12 w-12 border-b-4 border-purple-600 mx-auto"></div>
        </div>

        <div v-else-if="myAttempts.length > 0" class="space-y-3">
          <div
            v-for="attempt in myAttempts"
            :key="attempt.id"
            class="border border-gray-200 rounded-lg p-4 flex justify-between items-center hover:bg-gray-50"
          >
            <div>
              <p class="font-semibold text-gray-800">
                Pontuação: <span class="text-purple-600">{{ attempt.score }}/10</span>
              </p>
              <p class="text-sm text-gray-600">{{ attempt.created_at }}</p>
            </div>
            <div class="text-right">
              <p class="text-gray-600">Tempo: {{ formatTime(attempt.total_time) }}</p>
            </div>
          </div>
        </div>

        <div v-else class="text-center py-8 text-gray-500">
          Você ainda não tem tentativas. Comece agora!
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';
import axios from 'axios';

const router = useRouter();
const authStore = useAuthStore();

const ranking = ref([]);
const myAttempts = ref([]);
const loadingRanking = ref(true);
const loadingAttempts = ref(true);

const bestScore = computed(() => {
  if (myAttempts.value.length === 0) return 0;
  return Math.max(...myAttempts.value.map(a => a.score));
});

const formatTime = (seconds) => {
  const mins = Math.floor(seconds / 60);
  const secs = seconds % 60;
  return `${mins}:${secs.toString().padStart(2, '0')}`;
};

const loadRanking = async () => {
  try {
    const response = await axios.get('/api/ranking');
    ranking.value = response.data.ranking;
  } catch (error) {
    console.error('Erro ao carregar ranking:', error);
  } finally {
    loadingRanking.value = false;
  }
};

const loadMyAttempts = async () => {
  try {
    const response = await axios.get('/api/quiz/my-attempts');
    myAttempts.value = response.data.attempts;
  } catch (error) {
    console.error('Erro ao carregar tentativas:', error);
  } finally {
    loadingAttempts.value = false;
  }
};

const handleLogout = async () => {
  await authStore.logout();
  router.push('/');
};

onMounted(() => {
  authStore.initializeAuth();
  loadRanking();
  loadMyAttempts();
});
</script>
