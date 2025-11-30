<template>
  <div class="min-h-screen bg-gray-50 pb-32">
    
    <nav class="bg-white border-b px-6 py-4 flex justify-between items-center sticky top-0 z-20 shadow-sm">
      <div class="flex items-center gap-3">
        <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded text-xs font-bold uppercase tracking-wider">Editor</span>
        <h1 class="text-lg font-bold text-gray-700 truncate max-w-xs md:max-w-md">
          {{ quizData.title || 'Sem título' }}
        </h1>
      </div>
      
      <div class="flex gap-3">
        <button 
          @click="discard" 
          class="text-red-500 hover:text-red-700 font-bold text-sm px-4 py-2 hover:bg-red-50 rounded-lg transition"
        >
          Descartar
        </button>
        
        <button 
          @click="saveAndCreateNew" 
          :disabled="saving"
          class="text-gray-600 hover:text-purple-600 font-bold text-sm px-4 py-2 border-r border-gray-200 hidden md:block"
        >
          {{ saving ? 'Salvando...' : 'Salvar e Criar Outro' }}
        </button>
        
        <button 
          @click="saveAndExit" 
          :disabled="saving"
          class="bg-green-500 text-white px-6 py-2 rounded-lg font-bold hover:bg-green-600 shadow-sm transition flex items-center gap-2 disabled:opacity-50"
        >
          <span>{{ saving ? 'Salvando...' : 'Salvar Quiz' }}</span>
        </button>
      </div>
    </nav>

    <div class="container mx-auto px-4 max-w-6xl mt-8">
      
      <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-8">
        <h2 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Configurações Principais</h2>
        <div class="grid md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Título do Quiz</label>
            <input 
              v-model="quizData.title" 
              type="text" 
              class="w-full p-3 bg-gray-50 rounded-xl border border-gray-200 focus:border-purple-500 outline-none font-bold text-lg text-gray-800 placeholder-gray-300"
              placeholder="Ex: História da Arte"
            >
          </div>
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Descrição Curta</label>
            <input 
              v-model="quizData.description" 
              type="text" 
              class="w-full p-3 bg-gray-50 rounded-xl border border-gray-200 focus:border-purple-500 outline-none text-gray-600"
              placeholder="Ex: Teste seus conhecimentos sobre o Renascimento..."
            >
          </div>
        </div>
      </div>

      <div class="grid lg:grid-cols-12 gap-8">
        
        <div class="lg:col-span-4">
          <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 sticky top-24">
            <h2 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Adicionar Pergunta</h2>
            
            <form @submit.prevent="addQuestion" class="space-y-4">
              
              <div>
                <textarea 
                  v-model="form.statement" 
                  rows="3" 
                  class="w-full p-3 bg-gray-50 rounded-xl border border-gray-200 outline-none focus:border-purple-500 resize-none font-medium" 
                  placeholder="Digite a pergunta aqui..." 
                  required
                ></textarea>
              </div>

              <div class="grid grid-cols-2 gap-3">
                <div>
                  <label class="text-xs font-bold text-gray-500 uppercase">Tempo (seg)</label>
                  <input v-model="form.time_limit" type="number" min="5" class="w-full p-2 bg-gray-50 rounded-lg border outline-none font-mono">
                </div>
                <div>
                  <label class="text-xs font-bold text-gray-500 uppercase">Pontos</label>
                  <input v-model="form.points" type="number" step="100" class="w-full p-2 bg-gray-50 rounded-lg border outline-none font-mono">
                </div>
              </div>

              <div class="space-y-2 pt-2">
                <div class="flex justify-between items-center">
                  <label class="text-xs font-bold text-gray-500 uppercase">Alternativas</label>
                  <span class="text-[10px] text-purple-600 font-bold bg-purple-50 px-2 py-0.5 rounded">Marque a correta</span>
                </div>
                
                <div v-for="(opt, i) in form.options" :key="i" class="flex items-center gap-2 group">
                  <input 
                    type="radio" 
                    name="correct" 
                    :checked="opt.is_correct" 
                    @change="setCorrect(i)" 
                    class="w-4 h-4 accent-purple-600 cursor-pointer"
                    title="Marcar como correta"
                  >
                  <input 
                    v-model="opt.text" 
                    type="text" 
                    class="flex-1 p-2 text-sm bg-gray-50 rounded border border-transparent focus:bg-white focus:border-purple-500 outline-none transition" 
                    :placeholder="`Opção ${i+1}`" 
                    required
                  >
                </div>
              </div>

              <button 
                type="submit" 
                :disabled="loading" 
                class="w-full py-3 bg-purple-600 text-white font-bold rounded-xl hover:bg-purple-700 transition shadow-lg shadow-purple-100 disabled:opacity-50 mt-4"
              >
                {{ loading ? 'Adicionando...' : '+ Adicionar Pergunta' }}
              </button>
            </form>
          </div>
        </div>

        <div class="lg:col-span-8 space-y-4">
          <div class="flex justify-between items-end mb-2">
            <h2 class="text-xs font-bold text-gray-400 uppercase tracking-widest">Perguntas Criadas ({{ questions.length }})</h2>
          </div>
          
          <div v-if="questions.length === 0" class="text-center py-12 bg-white rounded-2xl border-2 border-dashed border-gray-200">
            <div class="text-4xl mb-2 opacity-30">📝</div>
            <p class="text-gray-400">Seu quiz ainda não tem perguntas.</p>
            <p class="text-xs text-gray-300">Use o formulário ao lado para começar.</p>
          </div>

          <div v-for="(q, index) in questions" :key="q.id" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:border-purple-200 transition group relative">
            
            <div class="flex justify-between items-start mb-4">
              <div class="flex gap-4">
                <span class="bg-gray-100 text-gray-500 w-8 h-8 flex items-center justify-center rounded-lg text-sm font-bold">{{ index + 1 }}</span>
                <div>
                  <h3 class="font-bold text-gray-800 text-lg leading-tight">{{ q.statement }}</h3>
                  <div class="flex gap-4 mt-2 text-xs font-bold text-gray-400">
                    <span class="flex items-center gap-1">⏱️ {{ q.time_limit }}s</span>
                    <span class="flex items-center gap-1">💎 {{ q.points }} pts</span>
                  </div>
                </div>
              </div>
              <button 
                @click="deleteQuestion(q.id)" 
                class="text-gray-300 hover:text-red-500 bg-gray-50 hover:bg-red-50 p-2 rounded-lg transition" 
                title="Excluir Pergunta"
              >
                🗑️
              </button>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pl-12">
              <div v-for="opt in q.options" :key="opt.id" 
                   class="text-xs p-2.5 rounded border flex items-center gap-2"
                   :class="opt.is_correct ? 'bg-green-50 border-green-200 text-green-700 font-bold' : 'bg-gray-50 border-gray-100 text-gray-500'">
                <span v-if="opt.is_correct">✅</span>
                <span v-else class="w-4"></span>
                {{ opt.text }}
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import axios from 'axios';

