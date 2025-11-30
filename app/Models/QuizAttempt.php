<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    // Adicionamos 'quiz_id' na lista permitida
    protected $fillable = ['user_id', 'quiz_id', 'score', 'total_time'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relacionamento: O resultado pertence a um Quiz específico
    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }
}