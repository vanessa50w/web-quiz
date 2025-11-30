<template>
  <div class="flex items-center gap-2 bg-white px-4 py-2 rounded-full shadow-sm border-2 border-purple-100">
    <span class="text-lg animate-pulse">⏳</span>
    
    <span class="font-mono text-xl font-bold text-purple-700 min-w-[3.5rem] text-center">
      {{ formattedTime }}
    </span>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';

const seconds = ref(0);
let intervalId = null;

// Lógica para formatar: 65s vira "01:05"
const formattedTime = computed(() => {
  const m = Math.floor(seconds.value / 60).toString().padStart(2, '0');
  const s = (seconds.value % 60).toString().padStart(2, '0');
  return `${m}:${s}`;
});

// Começa a contar assim que aparece na tela
onMounted(() => {
  intervalId = setInterval(() => {
    seconds.value++;
  }, 1000);
});

// Para de contar se o componente for destruído (ex: sair da página)
onUnmounted(() => {
  if (intervalId) clearInterval(intervalId);
});

// Função para parar o timer manualmente (usada quando o quiz acaba)
const stopTimer = () => {
  if (intervalId) clearInterval(intervalId);
};

// EXPOSE: Isso é crucial!
// Permite que o componente PAI (QuizView) acesse a variável 'seconds' e a função 'stopTimer'
defineExpose({
  seconds,
  stopTimer
});
</script>