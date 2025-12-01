<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\Option;
use Illuminate\Support\Facades\Schema;

class QuestionSeeder extends Seeder
{
    public function run()
    {
        Schema::disableForeignKeyConstraints();
        Option::truncate();
        Question::truncate();
        Schema::enableForeignKeyConstraints();

        $questions = [
            [
                'q' => 'O que é um algoritmo?',
                'options' => [
                    ['text' => 'Um tipo de vírus de computador', 'c' => false],
                    ['text' => 'Uma sequência de passos para resolver um problema', 'c' => true],
                    ['text' => 'Uma peça de hardware', 'c' => false],
                    ['text' => 'Um erro de sistema', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual símbolo representa uma condição "OU" (OR) na maioria das linguagens?',
                'options' => [
                    ['text' => '&&', 'c' => false],
                    ['text' => '||', 'c' => true],
                    ['text' => '!!', 'c' => false],
                    ['text' => '##', 'c' => false],
                ]
            ],
            [
                'q' => 'Em programação, o que é uma variável?',
                'options' => [
                    ['text' => 'Um valor que nunca muda', 'c' => false],
                    ['text' => 'Um espaço na memória para armazenar dados', 'c' => true],
                    ['text' => 'Um comando para desligar o PC', 'c' => false],
                    ['text' => 'Um tipo de ecrã', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual é o resultado de 10 % 3 (resto da divisão)?',
                'options' => [
                    ['text' => '3', 'c' => false],
                    ['text' => '1', 'c' => true],
                    ['text' => '0', 'c' => false],
                    ['text' => '10', 'c' => false],
                ]
            ],
            [
                'q' => 'O que é um loop infinito?',
                'options' => [
                    ['text' => 'Um loop que nunca termina', 'c' => true],
                    ['text' => 'Um loop que roda apenas uma vez', 'c' => false],
                    ['text' => 'Uma variável sem valor', 'c' => false],
                    ['text' => 'Um erro de sintaxe', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual é o índice do primeiro elemento de um array na maioria das linguagens?',
                'options' => [
                    ['text' => '1', 'c' => false],
                    ['text' => '-1', 'c' => false],
                    ['text' => '0', 'c' => true],
                    ['text' => '10', 'c' => false],
                ]
            ],
            [
                'q' => 'O que significa a sigla HTML?',
                'options' => [
                    ['text' => 'HyperText Markup Language', 'c' => true],
                    ['text' => 'High Tech Modern Language', 'c' => false],
                    ['text' => 'Hyper Transfer Main Link', 'c' => false],
                    ['text' => 'Home Tool Markup Level', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual tag HTML cria o maior título?',
                'options' => [
                    ['text' => '<h6>', 'c' => false],
                    ['text' => '<head>', 'c' => false],
                    ['text' => '<h1>', 'c' => true],
                    ['text' => '<title>', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual tag é usada para criar um link?',
                'options' => [
                    ['text' => '<link>', 'c' => false],
                    ['text' => '<a>', 'c' => true],
                    ['text' => '<href>', 'c' => false],
                    ['text' => '<url>', 'c' => false],
                ]
            ],
            [
                'q' => 'Para que serve o CSS?',
                'options' => [
                    ['text' => 'Criar lógica de banco de dados', 'c' => false],
                    ['text' => 'Estruturar o conteúdo da página', 'c' => false],
                    ['text' => 'Estilizar e formatar a aparência', 'c' => true],
                    ['text' => 'Programar o servidor', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual propriedade CSS altera a cor do texto?',
                'options' => [
                    ['text' => 'font-color', 'c' => false],
                    ['text' => 'text-style', 'c' => false],
                    ['text' => 'color', 'c' => true],
                    ['text' => 'background', 'c' => false],
                ]
            ],
            [
                'q' => 'Em CSS, como selecionamos um elemento pelo ID?',
                'options' => [
                    ['text' => '.', 'c' => false],
                    ['text' => '#', 'c' => true],
                    ['text' => '*', 'c' => false],
                    ['text' => '@', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual tag HTML usamos para criar uma lista não ordenada (pontinhos)?',
                'options' => [
                    ['text' => '<ol>', 'c' => false],
                    ['text' => '<li>', 'c' => false],
                    ['text' => '<ul>', 'c' => true],
                    ['text' => '<list>', 'c' => false],
                ]
            ],
            [
                'q' => 'O que significa a sigla WWW?',
                'options' => [
                    ['text' => 'World Wide Web', 'c' => true],
                    ['text' => 'Web World Wide', 'c' => false],
                    ['text' => 'Wide World Web', 'c' => false],
                    ['text' => 'World Web Wide', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual é a função da tag <br> no HTML?',
                'options' => [
                    ['text' => 'Deixar o texto em negrito', 'c' => false],
                    ['text' => 'Criar uma quebra de linha', 'c' => true],
                    ['text' => 'Criar uma borda', 'c' => false],
                    ['text' => 'Mudar a cor do fundo', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual atributo HTML define o endereço de uma imagem?',
                'options' => [
                    ['text' => 'href', 'c' => false],
                    ['text' => 'link', 'c' => false],
                    ['text' => 'src', 'c' => true],
                    ['text' => 'path', 'c' => false],
                ]
            ],
            [
                'q' => 'O que é um "bug"?',
                'options' => [
                    ['text' => 'Uma funcionalidade nova', 'c' => false],
                    ['text' => 'Um erro ou falha no código', 'c' => true],
                    ['text' => 'Um tipo de computador antigo', 'c' => false],
                    ['text' => 'Um antivírus', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual linguagem é conhecida como a linguagem da web para interatividade?',
                'options' => [
                    ['text' => 'Java', 'c' => false],
                    ['text' => 'Python', 'c' => false],
                    ['text' => 'C++', 'c' => false],
                    ['text' => 'JavaScript', 'c' => true],
                ]
            ],
            [
                'q' => 'Como se declara uma variável no JavaScript moderno?',
                'options' => [
                    ['text' => 'variable x = 10;', 'c' => false],
                    ['text' => 'let x = 10;', 'c' => true],
                    ['text' => 'dim x = 10;', 'c' => false],
                    ['text' => 'int x = 10;', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual comando exibe uma mensagem no console do navegador?',
                'options' => [
                    ['text' => 'print()', 'c' => false],
                    ['text' => 'console.log()', 'c' => true],
                    ['text' => 'echo', 'c' => false],
                    ['text' => 'alert()', 'c' => false],
                ]
            ],
            [
                'q' => 'O que significa "Full Stack"?',
                'options' => [
                    ['text' => 'Desenvolvedor que trabalha com Front-end e Back-end', 'c' => true],
                    ['text' => 'Um banco de dados cheio', 'c' => false],
                    ['text' => 'Apenas desenvolvimento visual', 'c' => false],
                    ['text' => 'Um erro de pilha', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual símbolo é usado para comentários de uma linha em JS e PHP?',
                'options' => [
                    ['text' => '', 'c' => false],
                    ['text' => '/* */', 'c' => false],
                    ['text' => '//', 'c' => true],
                    ['text' => '**', 'c' => false],
                ]
            ],
            [
                'q' => 'No PHP, todas as variáveis começam com qual símbolo?',
                'options' => [
                    ['text' => '@', 'c' => false],
                    ['text' => '$', 'c' => true],
                    ['text' => '%', 'c' => false],
                    ['text' => '&', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual comando PHP imprime texto na tela?',
                'options' => [
                    ['text' => 'write', 'c' => false],
                    ['text' => 'show', 'c' => false],
                    ['text' => 'echo', 'c' => true],
                    ['text' => 'log', 'c' => false],
                ]
            ],
            [
                'q' => 'O que é SQL?',
                'options' => [
                    ['text' => 'Linguagem para estilizar sites', 'c' => false],
                    ['text' => 'Linguagem de consulta a banco de dados', 'c' => true],
                    ['text' => 'Sistema operacional', 'c' => false],
                    ['text' => 'Editor de texto', 'c' => false],
                ]
            ],
            [
                'q' => 'Em SQL, qual comando busca dados de uma tabela?',
                'options' => [
                    ['text' => 'GET', 'c' => false],
                    ['text' => 'SEARCH', 'c' => false],
                    ['text' => 'SELECT', 'c' => true],
                    ['text' => 'FIND', 'c' => false],
                ]
            ],
            [
                'q' => 'O que é Git?',
                'options' => [
                    ['text' => 'Um site de vídeos', 'c' => false],
                    ['text' => 'Um sistema de controle de versão', 'c' => true],
                    ['text' => 'Uma linguagem de programação', 'c' => false],
                    ['text' => 'Um editor de código', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual site é famoso por hospedar repositórios de código?',
                'options' => [
                    ['text' => 'Facebook', 'c' => false],
                    ['text' => 'GitHub', 'c' => true],
                    ['text' => 'Wikipedia', 'c' => false],
                    ['text' => 'Amazon', 'c' => false],
                ]
            ],
            [
                'q' => 'O que é uma string?',
                'options' => [
                    ['text' => 'Um número inteiro', 'c' => false],
                    ['text' => 'Uma sequência de caracteres (texto)', 'c' => true],
                    ['text' => 'Um tipo de cabo', 'c' => false],
                    ['text' => 'Um valor booleano', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual valor representa "Verdadeiro" em programação?',
                'options' => [
                    ['text' => 'False', 'c' => false],
                    ['text' => 'Null', 'c' => false],
                    ['text' => 'True', 'c' => true],
                    ['text' => 'Void', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual a função do comando "if"?',
                'options' => [
                    ['text' => 'Repetir um código', 'c' => false],
                    ['text' => 'Tomar uma decisão baseada numa condição', 'c' => true],
                    ['text' => 'Declarar uma variável', 'c' => false],
                    ['text' => 'Parar o programa', 'c' => false],
                ]
            ],
            [
                'q' => 'O que significa API?',
                'options' => [
                    ['text' => 'Application Programming Interface', 'c' => true],
                    ['text' => 'Apple Program Internet', 'c' => false],
                    ['text' => 'Automated Protocol Index', 'c' => false],
                    ['text' => 'All People Internet', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual destas extensões é de um arquivo Python?',
                'options' => [
                    ['text' => '.php', 'c' => false],
                    ['text' => '.py', 'c' => true],
                    ['text' => '.js', 'c' => false],
                    ['text' => '.java', 'c' => false],
                ]
            ],
            [
                'q' => 'O que faz o comando CTRL + S na maioria dos editores?',
                'options' => [
                    ['text' => 'Apaga o arquivo', 'c' => false],
                    ['text' => 'Compila o código', 'c' => false],
                    ['text' => 'Salva o arquivo', 'c' => true],
                    ['text' => 'Fecha o programa', 'c' => false],
                ]
            ],
            [
                'q' => 'O que é um "Framework"?',
                'options' => [
                    ['text' => 'Um jogo de computador', 'c' => false],
                    ['text' => 'Uma estrutura de código pronta para facilitar o desenvolvimento', 'c' => true],
                    ['text' => 'Um vírus', 'c' => false],
                    ['text' => 'Uma marca de computador', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual tag HTML define um parágrafo?',
                'options' => [
                    ['text' => '<par>', 'c' => false],
                    ['text' => '<text>', 'c' => false],
                    ['text' => '<p>', 'c' => true],
                    ['text' => '<pg>', 'c' => false],
                ]
            ],
            [
                'q' => 'O que é identação no código?',
                'options' => [
                    ['text' => 'Colorir o texto', 'c' => false],
                    ['text' => 'Organizar o código com recuos para facilitar a leitura', 'c' => true],
                    ['text' => 'Apagar linhas vazias', 'c' => false],
                    ['text' => 'Traduzir o código', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual é o operador de igualdade estrita (valor e tipo) em JS?',
                'options' => [
                    ['text' => '=', 'c' => false],
                    ['text' => '==', 'c' => false],
                    ['text' => '===', 'c' => true],
                    ['text' => 'equals', 'c' => false],
                ]
            ],
            [
                'q' => 'O que é um arquivo JSON?',
                'options' => [
                    ['text' => 'Um formato leve para troca de dados', 'c' => true],
                    ['text' => 'Um executável', 'c' => false],
                    ['text' => 'Um editor de imagens', 'c' => false],
                    ['text' => 'Um tipo de banco de dados SQL', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual destes é um sistema operacional Linux?',
                'options' => [
                    ['text' => 'Windows 10', 'c' => false],
                    ['text' => 'Ubuntu', 'c' => true],
                    ['text' => 'MacOS', 'c' => false],
                    ['text' => 'iOS', 'c' => false],
                ]
            ],
            [
                'q' => 'O que significa "Open Source"?',
                'options' => [
                    ['text' => 'Código Fechado', 'c' => false],
                    ['text' => 'Código Fonte Aberto (gratuito para ver e alterar)', 'c' => true],
                    ['text' => 'Software pago', 'c' => false],
                    ['text' => 'Internet livre', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual é a porta padrão para servidores web HTTP?',
                'options' => [
                    ['text' => '21', 'c' => false],
                    ['text' => '80', 'c' => true],
                    ['text' => '3306', 'c' => false],
                    ['text' => '22', 'c' => false],
                ]
            ],
            [
                'q' => 'O que é um servidor?',
                'options' => [
                    ['text' => 'Um computador que fornece serviços a outros computadores', 'c' => true],
                    ['text' => 'Um usuário da internet', 'c' => false],
                    ['text' => 'Um cabo de rede', 'c' => false],
                    ['text' => 'Um navegador web', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual propriedade CSS muda o tamanho da fonte?',
                'options' => [
                    ['text' => 'text-size', 'c' => false],
                    ['text' => 'font-size', 'c' => true],
                    ['text' => 'size', 'c' => false],
                    ['text' => 'font-weight', 'c' => false],
                ]
            ],
            [
                'q' => 'Em programação, "Float" refere-se a:',
                'options' => [
                    ['text' => 'Um número inteiro', 'c' => false],
                    ['text' => 'Um texto', 'c' => false],
                    ['text' => 'Um número com casas decimais', 'c' => true],
                    ['text' => 'Uma data', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual a função de um arquivo ".css"?',
                'options' => [
                    ['text' => 'Guardar senhas', 'c' => false],
                    ['text' => 'Definir o estilo das páginas', 'c' => true],
                    ['text' => 'Executar scripts', 'c' => false],
                    ['text' => 'Salvar imagens', 'c' => false],
                ]
            ],
            [
                'q' => 'O que é "CamelCase"?',
                'options' => [
                    ['text' => 'Escrever tudo em maiúsculo', 'c' => false],
                    ['text' => 'Estilo de escrita (ex: minhaVariavelNova)', 'c' => true],
                    ['text' => 'Um tipo de animal', 'c' => false],
                    ['text' => 'Uma linguagem de programação', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual comando é o oposto do "if"?',
                'options' => [
                    ['text' => 'then', 'c' => false],
                    ['text' => 'stop', 'c' => false],
                    ['text' => 'else', 'c' => true],
                    ['text' => 'when', 'c' => false],
                ]
            ],
            [
                'q' => 'Qual tag HTML cria um botão clicável?',
                'options' => [
                    ['text' => '<click>', 'c' => false],
                    ['text' => '<btn>', 'c' => false],
                    ['text' => '<button>', 'c' => true],
                    ['text' => '<action>', 'c' => false],
                ]
            ],
            [
                'q' => 'O que é localhost?',
                'options' => [
                    ['text' => 'Um site famoso', 'c' => false],
                    ['text' => 'O seu próprio computador (servidor local)', 'c' => true],
                    ['text' => 'A internet mundial', 'c' => false],
                    ['text' => 'Um provedor de acesso', 'c' => false],
                ]
            ],
        ];

        foreach ($questions as $item) {
            $question = Question::create([
                'statement' => $item['q'] 
            ]);

            foreach ($item['options'] as $option) {
                Option::create([
                    'question_id' => $question->id,
                    'text'        => $option['text'],
                    'is_correct'  => $option['c']
                ]);
            }
        }
    }
}