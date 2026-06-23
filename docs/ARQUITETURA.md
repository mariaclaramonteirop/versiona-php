# Arquitetura

Este documento descreve a arquitetura inicial planejada para o Versiona PHP. Ela deve permanecer simples durante o MVP, mas separar interface CLI, regras de versionamento e operações auxiliares.

## Estrutura sugerida de pastas

```text
versiona-php/
├── bin/
│   └── versiona
├── docs/
│   ├── ARQUITETURA.md
│   ├── COMANDOS.md
│   └── FASES.md
├── src/
│   ├── Commands/
│   │   ├── AddCommand.php
│   │   ├── CheckoutCommand.php
│   │   ├── CommitCommand.php
│   │   ├── HelpCommand.php
│   │   ├── InitCommand.php
│   │   ├── LogCommand.php
│   │   └── StatusCommand.php
│   ├── Core/
│   │   ├── Objects/
│   │   │   ├── Blob.php
│   │   │   ├── Commit.php
│   │   │   └── Tree.php
│   │   ├── Index.php
│   │   ├── ObjectStore.php
│   │   ├── ReferenceStore.php
│   │   ├── Repository.php
│   │   └── Snapshot.php
│   ├── Utils/
│   │   ├── Clock.php
│   │   ├── FileSystem.php
│   │   ├── Hash.php
│   │   └── Path.php
│   └── Application.php
├── tests/
│   ├── Integration/
│   └── Unit/
├── composer.json
└── README.md
```

Os nomes são sugestões iniciais. Novas abstrações devem ser criadas apenas quando houver uma responsabilidade concreta.

## Camada `Commands`

A camada `Commands` adapta argumentos e opções da linha de comando para operações da aplicação.

Responsabilidades:

- validar a sintaxe específica de cada comando;
- transformar argumentos textuais em valores usados pelo domínio;
- chamar os serviços da camada `Core`;
- formatar a saída para o terminal;
- converter falhas conhecidas em mensagens e códigos de saída.

Um comando não deve conhecer detalhes do formato de armazenamento de blobs, trees ou commits. Por exemplo, `CommitCommand` solicita a criação de um commit, mas não deve montar manualmente os arquivos dentro de `.versiona/objects`.

## Camada `Core`

A camada `Core` contém as regras do sistema de controle de versão.

Responsabilidades:

- localizar e representar um repositório;
- gerenciar o stage;
- criar e carregar objetos;
- montar snapshots;
- criar commits e percorrer seu histórico;
- resolver `HEAD` e referências;
- comparar estados;
- restaurar snapshots.

Principais componentes planejados:

- `Repository`: ponto de acesso às operações do repositório;
- `Index`: leitura e atualização da área de stage;
- `ObjectStore`: persistência e recuperação de objetos por hash;
- `ReferenceStore`: leitura e atualização de `HEAD` e referências;
- `Snapshot`: representação ou montagem de um estado versionado;
- `Blob`, `Tree` e `Commit`: objetos de domínio persistidos.

A camada `Core` não deve depender da apresentação no terminal.

## Camada `Utils`

A camada `Utils` reúne mecanismos técnicos pequenos e reutilizáveis:

- operações seguras de sistema de arquivos;
- normalização de caminhos;
- geração e validação de hashes;
- acesso controlado ao relógio;
- escrita atômica de arquivos.

Essa camada não deve acumular regras de negócio. Se uma operação expressar um conceito de versionamento, ela pertence à camada `Core`.

## Fluxo do `init`

```text
InitCommand
    |
    v
valida diretório e argumentos
    |
    v
Repository::init()
    |
    +--> verifica se já existe .versiona
    +--> cria diretórios internos
    +--> cria index e config
    +--> cria refs/heads/main
    +--> aponta HEAD para a referência inicial
    |
    v
exibe confirmação
```

Etapas:

1. O comando recebe o diretório atual ou um diretório informado.
2. O núcleo verifica se já existe um repositório.
3. A estrutura interna é criada de forma previsível.
4. `HEAD` aponta inicialmente para `refs/heads/main`.
5. A referência pode permanecer vazia até o primeiro commit.

## Fluxo do `add`

```text
AddCommand
    |
    v
resolve arquivos e diretórios
    |
    v
para cada arquivo
    +--> normaliza caminho
    +--> lê conteúdo
    +--> cria Blob
    +--> grava Blob no ObjectStore
    +--> atualiza entrada no Index
    |
    v
persiste o stage
```

