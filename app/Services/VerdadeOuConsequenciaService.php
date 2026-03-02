<?php

namespace App\Services;

class VerdadeOuConsequenciaService
{
    protected array $perguntasVerdade;
    protected array $desafiosConsequencia;

    public function __construct()
    {
        // Carrega perguntas e desafios de arquivos ou define exemplos iniciais
        $this->perguntasVerdade = [
            'Qual é o seu maior medo?',
            'Já mentiu para um amigo próximo?',
            'Qual foi a coisa mais embaraçosa que já fez?',
            'Conte um segredo seu.',
            'Qual foi sua maior decepção?'
        ];

        $this->desafiosConsequencia = [
            'Dance por 30 segundos sem música.',
            'Imite um animal escolhido pelos outros.',
            'Cante um trecho de uma música em voz alta.',
            'Fale uma frase engraçada em voz de robô.',
            'Faça 5 polichinelos agora.'
        ];

        // Caminhos dos arquivos persistentes
        $fileVerdade = storage_path('app/perguntas_verdade.txt');
        $fileConsequencia = storage_path('app/desafios_consequencia.txt');

        if (file_exists($fileVerdade)) {
            $linhas = array_filter(array_map('trim', file($fileVerdade)));
            if (!empty($linhas)) {
                $this->perguntasVerdade = array_merge($this->perguntasVerdade, $linhas);
            }
        }

        if (file_exists($fileConsequencia)) {
            $linhas = array_filter(array_map('trim', file($fileConsequencia)));
            if (!empty($linhas)) {
                $this->desafiosConsequencia = array_merge($this->desafiosConsequencia, $linhas);
            }
        }
    }

    public function sortearTipo(): string
    {
        return rand(0, 1) ? 'verdade' : 'consequência';
    }

    public function obterPerguntaVerdade(): string
    {
        return $this->perguntasVerdade[array_rand($this->perguntasVerdade)];
    }

    public function obterDesafioConsequencia(): string
    {
        return $this->desafiosConsequencia[array_rand($this->desafiosConsequencia)];
    }
}