# Fases de desenvolvimento

Este documento organiza a construção do Versiona PHP em etapas incrementais. Os itens começam desmarcados e devem ser atualizados conforme forem concluídos.

## Fase 1: estrutura inicial do projeto PHP CLI

- [ ] Definir a versão mínima do PHP.
- [ ] Criar o `composer.json`.
- [ ] Configurar autoload PSR-4.
- [ ] Criar o executável `bin/versiona`.
- [ ] Criar as pastas iniciais de código e testes.
- [ ] Implementar o ponto de entrada da aplicação CLI.
- [ ] Definir a interface comum dos comandos.
- [ ] Implementar o roteamento de argumentos para comandos.
- [ ] Padronizar mensagens de erro e códigos de saída.
- [ ] Configurar PHPUnit.
- [ ] Criar testes básicos do ponto de entrada.

Resultado esperado:

```bash
php bin/versiona help
```

A aplicação deve iniciar, reconhecer comandos e informar quando um comando for inválido.

## Fase 2: comando `init`

- [ ] Localizar e validar o diretório de trabalho.
- [ ] Impedir inicialização duplicada acidental.
- [ ] Criar a pasta `.versiona`.
- [ ] Criar as pastas de objetos e referências.
- [ ] Criar o arquivo `HEAD`.
- [ ] Criar o arquivo de stage `index`.
- [ ] Criar a configuração local inicial.
- [ ] Definir a branch inicial como `main`.
- [ ] Garantir que uma falha não deixe uma estrutura parcial inválida.
- [ ] Cobrir o comando com testes.

Resultado esperado:

```bash
versiona init
```

O diretório atual passa a ser reconhecido como um repositório Versiona.

## Fase 3: comando `add`

- [ ] Aceitar arquivos individuais.
- [ ] Aceitar diretórios de forma recursiva.
- [ ] Aceitar `.` para adicionar todo o diretório atual.
- [ ] Ignorar a pasta `.versiona`.
- [ ] Normalizar caminhos relativos.
- [ ] Ler o conteúdo dos arquivos.
- [ ] Calcular o hash de cada blob.
- [ ] Armazenar blobs sem duplicação.
- [ ] Registrar no `index` o caminho, o hash e os metadados necessários.
- [ ] Atualizar corretamente uma entrada já existente no stage.
- [ ] Tratar arquivos inexistentes ou inacessíveis.
- [ ] Cobrir o comando com testes.

Resultado esperado:

```bash
versiona add src/
versiona add README.md
```

Os conteúdos selecionados ficam preparados para o próximo commit.

## Fase 4: comando `commit`

- [ ] Exigir uma mensagem não vazia.
- [ ] Validar que o stage contém alterações.
- [ ] Montar trees a partir das entradas do stage.
- [ ] Criar a tree raiz do snapshot.
- [ ] Registrar autor, data e mensagem.
- [ ] Referenciar o commit pai quando existir.
- [ ] Calcular o hash do commit.
- [ ] Armazenar o objeto de commit.
- [ ] Atualizar a referência atual de forma segura.
- [ ] Preservar um snapshot coerente do projeto.
- [ ] Definir o comportamento do stage após o commit.
- [ ] Cobrir primeiro commit e commits subsequentes com testes.

Resultado esperado:

```bash
versiona commit -m "Cria estrutura inicial"
```

Um novo snapshot é registrado e passa a ser o commit atual.

## Fase 5: comando `log`

- [ ] Resolver o commit apontado por `HEAD`.
- [ ] Percorrer a cadeia de commits pais.
- [ ] Exibir o hash completo do commit.
- [ ] Exibir autor, data e mensagem.
- [ ] Exibir uma mensagem apropriada quando não houver commits.
- [ ] Detectar referências quebradas ou histórico inválido.
- [ ] Definir formatação estável para a saída.
- [ ] Cobrir o comando com testes.

Resultado esperado:

```bash
versiona log
```

O histórico é mostrado do commit mais recente para o mais antigo.

## Fase 6: comando `status`

- [ ] Comparar o último commit com o stage.
- [ ] Comparar o stage com o diretório de trabalho.
- [ ] Identificar arquivos novos.
- [ ] Identificar arquivos modificados.
- [ ] Identificar arquivos removidos.
- [ ] Separar alterações preparadas e não preparadas.
- [ ] Ignorar arquivos internos do Versiona.
- [ ] Exibir estado limpo quando não houver alterações.
- [ ] Cobrir os diferentes estados com testes.

Resultado esperado:

```bash
versiona status
```

A saída diferencia o que será incluído no próximo commit do que ainda não foi adicionado.

## Fase 7: comando `checkout`

- [ ] Resolver um hash completo de commit.
- [ ] Preparar suporte para resolução de referências.
- [ ] Carregar a tree raiz do commit.
- [ ] Percorrer trees e blobs recursivamente.
- [ ] Restaurar os arquivos do snapshot.
- [ ] Remover arquivos rastreados que não pertencem ao snapshot.
- [ ] Impedir sobrescrita silenciosa de alterações locais.
- [ ] Atualizar `HEAD` de forma coerente.
- [ ] Atualizar o stage após a restauração.
- [ ] Evitar alterações na pasta `.versiona`, exceto nos metadados necessários.
- [ ] Cobrir restauração e cenários de conflito com testes.

Resultado esperado:

```bash
versiona checkout <hash>
```

O diretório de trabalho passa a representar o snapshot selecionado.

## Fase 8: melhorias do MVP

- [ ] Padronizar exceções de domínio.
- [ ] Refinar mensagens e códigos de saída.
- [ ] Implementar gravação atômica de arquivos internos.
- [ ] Validar integridade de objetos ao lê-los.
- [ ] Tratar permissões e arquivos inacessíveis.
- [ ] Tratar caminhos em Windows, Linux e macOS.
- [ ] Adicionar testes de integração da jornada completa.
- [ ] Adicionar análise estática e padronização de código.
- [ ] Documentar instalação e uso.
- [ ] Criar um pacote executável distribuível.
- [ ] Avaliar desempenho e consumo de memória.

## Fase 9: funcionalidades futuras

- [ ] Implementar `branch`.
- [ ] Implementar `diff`.
- [ ] Implementar `tag`.
- [ ] Implementar `merge`.
- [ ] Implementar `config`.
- [ ] Criar suporte a `.versionaignore`.
- [ ] Permitir hashes abreviados sem ambiguidade.
- [ ] Implementar inspeção de objetos.
- [ ] Implementar detecção e resolução de conflitos.
- [ ] Implementar compactação de objetos.
- [ ] Implementar coleta de objetos não referenciados.
- [ ] Avaliar armazenamento remoto e sincronização.
- [ ] Preparar a especificação funcional para o projeto `versiona-go`.
