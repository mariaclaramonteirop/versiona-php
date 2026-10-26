# Versiona PHP

O **Versiona PHP** é uma ferramenta de linha de comando para controle de versão local, inspirada nos conceitos fundamentais do Git e desenvolvida em PHP CLI.

O projeto tem finalidade educacional: construir, em escala reduzida, um sistema capaz de registrar o histórico de arquivos de um diretório por meio de objetos imutáveis, hashes, uma área de preparação e snapshots.

> O Versiona não pretende substituir o Git nem oferecer compatibilidade direta com seus repositórios.

## Objetivo

O objetivo é compreender e reproduzir, de forma incremental, conceitos internos de um sistema de controle de versão:

- inicialização de repositórios;
- identificação de conteúdo por hash;
- armazenamento de blobs;
- representação de diretórios por trees;
- criação de commits;
- área de stage;
- snapshots do projeto;
- consulta de histórico;
- comparação entre o diretório de trabalho, o stage e o último commit;
- restauração de estados anteriores.

## Tecnologias

- PHP 8.2 ou superior;
- PHP CLI;
- Composer para autoload e dependências de desenvolvimento;
- PHPUnit para testes automatizados;
- hashes SHA-1 ou SHA-256, conforme decisão tomada durante o MVP;
- armazenamento local baseado em arquivos.

O MVP não exige banco de dados, servidor web ou serviço externo.

## Conceito principal

Cada conteúdo armazenado pelo Versiona será identificado por um hash. Em vez de salvar um commit como uma cópia completa e desestruturada do projeto, a ferramenta representará o snapshot usando três tipos principais de objeto:

- **Blob:** conteúdo de um arquivo;
- **Tree:** estrutura de um diretório e referências para blobs ou outras trees;
- **Commit:** metadados do registro e referência para a tree raiz do snapshot.

O fluxo básico será:

```text
diretório de trabalho
        |
        | versiona add
        v
      stage
        |
        | versiona commit
        v
snapshot composto por blobs, trees e commit
```

Objetos com o mesmo conteúdo devem produzir o mesmo hash, permitindo reutilização e evitando duplicação lógica.

## Estrutura interna da pasta `.versiona`

Ao executar `versiona init`, será criada uma pasta `.versiona` na raiz do projeto. A estrutura inicial planejada é:

```text
.versiona/
├── HEAD
├── index
├── config
├── refs/
│   └── heads/
│       └── main
└── objects/
    ├── blobs/
    ├── trees/
    └── commits/
```

Responsabilidades:

- `HEAD`: indica a referência ou o commit atualmente selecionado;
- `index`: representa a área de stage;
- `config`: armazena configurações locais do repositório;
- `refs/heads/`: guarda referências de branches;
- `objects/blobs/`: armazena conteúdos de arquivos;
- `objects/trees/`: armazena representações de diretórios;
- `objects/commits/`: armazena commits e seus metadados.

Essa estrutura poderá evoluir durante o desenvolvimento do MVP.

## Comandos planejados

```bash
versiona init
versiona add <arquivo|diretório>
versiona commit -m "mensagem"
versiona log
versiona status
versiona checkout <hash|referência>
versiona help
```

Consulte [docs/COMANDOS.md](docs/COMANDOS.md) para a especificação inicial da interface.

## MVP

O produto mínimo viável deverá:

- inicializar um repositório local;
- adicionar arquivos ao stage;
- ignorar a própria pasta `.versiona`;
- criar blobs identificados por hash;
- criar trees para representar diretórios;
- criar commits com mensagem, data e referência para o commit anterior;
- exibir o histórico de commits;
- mostrar o estado dos arquivos;
- restaurar o diretório de trabalho para um snapshot;
- apresentar erros claros e códigos de saída adequados;
- funcionar sem banco de dados ou conexão com a internet.

O plano incremental está documentado em [docs/FASES.md](docs/FASES.md).

## Funcionalidades futuras

Após o MVP, poderão ser adicionados:

- branches;
- comparação de alterações com `diff`;
- tags;
- merge;
- configurações globais e locais;
- arquivo `.versionaignore`;
- resolução de conflitos;
- compactação e deduplicação física de objetos;
- abreviação de hashes;
- busca e inspeção de objetos;
- integridade e recuperação do repositório;
- melhor desempenho em projetos maiores;
- suporte multiplataforma ampliado.

## Por que PHP CLI?

PHP é normalmente associado a aplicações web, mas também oferece uma interface de linha de comando madura e portável. Usar PHP CLI neste projeto permite:

- exercitar orientação a objetos fora do contexto HTTP;
- explorar arquivos, streams, serialização e processos;
- praticar a construção de uma aplicação CLI completa;
- aplicar testes automatizados a regras de domínio;
- estudar controle de versão sem depender da complexidade de baixo nível de outra linguagem;
- aproveitar um ecossistema conhecido para concentrar o aprendizado nos conceitos de versionamento.

A escolha também evidencia que PHP pode ser usado para ferramentas de terminal e automação, não apenas para servidores web.

## Reimplementação futura em Go

Depois que os conceitos e comportamentos estiverem consolidados neste projeto, está prevista uma reimplementação em Go no repositório **`versiona-go`**.

A versão em Go permitirá comparar decisões de arquitetura, tipagem, distribuição de binários, concorrência e desempenho, mantendo como referência funcional a experiência adquirida no Versiona PHP.

## Documentação

- [Fases de desenvolvimento](docs/FASES.md)
- [Arquitetura](docs/ARQUITETURA.md)
- [Comandos](docs/COMANDOS.md)

## Estado do projeto

O comando `init` já está disponível para criar a estrutura inicial de um repositório local. Os demais comandos ainda estão em desenvolvimento.
