<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Str; // Importante para criar o slug (URL amigável)
use Illuminate\Support\Facades\Auth;

class QuizManagementController extends Controller
{
    // 1. LISTAR MEUS QUIZZES
    public function index()
    {
        // Pega apenas os quizzes criados pelo usuário logado
        // 'withCount' é um truque legal para já saber quantas perguntas o quiz tem
        $quizzes = Auth::user()->quizzes()->withCount('questions')->latest()->get();

        return response()->json($quizzes);
    }

    // 2. CRIAR NOVO QUIZ
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Gera um slug único (ex: "matematica-basica-123abc45")
        $slug = Str::slug($request->title) . '-' . substr(md5(uniqid()), 0, 6);

        $quiz = Auth::user()->quizzes()->create([
            'title' => $request->title,
            'description' => $request->description,
            'slug' => $slug,
        ]);

        return response()->json([
            'message' => 'Quiz criado com sucesso!',
            'quiz' => $quiz
        ], 201);
    }

    // 3. VER DETALHES DE UM QUIZ (Para editar)
    public function show($id)
    {
        // Busca o quiz, mas garante que pertence ao usuário logado
        $quiz = Auth::user()->quizzes()->with('questions.options')->findOrFail($id);

        return response()->json($quiz);
    }

    // 4. DELETAR QUIZ
    public function destroy($id)
    {
        $quiz = Auth::user()->quizzes()->findOrFail($id);
        $quiz->delete();

        return response()->json(['message' => 'Quiz deletado com sucesso']);
    }

    public function createDraft()
    {
        // Cria um quiz vazio no banco vinculado ao usuário
        $quiz = Auth::user()->quizzes()->create([
            'title' => 'Novo Quiz (Sem Título)', // Título provisório
            'description' => '',
            // Gera um slug temporário único para não dar erro no banco
            'slug' => 'draft-' . uniqid() 
        ]);

        // Retorna o ID para o frontend poder redirecionar para /quiz-editor/{id}
        return response()->json($quiz);
    }

    // 2. ATUALIZAR DADOS BÁSICOS (Chamado pelos botões de Salvar)
    public function update(Request $request, $id)
    {
        // Busca o quiz (garantindo que é do usuário logado)
        $quiz = Auth::user()->quizzes()->findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Atualiza os dados
        $quiz->update([
            'title' => $request->title,
            'description' => $request->description,
            // Aqui poderíamos atualizar o slug também se quisesse, mas não é crítico agora
        ]);

        return response()->json(['message' => 'Quiz salvo com sucesso!']);
    }

    public function togglePublish($id)
    {
        $quiz = Auth::user()->quizzes()->findOrFail($id);
        
        // Inverte o status atual
        $quiz->update([
            'is_published' => !$quiz->is_published
        ]);

        return response()->json([
            'message' => $quiz->is_published ? 'Quiz Publicado!' : 'Quiz Ocultado.',
            'is_published' => $quiz->is_published
        ]);
    }
}