<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Quiz;
use App\Models\Question;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        // === 1. TECNOLOGIA & DEV ===
        $tech = Quiz::create([
            'title' => 'Tecnologia & Dev',
            'description' => 'Domine o Fullstack! Perguntas sobre Laravel, Vue, Git e Web.',
            'slug' => 'tecnologia',
            'is_official' => true,
            'user_id' => null,
        ]);

        $techQuestions = [
            ['s' => 'Qual é a linguagem de programação base do Laravel?', 't' => 15, 'p' => 500, 'o' => [['Python', 0], ['Java', 0], ['PHP', 1], ['Ruby', 0]]],
            ['s' => 'No Vue.js, qual diretiva é usada para renderizar uma lista?', 't' => 15, 'p' => 500, 'o' => [['v-if', 0], ['v-for', 1], ['v-model', 0], ['v-bind', 0]]],
            ['s' => 'Qual comando do Git baixa um repositório remoto?', 't' => 15, 'p' => 500, 'o' => [['git push', 0], ['git commit', 0], ['git clone', 1], ['git pull', 0]]],
            ['s' => 'O que significa a sigla HTML?', 't' => 15, 'p' => 500, 'o' => [['HyperText Markup Language', 1], ['High Tech Modern Language', 0], ['Hyper Transfer Mark Log', 0], ['Home Tool Management Layer', 0]]],
            ['s' => 'Qual pasta do Laravel armazena configurações?', 't' => 15, 'p' => 500, 'o' => [['/public', 0], ['/routes', 0], ['/config', 1], ['/resources', 0]]],
            ['s' => 'Qual é o nome do ORM padrão do Laravel?', 't' => 20, 'p' => 1000, 'o' => [['Doctrine', 0], ['Eloquent', 1], ['Hibernate', 0], ['Prisma', 0]]],
            ['s' => 'Qual função cria uma variável reativa no Vue 3?', 't' => 20, 'p' => 1000, 'o' => [['reactive()', 0], ['useState()', 0], ['ref()', 1], ['data()', 0]]],
            ['s' => 'Qual status HTTP indica "Página não encontrada"?', 't' => 20, 'p' => 1000, 'o' => [['200', 0], ['500', 0], ['404', 1], ['401', 0]]],
            ['s' => 'O que é um "Seeder" no Laravel?', 't' => 20, 'p' => 1000, 'o' => [['Arquivo CSS', 0], ['Popula o banco de dados', 1], ['Validador', 0], ['Roteador', 0]]],
            ['s' => 'Qual gerenciador de pacotes o PHP usa?', 't' => 20, 'p' => 1000, 'o' => [['NPM', 0], ['Pip', 0], ['Composer', 1], ['Gem', 0]]],
        ];
        $this->insertQuestions($tech, $techQuestions);

        // === 2. CONHECIMENTOS GERAIS ===
        $general = Quiz::create([
            'title' => 'Conhecimentos Gerais',
            'description' => 'Geografia, História e curiosidades do mundo.',
            'slug' => 'geral',
            'is_official' => true,
            'user_id' => null,
        ]);

        $generalQuestions = [
            ['s' => 'Qual é a capital da França?', 't' => 15, 'p' => 500, 'o' => [['Londres', 0], ['Berlim', 0], ['Paris', 1], ['Madrid', 0]]],
            ['s' => 'Quantos continentes existem (modelo de 7)?', 't' => 15, 'p' => 500, 'o' => [['5', 0], ['6', 0], ['7', 1], ['4', 0]]],
            ['s' => 'Quem pintou a Mona Lisa?', 't' => 15, 'p' => 500, 'o' => [['Van Gogh', 0], ['Da Vinci', 1], ['Picasso', 0], ['Michelangelo', 0]]],
            ['s' => 'Qual é o maior planeta do Sistema Solar?', 't' => 15, 'p' => 500, 'o' => [['Terra', 0], ['Marte', 0], ['Júpiter', 1], ['Saturno', 0]]],
            ['s' => 'Em que ano o homem pisou na Lua?', 't' => 20, 'p' => 1000, 'o' => [['1959', 0], ['1969', 1], ['1979', 0], ['1989', 0]]],
        ];
        $this->insertQuestions($general, $generalQuestions);

        // === 3. CINEMA & TV ===
        $cinema = Quiz::create([
            'title' => 'Cinema & Séries',
            'description' => 'Teste seu conhecimento sobre a cultura pop.',
            'slug' => 'cinema',
            'is_official' => true,
            'user_id' => null,
        ]);

        $cinemaQuestions = [
            ['s' => 'Quem é o vilão de Vingadores: Ultimato?', 't' => 15, 'p' => 500, 'o' => [['Coringa', 0], ['Thanos', 1], ['Darth Vader', 0], ['Voldemort', 0]]],
            ['s' => 'Qual casa de Harry Potter tem um leão no brasão?', 't' => 15, 'p' => 500, 'o' => [['Sonserina', 0], ['Grifinória', 1], ['Corvinal', 0], ['Lufa-Lufa', 0]]],
            ['s' => 'Qual é o nome do robô em Star Wars: O Despertar da Força?', 't' => 15, 'p' => 500, 'o' => [['R2-D2', 0], ['BB-8', 1], ['C-3PO', 0], ['Wall-E', 0]]],
        ];
        $this->insertQuestions($cinema, $cinemaQuestions);

         // === 4. CIÊNCIAS ===
         $science = Quiz::create([
            'title' => 'Ciências & Natureza',
            'description' => 'Biologia, Química e Física básica.',
            'slug' => 'ciencias',
            'is_official' => true,
            'user_id' => null,
        ]);

        $scienceQuestions = [
            ['s' => 'Qual é o símbolo químico da água?', 't' => 15, 'p' => 500, 'o' => [['O2', 0], ['CO2', 0], ['H2O', 1], ['NaCl', 0]]],
            ['s' => 'Qual gás as plantas absorvem na fotossíntese?', 't' => 20, 'p' => 1000, 'o' => [['Oxigênio', 0], ['Gás Carbônico', 1], ['Nitrogênio', 0], ['Hélio', 0]]],
        ];
        $this->insertQuestions($science, $scienceQuestions);
    }

    // Função auxiliar para limpar o código principal
    private function insertQuestions($quiz, $questionsData) {
        foreach ($questionsData as $data) {
            $q = $quiz->questions()->create([
                'statement' => $data['s'],
                'time_limit' => $data['t'],
                'points' => $data['p']
            ]);
            
            $options = array_map(function($opt) {
                return ['text' => $opt[0], 'is_correct' => (bool)$opt[1]];
            }, $data['o']);

            $q->options()->createMany($options);
        }
    }
}