<template>
  <div class="w-full max-w-md bg-[#F3F0EA] rounded-3xl p-6 shadow-xl relative overflow-hidden">
    
    <div class="flex justify-between items-center mb-6">
      <div class="flex items-center bg-white px-3 py-1 rounded-full shadow-sm">
        <span class="text-blue-600 mr-2 font-bold">💎</span>
        <span class="font-bold text-gray-800 font-mono">Quiz</span>
      </div>
      <div class="text-gray-400 font-bold text-xs uppercase tracking-wider">Web Quiz #1</div>
      <button class="text-gray-400 hover:text-gray-600 font-bold">✕</button>
    </div>

    <div class="w-full bg-gray-200 rounded-full h-2 mb-8">
      <div 
        class="bg-[#2DCA72] h-2 rounded-full transition-all duration-500" 
        :style="{ width: progress + '%' }"
      ></div>
    </div>

    <h2 class="text-xl font-extrabold text-[#1A253A] mb-6 leading-snug">
      {{ question.statement }}
    </h2>

    <div class="space-y-3 mb-8">
      <button
        v-for="(option, index) in question.options"
        :key="option.id"
        @click="selectOption(option.id)"
        :class="[
          'w-full flex items-center p-4 rounded-2xl border-2 transition-all duration-200 group',
          selectedId === option.id
            ? 'bg-white border-[#2DCA72] shadow-md' // Selecionado
            : 'bg-white border-transparent shadow-sm hover:border-gray-200' // Normal
        ]"
      >
        <div 
          :class="[
            'w-8 h-8 rounded-full flex items-center justify-center mr-4 font-bold text-sm transition-colors',
            selectedId === option.id 
              ? 'bg-[#2DCA72] text-white' 
              : 'bg-gray-100 text-gray-500 group-hover:bg-gray-200'
          ]"
        >
          <span v-if="selectedId === option.id">✓</span>
          <span v-else>{{ String.fromCharCode(65 + index) }}</span>
        </div>
        
        <span class="font-bold text-gray-700 text-left">{{ option.text }}</span>
      </button>
    </div>

    <button
      @click="confirmAnswer"
      :disabled="!selectedId"
      :class="[
        'w-full py-4 rounded-2xl font-black text-sm uppercase tracking-widest transition-all transform active:scale-95',
        selectedId
          ? 'bg-[#2DCA72] text-white shadow-lg shadow-green-200 cursor-pointer hover:bg-green-500'
          : 'bg-gray-300 text-gray-500 cursor-not-allowed'
      ]"
    >
      Continuar
    </button>

  </div>
</template>

<script setup>
import { ref } from 'vue';

// Recebemos a pergunta e o progresso (para a barra verde)
const props = defineProps(['question', 'totalQuestions', 'currentIndex']);
const emit = defineEmits(['confirm']);

const selectedId = ref(null);

// Calcula a porcentagem para a barra de progresso
const progress = ((props.currentIndex + 1) / props.totalQuestions) * 100;

const selectOption = (id) => {
  selectedId.value = id;
};

const confirmAnswer = () => {
  if (selectedId.value) {
    // Emite o evento para o pai (QuizView) avançar
    emit('confirm', selectedId.value);
    selectedId.value = null; // Reseta seleção
  }
};
</script>