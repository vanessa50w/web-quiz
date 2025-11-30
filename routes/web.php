<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\QuizController; // <--- ADICIONE ISSO

// 1. Rota Principal
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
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

    Route::get('/api/my-quizzes', [App\Http\Controllers\QuizManagementController::class, 'index']);
    
    // Criar novo quiz
    Route::post('/api/quizzes', [App\Http\Controllers\QuizManagementController::class, 'store']);
    
    // Ver detalhes de um quiz
    Route::get('/api/quizzes/{id}', [App\Http\Controllers\QuizManagementController::class, 'show']);
    
    // Deletar quiz
    Route::delete('/api/quizzes/{id}', [App\Http\Controllers\QuizManagementController::class, 'destroy']);

    Route::post('/api/quizzes/{id}/questions', [App\Http\Controllers\QuestionManagementController::class, 'store']);
    
    // Deletar uma pergunta
    Route::delete('/api/questions/{id}', [App\Http\Controllers\QuestionManagementController::class, 'destroy']);

    Route::get('/my-quizzes', function () {
        return view('my-quizzes');
    })->name('my-quizzes');

    // Rota do Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard'); // Abre dashboard.blade.php
    })->name('dashboard');

    // Listar perguntas de um quiz para edição
    Route::get('/api/quizzes/{id}/questions', [App\Http\Controllers\QuestionManagementController::class, 'index']);

    // Rota do Editor (recebe o ID do quiz)
Route::get('/quiz-editor/{id}', function () {
    return view('quiz-editor');
});

Route::post('/api/quizzes/draft', [App\Http\Controllers\QuizManagementController::class, 'createDraft']);
    
    // 2. Atualizar Título e Descrição (Usado pelo botão Salvar do editor)
    Route::put('/api/quizzes/{id}', [App\Http\Controllers\QuizManagementController::class, 'update']);

    Route::get('/api/categories', function () {
        return \App\Models\Quiz::where('is_official', true)->withCount('questions')->get();
    });

    Route::get('/api/quiz/{id}/start', [App\Http\Controllers\QuizController::class, 'start']);

    Route::get('/api/categories', function () {
        return \App\Models\Quiz::where('is_official', true)
            ->orWhere('is_published', true) // <--- AGORA TRAZ OS PUBLICADOS TAMBÉM
            ->withCount('questions')
            ->with('user') // Traz o nome do criador para mostrarmos
            ->latest()
            ->get();
    });

    Route::get('/api/quiz/{id}/start', [App\Http\Controllers\QuizController::class, 'start']);

    Route::patch('/api/quizzes/{id}/publish', [App\Http\Controllers\QuizManagementController::class, 'togglePublish']);
    
    // Ações
    Route::post('/logout', [AuthController::class, 'logout']);

    // --- DADOS DO JOGO (Movidos da API para cá) ---
    // Agora eles compartilham a sessão de login!
    
    Route::get('/api/user', function () { return Auth::user(); });
    Route::get('/api/quiz/start', [QuizController::class, 'start']);
    Route::post('/api/quiz/submit', [QuizController::class, 'submit']);
    Route::get('/api/ranking', [QuizController::class, 'ranking']);
});