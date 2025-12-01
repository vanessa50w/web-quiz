<template>
  <div class="text-center">
    <div class="text-4xl font-bold" :class="timeClass">
      {{ formattedTime }}
    </div>
    <div class="text-sm text-gray-600 mt-1">Tempo decorrido</div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';

const emit = defineEmits(['update']);

const seconds = ref(0);
let interval = null;

const formattedTime = computed(() => {
  const mins = Math.floor(seconds.value / 60);
  const secs = seconds.value % 60;
  return `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
});

const timeClass = computed(() => {
  if (seconds.value < 60) return 'text-green-600';
  if (seconds.value < 180) return 'text-yellow-600';
  return 'text-red-600';
});

onMounted(() => {
  interval = setInterval(() => {
    seconds.value++;
    emit('update', seconds.value);
  }, 1000);
});

onUnmounted(() => {
  if (interval) {
    clearInterval(interval);
  }
});

defineExpose({
  getTime: () => seconds.value,
});
</script>
