<template>
  <div class="bg-white rounded-lg shadow-xl p-8 max-w-3xl w-full">
    <div class="mb-6">
      <div class="flex justify-between items-center mb-4">
        <span class="text-sm font-semibold text-purple-600">
          Questão {{ currentIndex + 1 }} de {{ totalQuestions }}
        </span>
        <div class="w-full max-w-xs ml-4">
          <div class="bg-gray-200 rounded-full h-2">
            <div
              class="bg-purple-600 h-2 rounded-full transition-all duration-300"
              :style="{ width: `${((currentIndex + 1) / totalQuestions) * 100}%` }"
            ></div>
          </div>
        </div>
      </div>

      <h3 class="text-2xl font-bold text-gray-800 mb-6">
        {{ question.statement }}
      </h3>
    </div>

    <div class="space-y-3">
      <button
        v-for="option in question.options"
        :key="option.id"
        @click="selectOption(option.id)"
        :class="[
          'w-full text-left p-4 rounded-lg border-2 transition-all duration-200',
          selectedOption === option.id
            ? 'border-purple-600 bg-purple-50 shadow-md'
            : 'border-gray-300 hover:border-purple-400 hover:bg-purple-50',
        ]"
      >
        <div class="flex items-center">
          <div
            :class="[
              'w-5 h-5 rounded-full border-2 mr-3 flex items-center justify-center',
              selectedOption === option.id
                ? 'border-purple-600 bg-purple-600'
                : 'border-gray-400',
            ]"
          >
            <div
              v-if="selectedOption === option.id"
              class="w-2 h-2 bg-white rounded-full"
            ></div>
          </div>
          <span class="text-gray-800">{{ option.text }}</span>
        </div>
      </button>
    </div>

    <div class="mt-8 flex justify-between">
      <button
        v-if="currentIndex > 0"
        @click="$emit('previous')"
        class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300 transition-colors"
      >
        ← Anterior
      </button>
      <div v-else></div>

      <button
        @click="handleNext"
        :disabled="!selectedOption"
        class="px-6 py-3 bg-purple-600 text-white rounded-lg font-semibold hover:bg-purple-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
      >
        {{ isLastQuestion ? 'Finalizar' : 'Próxima →' }}
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
  question: {
    type: Object,
    required: true,
  },
  currentIndex: {
    type: Number,
    required: true,
  },
  totalQuestions: {
    type: Number,
    required: true,
  },
  savedAnswer: {
    type: Number,
    default: null,
  },
});

const emit = defineEmits(['next', 'previous', 'answer']);

const selectedOption = ref(props.savedAnswer);

watch(() => props.savedAnswer, (newVal) => {
  selectedOption.value = newVal;
});

const isLastQuestion = props.currentIndex === props.totalQuestions - 1;

const selectOption = (optionId) => {
  selectedOption.value = optionId;
};

const handleNext = () => {
  if (selectedOption.value) {
    emit('answer', {
      question_id: props.question.id,
      option_id: selectedOption.value,
    });
    emit('next');
  }
};
</script>
