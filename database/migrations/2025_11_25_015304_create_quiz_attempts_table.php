<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // NOVO: Precisamos saber qual quiz foi jogado para gerar o ranking dele
            $table->foreignId('quiz_id')->constrained()->onDelete('cascade');
            
            $table->integer('score');
            $table->integer('total_time');
            $table->timestamps();

            // Índice para o ranking ficar rápido
            $table->index(['quiz_id', 'score', 'total_time']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_attempts');
    }
};