O `add` registra uma versão específica do conteúdo no stage. Se o arquivo for modificado depois, será necessário executar `add` novamente para preparar a nova versão.

## Fluxo do `commit`

```text
CommitCommand
    |
    v
valida mensagem e stage
    |
    v
Snapshot monta trees a partir do Index
    |
    v
ObjectStore grava trees
    |
    v
Commit referencia:
    +--> tree raiz
    +--> commit pai
    +--> autor e data
    +--> mensagem
    |
    v
ObjectStore grava commit
    |
    v
ReferenceStore atualiza a referência atual
```

A referência somente deve ser atualizada depois que todos os objetos do snapshot tiverem sido gravados com sucesso. Isso reduz o risco de `HEAD` apontar para um commit incompleto.

## Fluxo do `log`

```text
LogCommand
    |
    v
ReferenceStore resolve HEAD
    |
    v
ObjectStore carrega o commit atual
    |
    v
exibe commit e segue a referência parent
    |
    v
repete até não existir commit pai
```

O histórico inicial será linear. Branches e merges serão tratados depois do MVP.

## Objetos do repositório

### Blob

Um `Blob` representa o conteúdo de um arquivo, sem depender de seu nome ou caminho.

Exemplo conceitual:

```text
tipo: blob
conteúdo: "<?php echo 'Olá';"
hash: 7f3a...
```

Dois arquivos com o mesmo conteúdo podem referenciar o mesmo blob. Permissões, nomes e caminhos pertencem à tree ou a metadados associados, não ao conteúdo do blob.

### Tree

Uma `Tree` representa um diretório. Ela contém entradas ordenadas que associam nomes a blobs ou a outras trees.

Exemplo conceitual:

```text
tipo: tree
entradas:
  - arquivo: README.md -> blob a13c...
  - diretório: src     -> tree b741...
hash: e820...
```

Ordenar e serializar as entradas de forma determinística é obrigatório: a mesma estrutura deve sempre gerar o mesmo hash.

### Commit

Um `Commit` registra um snapshot e seus metadados.

Exemplo conceitual:

```text
tipo: commit
tree: e820...
parent: 91ab...
author: Maria
date: 2026-06-23T20:00:00-03:00
message: Cria estrutura inicial
hash: c431...
```

O commit não contém diretamente todos os arquivos. Ele referencia uma tree raiz, que conduz às demais trees e blobs.

## Identidade e serialização dos objetos

O hash deve ser calculado a partir de uma representação canônica do tipo e conteúdo do objeto:

```text
hash = HASH(tipo + tamanho + conteúdo_serializado)
```

O formato exato e o algoritmo, SHA-1 ou SHA-256, serão fixados antes da implementação do armazenamento. Depois que objetos reais existirem, mudar esse formato quebrará sua identidade e exigirá migração.

## Decisões iniciais do projeto

1. **Repositório exclusivamente local no MVP.** Não haverá clone, push, pull ou servidor remoto.
2. **Armazenamento baseado em arquivos.** Não será usado banco de dados.
3. **Objetos identificados pelo conteúdo.** Blobs, trees e commits terão hashes determinísticos.
4. **Objetos tratados como imutáveis.** Um conteúdo existente não será alterado; uma mudança gera outro objeto.
5. **Histórico linear inicialmente.** Cada commit terá no máximo um pai durante o MVP.
6. **Stage explícito.** O commit será criado a partir do `index`, não diretamente do diretório de trabalho.
7. **Snapshots, não sequências de patches.** Cada commit apontará para o estado completo do projeto, com reutilização de objetos iguais.
8. **`.versiona` nunca será versionada.** As operações recursivas devem ignorar os metadados internos.
9. **Caminhos internos normalizados.** O formato persistido deve ser independente do separador do sistema operacional.
10. **Serialização determinística.** Ordem, codificação e formato dos objetos serão estáveis.
11. **Atualizações críticas serão atômicas.** Referências e stage devem usar arquivo temporário e substituição segura quando necessário.
12. **Regras de domínio independentes do terminal.** Isso permitirá testes diretos e futura comparação com `versiona-go`.
13. **Sem compatibilidade binária com Git.** A inspiração é conceitual, não de formato.
14. **Segurança antes da restauração.** O `checkout` não deve destruir alterações locais silenciosamente.
