# Verdade ou Consequência - Console App (Laravel)

Um divertido jogo de **Verdade ou Consequência** para rodar direto no terminal, desenvolvido usando Laravel! Suporte a múltiplos jogadores, perguntas e desafios personalizáveis!

## Funcionalidades

- Jogue via terminal com múltiplos jogadores
- Perguntas de "Verdade" e desafios de "Consequência" sorteados aleatoriamente
- Permite adicionar perguntas e desafios personalizados via comando Artisan
- Perguntas e desafios persistentes em arquivos
- Fácil de instalar e usar

## Pré-requisitos

- PHP 8.1 ou superior
- Composer

## Instalação

Clone o repositório e instale as dependências:

```bash
git clone <URL_DO_REPOSITORIO>
cd <PASTA_DO_PROJETO>
composer install
```

## Como jogar

Rode o comando Artisan para iniciar o jogo:

```bash
php artisan verdade-ou-consequencia:rodar
```

- Cadastre quantos jogadores quiser (pressione ENTER em branco para finalizar o cadastro)
- A cada rodada, um jogador é sorteado para responder uma pergunta ou cumprir um desafio
- Escolha se deseja jogar outra rodada ou encerrar o jogo

## Adicionando perguntas e desafios personalizados

Você pode expandir as perguntas e desafios do jogo facilmente:

```bash
php artisan verdade-ou-consequencia:adicionar-pergunta
```

- Escolha se deseja adicionar uma pergunta de "verdade" ou um desafio de "consequência"
- Digite o texto da pergunta ou desafio
- Eles ficarão salvos e disponíveis nas próximas rodadas!

## Estrutura dos arquivos de perguntas/desafios

- As perguntas de verdade ficam em: `storage/app/perguntas_verdade.txt`
- Os desafios de consequência ficam em: `storage/app/desafios_consequencia.txt`
- O jogo lê automaticamente o conteúdo desses arquivos a cada rodada

## Observações

- O Livewire está incluído como dependência por requisito técnico, mas não é usado na interface de terminal.
- Para rodar o projeto, não é necessário configurar banco de dados ou interface web.

## Licença

MIT

---
Divirta-se jogando Verdade ou Consequência no terminal! 😄
