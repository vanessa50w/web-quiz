<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionManagementController extends Controller
{
    // 1. ADICIONAR PERGUNTA AO QUIZ
    public function store(Request $request, $quizId)
    {
        // Garante que o quiz pertence ao usuário logado
        $quiz = Auth::user()->quizzes()->findOrFail($quizId);

        $request->validate([
            'statement' => 'required|string',
            'time_limit' => 'required|integer|min:5',
            'points' => 'required|integer|min:0',
            // Validação das opções (precisa de 4)
            'options' => 'required|array|min:2',
            'options.*.text' => 'required|string',
            'options.*.is_correct' => 'required|boolean',
        ]);

        // Cria a pergunta
        $question = $quiz->questions()->create([
            'statement' => $request->statement,
            'time_limit' => $request->time_limit,
            'points' => $request->points,
        ]);

        // Cria as opções
        foreach ($request->options as $optionData) {
            $question->options()->create($optionData);
        }

        return response()->json([
            'message' => 'Pergunta adicionada!',
            'question' => $question->load('options')
        ], 201);
    }

    // 2. DELETAR PERGUNTA
    public function destroy($id)
    {
        // Busca a pergunta e verifica se o dono do quiz é o usuário logado
        $question = Question::whereHas('quiz', function($query) {
            $query->where('user_id', Auth::id());
        })->findOrFail($id);

        $question->delete();

        return response()->json(['message' => 'Pergunta removida']);
    }

    public function index($quizId)
    {
        // Garante que o quiz é do usuário logado
        $quiz = Auth::user()->quizzes()->findOrFail($quizId);
        
        // Retorna as perguntas com as opções
        return response()->json($quiz->questions()->with('options')->get());
    }
}