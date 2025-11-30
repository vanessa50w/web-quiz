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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            
            // A pergunta agora pertence a um Quiz!
            $table->foreignId('quiz_id')->constrained()->onDelete('cascade');
            
            $table->text('statement');
            
            // Configurações individuais por pergunta (Seu requisito)
            $table->integer('time_limit')->default(20); // Tempo em segundos
            $table->integer('points')->default(1000);   // Pontos se acertar
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
