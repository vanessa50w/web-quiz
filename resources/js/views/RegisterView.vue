<template>
  <div class="min-h-screen bg-gray-100 flex items-center justify-center p-4">
    <div class="bg-white p-8 rounded-3xl shadow-xl w-full max-w-sm">
      <h1 class="text-2xl font-bold text-center text-gray-800 mb-8">Criar Conta</h1>
      
      <form @submit.prevent="handleRegister" class="space-y-4">
        
        <input 
          v-model="form.name" 
          type="text" 
          class="w-full p-3 bg-gray-50 rounded-xl border border-gray-200 focus:border-purple-500 outline-none transition" 
          placeholder="Nome Completo"
          required
        >

        <input 
          v-model="form.email" 
          type="email" 
          class="w-full p-3 bg-gray-50 rounded-xl border border-gray-200 focus:border-purple-500 outline-none transition" 
          placeholder="Email"
          required
        >
        
        <input 
          v-model="form.password" 
          type="password" 
          class="w-full p-3 bg-gray-50 rounded-xl border border-gray-200 focus:border-purple-500 outline-none transition" 
          placeholder="Senha (min. 6 caracteres)"
          required
        >
        
        <button 
          type="submit" 
          :disabled="loading"
          class="block w-full py-3 bg-purple-600 text-white rounded-xl font-bold text-center hover:bg-purple-700 transition disabled:opacity-50"
        >
          {{ loading ? 'CRIANDO...' : 'CADASTRAR' }}
        </button>

        <p v-if="errorMessage" class="text-red-500 text-sm text-center font-bold">
          {{ errorMessage }}
        </p>
      </form>

      <div class="mt-6 text-center text-sm">
        <span class="text-gray-500">Já tem conta? </span>
        <a href="/login" class="text-purple-600 font-bold hover:underline">Fazer Login</a>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import axios from 'axios';

const loading = ref(false);
const errorMessage = ref('');

// Dados do formulário
const form = reactive({
  name: '',
  email: '',
  password: ''
});

const handleRegister = async () => {
  loading.value = true;
  errorMessage.value = '';

  try {
    // 1. Envia os dados para a API do Laravel
    await axios.post('/register', form);
    
    // 2. Se deu certo, o Laravel já loga automático.
    // Então mandamos direto para o Quiz!
    window.location.href = '/dashboard';

  } catch (error) {
    console.error(error);
    
    // Verifica se o erro veio da validação do Laravel (ex: email repetido)
    if (error.response && error.response.data.message) {
      errorMessage.value = error.response.data.message;
    } else {
      errorMessage.value = "Erro ao cadastrar. Tente novamente.";
    }
  } finally {
    loading.value = false;
  }
};
</script>