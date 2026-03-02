<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\VerdadeOuConsequenciaService;

class VerdadeOuConsequenciaRodar extends Command
{
    /**
     * O nome e a assinatura do comando console.
     *
     * @var string
     */
    protected $signature = 'verdade-ou-consequencia:rodar';

    /**
     * A descrição do comando console.
     *
     * @var string
     */
    protected $description = 'Inicia o jogo Verdade ou Consequência via terminal';

    /**
     * Executa o comando console.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Bem-vindo ao jogo Verdade ou Consequência!');

        // Captura nomes dos jogadores
        $jogadores = [];
        $this->info('Cadastre os jogadores (digite ENTER sem nome para finalizar)');
        do {
            $nome = $this->ask('Nome do jogador');
            if ($nome) {
                $jogadores[] = $nome;
            }
        } while ($nome);

        if (count($jogadores) === 0) {
            $this->error('É necessário cadastrar pelo menos um jogador para começar.');
            return Command::FAILURE;
        }

        $service = new \App\Services\VerdadeOuConsequenciaService();

        do {
            // Sorteia jogador
            $jogador = $jogadores[array_rand($jogadores)];
            $this->line('');
            $this->info("É a vez de: $jogador");

            $tipo = $service->sortearTipo();

            if ($tipo === 'verdade') {
                $this->line('');
                $this->info('🔵 VERDADE!');
                $pergunta = $service->obterPerguntaVerdade();
                $this->line("Pergunta: {$pergunta}");
                $resposta = $this->ask("$jogador, sua resposta (ou ENTER para pular)");
            } else {
                $this->line('');
                $this->info('🟢 CONSEQUÊNCIA!');
                $desafio = $service->obterDesafioConsequencia();
                $this->line("Desafio: {$desafio}");
                $resposta = $this->ask("$jogador, digite OK quando cumprir o desafio (ou ENTER para pular)");
            }

            $continuar = $this->confirm('Deseja jogar outra rodada?', true);
        } while ($continuar);

        $this->info('Obrigado por jogar Verdade ou Consequência!');
        return Command::SUCCESS;
    }
}