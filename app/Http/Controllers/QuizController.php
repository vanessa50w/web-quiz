<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function start()
    {
        $questions = Question::inRandomOrder()
            ->take(10)
            ->with('options')
            ->get()
            ->map(function ($question) {
                return [
                    'id' => $question->id,
                    'statement' => $question->statement,
                    'options' => $question->options->map(function ($option) {
                        return [
                            'id' => $option->id,
                            'text' => $option->text,
                        ];
                    }),
                ];
            });

        return response()->json([
            'questions' => $questions,
        ]);
    }

    public function submit(Request $request)
    {
        $request->validate([
            'answers' => 'required|array',
            'answers.*.question_id' => 'required|exists:questions,id',
            'answers.*.option_id' => 'required|exists:options,id',
            'total_time' => 'required|integer',
        ]);

        $score = 0;
        $results = [];

        foreach ($request->answers as $answer) {
            $question = Question::with('options')->find($answer['question_id']);
            $selectedOption = $question->options->firstWhere('id', $answer['option_id']);
            $correctOption = $question->options->firstWhere('is_correct', true);

            $isCorrect = $selectedOption && $selectedOption->is_correct;
            
            if ($isCorrect) {
                $score++;
            }

            $results[] = [
                'question_id' => $question->id,
                'question' => $question->statement,
                'selected_option' => $selectedOption ? $selectedOption->text : null,
                'correct_option' => $correctOption ? $correctOption->text : null,
                'is_correct' => $isCorrect,
            ];
        }

        $attempt = QuizAttempt::create([
            'user_id' => $request->user()->id,
            'score' => $score,
            'total_time' => $request->total_time,
        ]);

        return response()->json([
            'score' => $score,
            'total_questions' => count($request->answers),
            'percentage' => round(($score / count($request->answers)) * 100, 2),
            'total_time' => $request->total_time,
            'results' => $results,
        ]);
    }

    public function ranking()
    {
        $ranking = QuizAttempt::with('user')
            ->orderBy('score', 'desc')
            ->orderBy('total_time', 'asc')
            ->take(10)
            ->get()
            ->map(function ($attempt, $index) {
                return [
                    'position' => $index + 1,
                    'user_name' => $attempt->user->name,
                    'score' => $attempt->score,
                    'total_time' => $attempt->total_time,
                    'created_at' => $attempt->created_at->format('d/m/Y H:i'),
                ];
            });

        return response()->json([
            'ranking' => $ranking,
        ]);
    }

    public function myAttempts(Request $request)
    {
        $attempts = QuizAttempt::where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($attempt) {
                return [
                    'id' => $attempt->id,
                    'score' => $attempt->score,
                    'total_time' => $attempt->total_time,
                    'created_at' => $attempt->created_at->format('d/m/Y H:i'),
                ];
            });

        return response()->json([
            'attempts' => $attempts,
        ]);
    }
}
