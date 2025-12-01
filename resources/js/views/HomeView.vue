<template>
  <div class="min-h-screen flex items-center justify-center p-6">
    <div class="max-w-4xl w-full text-center">
      <h1 class="text-6xl font-bold text-purple-900 mb-6">Quiz Master</h1>
      <p class="text-xl text-gray-700 mb-12">
        Teste seus conhecimentos e desafie seus amigos!
      </p>
      
      <div class="flex gap-4 justify-center">
        <router-link
          to="/login"
          class="px-8 py-4 bg-purple-600 text-white rounded-lg font-semibold hover:bg-purple-700 transition-colors shadow-lg"
        >
          Entrar
        </router-link>
        <router-link
          to="/register"
          class="px-8 py-4 bg-white text-purple-600 border-2 border-purple-600 rounded-lg font-semibold hover:bg-purple-50 transition-colors shadow-lg"
        >
          Criar Conta
        </router-link>
      </div>

      <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white p-6 rounded-lg shadow-md">
          <div class="text-4xl mb-4">🎯</div>
          <h3 class="text-xl font-bold text-gray-800 mb-2">10 Questões</h3>
          <p class="text-gray-600">Responda 10 perguntas aleatórias</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
          <div class="text-4xl mb-4">⏱️</div>
          <h3 class="text-xl font-bold text-gray-800 mb-2">Contra o Tempo</h3>
          <p class="text-gray-600">Quanto mais rápido, melhor sua posição</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
          <div class="text-4xl mb-4">🏆</div>
          <h3 class="text-xl font-bold text-gray-800 mb-2">Ranking Global</h3>
          <p class="text-gray-600">Compete com outros jogadores</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const router = useRouter();
const authStore = useAuthStore();

onMounted(() => {
  if (authStore.isAuthenticated) {
    router.push('/dashboard');
  }
});
</script>
