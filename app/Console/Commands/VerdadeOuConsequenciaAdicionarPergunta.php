<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class VerdadeOuConsequenciaAdicionarPergunta extends Command
{
    /**
     * O nome e a assinatura do comando console.
     *
     * @var string
     */
    protected $signature = 'verdade-ou-consequencia:adicionar-pergunta';

    /**
     * A descrição do comando console.
     *
     * @var string
     */
    protected $description = 'Adiciona uma pergunta de verdade ou um desafio de consequência ao jogo';

    /**
     * Executa o comando console.
     *
     * @return int
     */
    public function handle()
    {
        $tipo = $this->choice(
            'Você deseja adicionar uma pergunta de VERDADE ou um desafio de CONSEQUÊNCIA?',
            ['verdade', 'consequência']
        );

        $texto = $this->ask('Digite o texto da pergunta ou desafio');

        // Define caminho do arquivo conforme o tipo
        $file = $tipo === 'verdade'
            ? storage_path('app/perguntas_verdade.txt')
            : storage_path('app/desafios_consequencia.txt');

        // Garante que o diretório existe
        if (!file_exists(dirname($file))) {
            mkdir(dirname($file), 0777, true);
        }

        // Salva a pergunta/desafio no arquivo, cada entrada em uma linha
        file_put_contents($file, $texto . PHP_EOL, FILE_APPEND | LOCK_EX);

        $this->info(ucfirst($tipo) . ' adicionada: ' . $texto);

        return Command::SUCCESS;
    }
}