<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    // Atualizamos o fillable com os novos campos
    protected $fillable = ['quiz_id', 'statement', 'time_limit', 'points'];

    // Relacionamento: Pertence a um Quiz
    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    // Relacionamento: Tem muitas opções (mantém igual)
    public function options()
    {
        return $this->hasMany(Option::class);
    }
}