const quizId = window.location.pathname.split('/').pop(); // Pega ID da URL
const quizData = ref({ title: '', description: '' });
const questions = ref([]);
const loading = ref(false);
const saving = ref(false);

// Estado do formulário de nova pergunta
const form = reactive({
  statement: '',
  time_limit: 30,
  points: 1000,
  options: [
    { text: '', is_correct: true },
    { text: '', is_correct: false },
    { text: '', is_correct: false },
    { text: '', is_correct: false }
  ]
});

// --- CARREGAR DADOS ---
const loadData = async () => {
  try {
    // Busca dados do Quiz (Título/Desc)
    const resQuiz = await axios.get(`/api/quizzes/${quizId}`);
    quizData.value = resQuiz.data;
    
    // Busca perguntas
    const resQuestions = await axios.get(`/api/quizzes/${quizId}/questions`);
    questions.value = resQuestions.data;
  } catch (e) {
    console.error("Erro ao carregar dados", e);
  }
};

// --- LÓGICA DE PERGUNTAS ---
const setCorrect = (index) => {
  form.options.forEach((opt, i) => opt.is_correct = (i === index));
};

const addQuestion = async () => {
  loading.value = true;
  try {
    await axios.post(`/api/quizzes/${quizId}/questions`, form);
    
    // Resetar formulário
    form.statement = '';
    form.options.forEach(opt => opt.text = '');
    form.options[0].is_correct = true;
    setCorrect(0);
    
    // Recarregar lista
    const res = await axios.get(`/api/quizzes/${quizId}/questions`);
    questions.value = res.data;
  } catch (e) {
    alert("Erro ao salvar pergunta. Verifique os campos.");
  } finally {
    loading.value = false;
  }
};

const deleteQuestion = async (id) => {
  if(!confirm("Tem certeza que deseja apagar esta pergunta?")) return;
  try {
    await axios.delete(`/api/questions/${id}`);
    // Remove da lista visualmente
    questions.value = questions.value.filter(q => q.id !== id);
  } catch (e) {
    alert("Erro ao deletar.");
  }
};

// --- BOTÕES DE AÇÃO DO TOPO ---

// 1. SALVAR E SAIR
const saveAndExit = async () => {
  saving.value = true;
  try {
    await axios.put(`/api/quizzes/${quizId}`, quizData.value);
    window.location.href = '/my-quizzes';
  } catch (e) {
    alert("Erro ao salvar quiz.");
  } finally {
    saving.value = false;
  }
};

// 2. SALVAR E CRIAR OUTRO
const saveAndCreateNew = async () => {
  saving.value = true;
  try {
    // Salva o atual
    await axios.put(`/api/quizzes/${quizId}`, quizData.value);
    
    // Cria um novo rascunho
    const res = await axios.post('/api/quizzes/draft');
    
    // Redireciona para o novo ID
    window.location.href = `/quiz-editor/${res.data.id}`;
  } catch (e) {
    alert("Erro ao processar.");
  } finally {
    saving.value = false;
  }
};

// 3. DESCARTAR (Apaga tudo e sai)
const discard = async () => {
  if(!confirm("Isso apagará o quiz inteiro e todas as perguntas. Tem certeza?")) return;
  
  try {
    await axios.delete(`/api/quizzes/${quizId}`);
    window.location.href = '/my-quizzes';
  } catch (e) {
    alert("Erro ao descartar.");
  }
};

onMounted(loadData);
</script>