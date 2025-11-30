<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz; // Importante
use App\Models\Question;
use App\Models\Option;
use App\Models\QuizAttempt;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    // 1. INICIAR O JOGO (CORRIGIDO)
    public function start($id)
    {
        $quiz = \App\Models\Quiz::findOrFail($id);

        $questions = $quiz->questions()
            ->with('options')
            ->inRandomOrder()
            ->take(10)
            ->get();
        
        $questions->each(function ($q) {
            $q->options->makeHidden('is_correct');
        });

        return response()->json([
            'quiz_title' => $quiz->title,
            'questions' => $questions
        ]);
    }

    // ... (Mantenha os métodos submit e ranking como estão)
    // Vou colar o submit aqui só para garantir que você tenha o arquivo completo se quiser substituir tudo

    public function submit(Request $request)
    {
        $userAnswers = $request->input('answers'); 
        
        $totalScore = 0;
        $correctCount = 0;
        $wrongCount = 0;
        // Variável para guardar o ID do quiz jogado
        $quizId = null;

        foreach ($userAnswers as $answer) {
            $question = Question::find($answer['question_id']);
            $option = Option::find($answer['option_id']);
            
            if ($question) {
                // Captura o ID do quiz para salvar no histórico depois
                $quizId = $question->quiz_id;
            }

            if ($question && $option && $option->is_correct) {
                $correctCount++;
                
                // Lógica de Pontuação Dinâmica
                $timeTaken = $answer['time_taken'];
                $timeLimit = $question->time_limit;
                $basePoints = $question->points;
                
                $safeZone = $timeLimit * 0.15;

                if ($timeTaken <= $safeZone) {
                    $points = $basePoints;
                } else {
                    $overtime = $timeTaken - $safeZone;
                    $penaltyPerSecond = $basePoints * 0.05;
                    $totalPenalty = $overtime * $penaltyPerSecond;
                    $points = max(0, $basePoints - $totalPenalty);
                }
                
                $totalScore += (int) $points;
            } else {
                $wrongCount++;
            }
        }

        // Salva o resultado vinculado ao Quiz correto
        if ($quizId) {
            QuizAttempt::create([
                'user_id' => Auth::id(),
                'quiz_id' => $quizId, // <--- Importante para o Ranking por Quiz
                'score' => $totalScore,
                'total_time' => collect($userAnswers)->sum('time_taken')
            ]);
        }

        return response()->json([
            'message' => 'Quiz finalizado!',
            'results' => [
                'score' => $totalScore,
                'correct' => $correctCount,
                'wrong' => $wrongCount,
            ]
        ]);
    }

    public function ranking()
    {
        // Ranking Geral (Top 10 de todos os tempos)
        $ranking = QuizAttempt::with('user')
            ->orderByDesc('score')
            ->orderBy('total_time')
            ->take(10)
            ->get();

        return response()->json($ranking);
    }
}