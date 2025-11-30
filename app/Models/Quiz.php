<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    // Campos que podem ser preenchidos
    protected $fillable = ['user_id', 'title', 'description', 'slug','is_published', 'is_official'];

    // Dono do Quiz
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // O Quiz tem muitas perguntas
    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    // O Quiz tem muitas tentativas de jogadores (para o Ranking)
    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }
}