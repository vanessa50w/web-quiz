<template>
  <div class="min-h-screen bg-gray-50 pb-10">
    <nav class="bg-white shadow-sm px-6 py-4 flex justify-between items-center mb-8">
      <div class="flex items-center gap-4">
        <a href="/dashboard" class="text-gray-500 hover:text-purple-600 font-bold transition-colors">← Voltar ao Dashboard</a>
        <h1 class="text-xl font-bold text-purple-700 border-l-2 border-purple-200 pl-4">Meus Quizzes</h1>
      </div>
      <button @click="createDraft" :disabled="creating" class="bg-purple-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-purple-700 transition shadow-md flex items-center gap-2 disabled:opacity-70">
        <span v-if="creating">Criando...</span>
        <span v-else>+ Criar Novo Quiz</span>
      </button>
    </nav>

    <div class="container mx-auto px-4 max-w-5xl">
      <div v-if="quizzes.length > 0" class="grid gap-4">
        <div v-for="quiz in quizzes" :key="quiz.id" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between items-center hover:shadow-md transition group">
          
          <div class="mb-4 md:mb-0 w-full md:w-auto">
            <div class="flex items-center gap-3 mb-1">
              <h3 class="text-xl font-bold text-gray-800">{{ quiz.title }}</h3>
              
              <span v-if="quiz.is_published" class="bg-green-100 text-green-700 text-xs px-2 py-0.5 rounded font-bold uppercase tracking-wider border border-green-200">
                Publicado 🌍
              </span>
              <span v-else class="bg-gray-100 text-gray-500 text-xs px-2 py-0.5 rounded font-bold uppercase tracking-wider border border-gray-200">
                Rascunho 🔒
              </span>
            </div>
            
            <p class="text-gray-500 text-sm mb-2 max-w-xl truncate">{{ quiz.description || 'Sem descrição.' }}</p>
            <div class="flex items-center gap-4 text-xs font-bold text-gray-400">
              <span class="bg-gray-100 px-2 py-1 rounded text-gray-600">{{ quiz.questions_count }} Perguntas</span>
              <span>Criado em {{ new Date(quiz.created_at).toLocaleDateString() }}</span>
            </div>
          </div>
          
          <div class="flex items-center gap-2 w-full md:w-auto justify-end">
            
            <a 
              v-if="quiz.questions_count > 0" 
              :href="`/quiz?id=${quiz.id}`" 
              class="px-4 py-2 bg-indigo-50 text-indigo-600 rounded-lg font-bold hover:bg-indigo-100 text-sm border border-indigo-200 transition flex items-center gap-2"
              title="Jogar para testar"
            >
              <span>▶️</span> Testar
            </a>

            <button 
              @click="togglePublish(quiz)" 
              class="px-4 py-2 rounded-lg font-bold text-sm border transition flex items-center gap-2"
              :class="quiz.is_published ? 'bg-orange-50 text-orange-600 border-orange-200 hover:bg-orange-100' : 'bg-green-50 text-green-600 border-green-200 hover:bg-green-100'"
            >
              {{ quiz.is_published ? 'Ocultar' : 'Publicar' }}
            </button>

            <a :href="`/quiz-editor/${quiz.id}`" class="px-4 py-2 bg-blue-50 text-blue-600 rounded-lg font-bold hover:bg-blue-100 text-sm border border-blue-200 transition">
              Editar
            </a>
            
            <button @click="deleteQuiz(quiz.id)" class="px-3 py-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition">
              🗑️
            </button>
          </div>
        </div>
      </div>

      <div v-else class="text-center py-20 bg-white rounded-3xl border-2 border-dashed border-gray-200">
        <div class="text-6xl mb-4 grayscale opacity-50">📂</div>
        <p class="text-gray-400 mb-4">Você ainda não criou nenhum jogo.</p>
        <button @click="createDraft" class="text-purple-600 font-bold hover:underline">Criar o primeiro</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const quizzes = ref([]);
const creating = ref(false);

const fetchQuizzes = async () => {
  try {
    const res = await axios.get('/api/my-quizzes');
    quizzes.value = res.data;
  } catch (e) { console.error(e); }
};

const createDraft = async () => {
  creating.value = true;
  try {
    const res = await axios.post('/api/quizzes/draft');
    window.location.href = `/quiz-editor/${res.data.id}`;
  } catch (e) { alert("Erro ao criar."); } 
  finally { creating.value = false; }
};

const deleteQuiz = async (id) => {
  if (!confirm("Tem certeza?")) return;
  try {
    await axios.delete(`/api/quizzes/${id}`);
    quizzes.value = quizzes.value.filter(q => q.id !== id);
  } catch (e) { alert("Erro ao deletar."); }
};

const togglePublish = async (quiz) => {
  if (!quiz.is_published && quiz.questions_count === 0) {
    alert("Você não pode publicar um quiz sem perguntas!");
    return;
  }

  try {
    const res = await axios.patch(`/api/quizzes/${quiz.id}/publish`);
    quiz.is_published = !quiz.is_published;
    alert(res.data.message);
  } catch (e) {
    alert("Erro ao alterar status.");
  }
};

onMounted(fetchQuizzes);
</script>