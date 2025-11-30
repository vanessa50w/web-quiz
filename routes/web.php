<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\QuizController; // <--- ADICIONE ISSO

// 1. Rota Principal
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('quiz');
    }
    return view('home');
})->name('home');

// 2. Rotas de Visitantes
Route::middleware('guest')->group(function () {
    Route::get('/login', function () { return view('login'); })->name('login');
    Route::get('/register', function () { return view('register'); })->name('register');
    
    // Ações de Auth
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});

// 3. Rotas Protegidas (SÓ LOGADO)
Route::middleware('auth')->group(function () {
    
    // Telas
    Route::get('/quiz', function () { return view('quiz'); })->name('quiz');
    
    // Ações
    Route::post('/logout', [AuthController::class, 'logout']);

    // --- DADOS DO JOGO (Movidos da API para cá) ---
    // Agora eles compartilham a sessão de login!
    
    Route::get('/api/user', function () { return Auth::user(); });
    Route::get('/api/quiz/start', [QuizController::class, 'start']);
    Route::post('/api/quiz/submit', [QuizController::class, 'submit']);
    Route::get('/api/ranking', [QuizController::class, 'ranking']);
});