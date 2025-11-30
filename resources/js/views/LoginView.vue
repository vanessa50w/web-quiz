<template>
  <div class="min-h-screen bg-gray-100 flex items-center justify-center p-4">
    <div class="bg-white p-8 rounded-3xl shadow-xl w-full max-w-sm">
      <h1 class="text-2xl font-bold text-center text-gray-800 mb-8">Login</h1>
      
      <form @submit.prevent="handleLogin" class="space-y-4">
        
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
          placeholder="Senha"
          required
        >
        
        <button 
          type="submit" 
          :disabled="loading"
          class="block w-full py-3 bg-purple-600 text-white rounded-xl font-bold text-center hover:bg-purple-700 transition disabled:opacity-50"
        >
          {{ loading ? 'ENTRANDO...' : 'ENTRAR' }}
        </button>

        <p v-if="errorMessage" class="text-red-500 text-sm text-center font-bold">
          {{ errorMessage }}
        </p>
      </form>

      <div class="mt-6 text-center text-sm">
        <span class="text-gray-500">Não tem conta? </span>
        <a href="/register" class="text-purple-600 font-bold hover:underline">Criar conta</a>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import axios from 'axios';

const loading = ref(false);
const errorMessage = ref('');

const form = reactive({
  email: '',
  password: ''
});

const handleLogin = async () => {
  loading.value = true;
  errorMessage.value = '';

  try {
    // 1. Tenta fazer login na API que criamos
    await axios.post('/login', form);
    
    // 2. Se der certo, manda para o jogo!
    window.location.href = '/dashboard';

  } catch (error) {
    console.error(error);
    errorMessage.value = "Email ou senha incorretos.";
  } finally {
    loading.value = false;
  }
};
</script>