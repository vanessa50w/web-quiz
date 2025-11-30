<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Option;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    // 1. INICIAR O JOGO
    public function start()
    {
        // Pega 10 perguntas aleatórias com suas opções
        // 'makeHidden' esconde o campo 'is_correct' para o usuário não ver a resposta no inspecionar elemento
        $questions = Question::with('options')->inRandomOrder()->take(10)->get();
        
        // Esconde a resposta certa do frontend (Segurança)
        $questions->each(function ($q) {
            $q->options->makeHidden('is_correct');
        });

        return response()->json($questions);
    }

    // 2. ENVIAR RESPOSTAS E CORRIGIR (SUBMIT)
    public function submit(Request $request)
    {
        // O Front envia: { time_spent: 120, answers: [{question_id: 1, option_id: 2}, ...] }
        $userAnswers = $request->input('answers');
        $totalTime = $request->input('time_spent');
        
        $score = 0;
        $correctCount = 0;
        $wrongCount = 0;

        foreach ($userAnswers as $answer) {
            // Busca a opção escolhida no banco para ver se é a correta
            $option = Option::find($answer['option_id']);
            
            if ($option && $option->is_correct) {
                $score += 10; // 10 pontos por acerto
                $correctCount++;
            } else {
                $wrongCount++;
            }
        }

        // Salva o resultado no banco (Tabela quiz_attempts)
        $attempt = QuizAttempt::create([
            'user_id' => Auth::id(), // Pega o ID do usuário logado
            'score' => $score,
            'total_time' => $totalTime
        ]);

        return response()->json([
            'message' => 'Quiz finalizado!',
            'results' => [
                'score' => $score,
                'correct' => $correctCount,
                'wrong' => $wrongCount,
                'time' => $totalTime
            ]
        ]);
    }

    // 3. OBTER O RANKING
    public function ranking()
    {
        // Busca os 10 melhores resultados
        // Critério: Maior pontuação primeiro, Menor tempo de desempate
        $ranking = QuizAttempt::with('user') // Traz o nome do usuário junto
            ->orderByDesc('score')
            ->orderBy('total_time')
            ->take(10)
            ->get();

        return response()->json($ranking);
    }
}