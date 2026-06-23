# Comandos

Esta é a especificação inicial da interface de linha de comando do Versiona PHP. A sintaxe poderá receber ajustes durante o MVP, mas mudanças devem permanecer consistentes com os conceitos descritos aqui.

## Forma geral

```bash
versiona <comando> [argumentos] [opções]
```

Durante o desenvolvimento, antes da instalação do executável, a chamada poderá ser:

```bash
php bin/versiona <comando> [argumentos] [opções]
```

Convenções planejadas:

- saída normal em `stdout`;
- erros e diagnósticos em `stderr`;
- código de saída `0` para sucesso;
- código diferente de `0` para falhas;
- caminhos relativos resolvidos a partir do diretório atual;
- busca do repositório a partir do diretório atual até seus diretórios pais, se essa capacidade for adotada no MVP.

## `versiona init`

Inicializa um repositório Versiona.

### Sintaxe

```bash
versiona init
versiona init <diretório>
```

### Exemplos

```bash
mkdir meu-projeto
cd meu-projeto
versiona init
```

```bash
versiona init meu-projeto
```

### Comportamento

- cria a pasta `.versiona`;
- cria os diretórios de objetos e referências;
- cria `HEAD`, `index` e a configuração inicial;
- define `main` como referência inicial;
- recusa sobrescrever um repositório existente.

Saída esperada:

```text
Repositório Versiona inicializado em /caminho/meu-projeto/.versiona
```

## `versiona add`

Adiciona ao stage o conteúdo atual de arquivos ou diretórios.

### Sintaxe

```bash
versiona add <caminho>...
```

### Exemplos

Adicionar um arquivo:

```bash
versiona add README.md
```

Adicionar vários caminhos:

```bash
versiona add src/ tests/
```

Adicionar todos os arquivos do diretório atual:

```bash
versiona add .
```

### Comportamento

- percorre diretórios recursivamente;
- ignora `.versiona`;
- cria e armazena blobs;
- atualiza o `index` com os hashes correspondentes;
- substitui no stage a versão anterior do mesmo caminho;
- informa erro para caminhos inexistentes ou inacessíveis.

O conteúdo preparado é o conteúdo existente no momento do `add`. Alterações posteriores não entram automaticamente no próximo commit.

## `versiona commit`

Cria um commit a partir do conteúdo do stage.

### Sintaxe

```bash
versiona commit -m "<mensagem>"
versiona commit --message "<mensagem>"
```

### Exemplo

```bash
versiona commit -m "Cria estrutura inicial do projeto"
```

### Comportamento

- exige um repositório inicializado;
- exige uma mensagem não vazia;
- recusa um commit sem alterações preparadas, salvo decisão futura em contrário;
- cria as trees necessárias;
- cria um commit que referencia a tree raiz;
- referencia o commit anterior quando existir;
- atualiza a referência apontada por `HEAD`.

Saída conceitual:

```text
[main c4318ab] Cria estrutura inicial do projeto
3 arquivos registrados
```

## `versiona log`

Exibe o histórico de commits.

### Sintaxe

```bash
versiona log
```

### Exemplo de saída

```text
commit c4318ab547f0...
Author: Maria
Date:   2026-06-23T20:00:00-03:00

    Cria estrutura inicial do projeto

commit 91ab762ea410...
Author: Maria
Date:   2026-06-23T19:30:00-03:00

    Inicializa documentação
```

### Comportamento

- começa no commit atual;
- percorre os commits pais;
- apresenta os registros do mais recente para o mais antigo;
- informa quando o repositório ainda não possui commits.

## `versiona status`

Mostra a situação do diretório de trabalho e do stage.

### Sintaxe

```bash
versiona status
```

### Exemplo de saída

```text
Na referência main

Alterações preparadas para commit:
  novo arquivo: docs/ARQUITETURA.md
  modificado:   README.md

Alterações não preparadas:
  modificado:   src/Application.php

Arquivos não rastreados:
  notes.txt
```

Quando não houver alterações:

```text
Na referência main
Diretório de trabalho limpo.
```

### Comportamento

- compara o último snapshot com o stage;
- compara o stage com o diretório de trabalho;
- identifica arquivos novos, modificados e removidos;
- separa alterações preparadas das não preparadas;
- nunca inclui arquivos internos de `.versiona`.

## `versiona checkout`

Restaura o snapshot de um commit ou referência.

### Sintaxe

```bash
versiona checkout <hash>
versiona checkout <referência>
```

No MVP, o suporte inicial poderá aceitar apenas hashes completos:

```bash
versiona checkout c4318ab547f0...
```

### Comportamento

- resolve o commit solicitado;
- carrega sua tree raiz;
- restaura diretórios e arquivos a partir de trees e blobs;
- atualiza `HEAD` e o stage de acordo com a estratégia definida;
- recusa a operação se alterações locais puderem ser perdidas;
- não altera objetos armazenados.

Exemplo de falha segura:

```text
Erro: existem alterações locais que seriam sobrescritas.
Registre ou descarte as alterações antes de continuar.
```

O comportamento detalhado de referências e estado detached será definido antes da implementação de branches.

## `versiona help`

Exibe ajuda geral ou ajuda de um comando específico.

### Sintaxe

```bash
versiona help
versiona help <comando>
versiona --help
versiona <comando> --help
```

### Exemplos

```bash
versiona help
```

```bash
versiona help commit
```

### Saída geral esperada

```text
Versiona PHP — controle de versão local

Uso:
  versiona <comando> [argumentos] [opções]

Comandos:
  init       Inicializa um repositório
  add        Adiciona conteúdo ao stage
  commit     Registra um snapshot
  log        Exibe o histórico
  status     Exibe o estado dos arquivos
  checkout   Restaura um snapshot
  help       Exibe esta ajuda
```

## Comandos futuros

Os comandos desta seção não fazem parte do MVP inicial.

### `versiona branch`

Cria, lista ou remove branches.

```bash
versiona branch
versiona branch nova-funcionalidade
versiona branch --delete antiga
```

### `versiona diff`

Mostra diferenças entre o diretório de trabalho, o stage ou commits.

```bash
versiona diff
versiona diff --staged
versiona diff <commit-a> <commit-b>
```

### `versiona tag`

Cria e lista nomes estáveis associados a commits.

```bash
versiona tag
versiona tag v1.0.0
versiona tag v1.0.0 <hash>
```

### `versiona merge`

Combina o histórico de outra branch com a branch atual.

```bash
versiona merge nova-funcionalidade
```

Esse comando exigirá definição de ancestral comum, merge de três vias e tratamento de conflitos.

### `versiona config`

Lê e altera configurações locais ou globais.

```bash
versiona config user.name "Maria"
versiona config user.email "maria@example.com"
versiona config --get user.name
versiona config --list
```

Possíveis configurações:

```text
user.name
user.email
init.defaultBranch
core.hashAlgorithm
```

## Erros comuns

As mensagens finais serão refinadas durante a implementação, mas os comandos devem tratar explicitamente:

```text
Erro: nenhum repositório Versiona foi encontrado.
Erro: o caminho informado não existe.
Erro: não há alterações preparadas para commit.
Erro: a mensagem do commit não pode estar vazia.
Erro: o objeto solicitado não foi encontrado.
Erro: existem alterações locais que seriam sobrescritas.
```
