<template>
  <div class="min-h-screen bg-gradient-to-br from-purple-700 via-indigo-800 to-blue-900 flex flex-col items-center justify-center p-6 text-white text-center">
    
    <div class="max-w-2xl z-10">
      <div class="text-6xl mb-4 animate-bounce">🧠</div>
      
      <h1 class="text-5xl md:text-7xl font-black mb-6 tracking-tight drop-shadow-lg">
        QUIZ MASTER
      </h1>
      
      <p class="text-xl text-purple-100 mb-12 font-light">
        Teste seus conhecimentos e suba no ranking global.
      </p>

      <div class="flex flex-col sm:flex-row gap-4 justify-center w-full max-w-md mx-auto">
        <a href="/login" class="w-full px-8 py-4 bg-white text-purple-800 font-bold rounded-xl shadow-lg hover:scale-105 transition-transform">
          ENTRAR
        </a>
        
        <a href="/register" class="w-full px-8 py-4 bg-transparent border-2 border-white text-white font-bold rounded-xl hover:bg-white/10 hover:scale-105 transition-transform">
          CRIAR CONTA
        </a>
      </div>
    </div>

    <footer class="absolute bottom-6 text-white/40 text-sm">
      © 2025 Quiz Master
    </footer>
  </div>
</template>