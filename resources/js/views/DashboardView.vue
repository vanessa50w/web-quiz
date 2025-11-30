<template>
  <div class="min-h-screen bg-gray-50">
    <nav class="bg-white shadow-sm px-6 py-4 flex justify-between items-center mb-8">
      <h1 class="text-xl font-bold text-purple-700">Quiz Master</h1>
      <div class="flex items-center gap-4">
        <span class="text-gray-600 font-medium">Olá, {{ user.name }}</span>
        <div class="h-4 w-px bg-gray-300"></div>
        <button @click="logout" class="text-red-500 hover:text-red-700 font-bold text-sm">SAIR</button>
      </div>
    </nav>

    <main class="container mx-auto px-4 py-10">
      
      <div class="grid md:grid-cols-3 gap-6 items-start">
        
        <div class="bg-white p-8 rounded-3xl shadow-lg text-center border border-gray-100 hover:shadow-xl transition">
          <div class="text-6xl mb-4">🚀</div>
          <h2 class="text-xl font-bold text-gray-800 mb-2">Jogar Agora</h2>
          <p class="text-gray-500 mb-6 text-sm">Desafie seus conhecimentos em diversos temas.</p>
          
          <button @click="showCategories = true" class="block w-full bg-[#2DCA72] hover:bg-green-500 text-white font-bold py-3 rounded-xl shadow-md transition transform hover:scale-105">
            INICIAR QUIZ
          </button>
        </div>

        <div class="bg-white p-8 rounded-3xl shadow-lg text-center border border-gray-100 hover:shadow-xl transition relative overflow-hidden">
          <div class="absolute top-0 right-0 bg-purple-100 text-purple-600 text-[10px] font-bold px-2 py-1 rounded-bl-lg">CRIADOR</div>
          <div class="text-6xl mb-4">📂</div>
          <h2 class="text-xl font-bold text-gray-800 mb-2">Meus Quizzes</h2>
          <p class="text-gray-500 mb-6 text-sm">Crie seus próprios jogos e gerencie perguntas.</p>
          
          <a href="/my-quizzes" class="block w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 rounded-xl shadow-md transition transform hover:scale-105">
            GERENCIAR
          </a>
        </div>

        <div class="bg-white p-6 rounded-3xl shadow-lg border border-gray-100">
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-gray-800">🏆 Top Jogadores</h2>
            <span class="text-[10px] bg-purple-100 text-purple-700 px-2 py-1 rounded-full font-bold">GERAL</span>
          </div>

          <div v-if="ranking.length > 0" class="space-y-3">
            <div v-for="(player, index) in ranking" :key="index" 
                 class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-50 transition">
              <div class="flex items-center gap-3">
                <div class="w-6 h-6 flex items-center justify-center font-bold rounded-full text-xs"
                     :class="getBadgeColor(index)">
                  {{ index + 1 }}
                </div>
                <span class="font-semibold text-gray-700 text-sm truncate max-w-[100px]">{{ player.user ? player.user.name : 'Anônimo' }}</span>
              </div>
              <div class="text-right">
                <div class="font-bold text-purple-600 text-sm">{{ player.score }} pts</div>
              </div>
            </div>
          </div>
          <div v-else class="text-center py-8 text-gray-400 text-sm">Carregando...</div>
        </div>

      </div>
    </main>

    <div v-if="showCategories" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4 backdrop-blur-sm">
      <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden">
        <div class="p-6 bg-purple-700 text-white flex justify-between items-center">
          <h3 class="text-xl font-bold">Escolha uma Categoria</h3>
          <button @click="showCategories = false" class="text-white/70 hover:text-white text-2xl">&times;</button>
        </div>
        
        <div class="p-6 max-h-[60vh] overflow-y-auto space-y-3">
          <div v-if="categories.length === 0" class="text-center text-gray-500">Carregando categorias...</div>
          
          <button 
            v-for="cat in categories" 
            :key="cat.id"
            @click="startQuiz(cat.id)"
            class="w-full text-left p-4 rounded-xl border-2 border-gray-100 hover:border-purple-500 hover:bg-purple-50 transition group"
          >
            <div class="flex justify-between items-center">
              <span class="font-bold text-gray-700 group-hover:text-purple-700 text-lg">{{ cat.title }}</span>
              <span class="text-xs bg-gray-200 text-gray-600 px-2 py-1 rounded">{{ cat.questions_count }} Perguntas</span>
            </div>
            <p class="text-sm text-gray-500 mt-1">{{ cat.description }}</p>
          </button>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const user = ref({ name: 'Jogador' });
const ranking = ref([]);
const categories = ref([]);
const showCategories = ref(false);

const getBadgeColor = (index) => {
  if (index === 0) return 'bg-yellow-100 text-yellow-600';
  if (index === 1) return 'bg-gray-100 text-gray-600';
  if (index === 2) return 'bg-orange-100 text-orange-600';
  return 'text-gray-400 bg-gray-100';
};

const logout = async () => {
  try {
    await axios.post('/logout');
    window.location.href = '/login';
  } catch (e) {
    window.location.href = '/login';
  }
};

const startQuiz = (id) => {
  window.location.href = `/quiz?id=${id}`;
};

onMounted(async () => {
  try {
    const userRes = await axios.get('/api/user');
    user.value = userRes.data;

    const rankRes = await axios.get('/api/ranking');
    ranking.value = rankRes.data;

    const catRes = await axios.get('/api/categories');
    categories.value = catRes.data;
  } catch (error) {
    console.error("Erro", error);
  }
});
</script>