# CRUD em PHP e MySQL — laboratório de desenvolvimento web

[Executar](#executar-em-ambiente-de-laboratório) · [Verificação](#verificação) · [English](#english)

Projeto de aprendizagem legado. A modernização defensiva preserva o histórico Git, elimina credenciais do código atual (configuração por ambiente), usa consultas parametrizadas, protege alterações com POST e token CSRF, valida entradas, escapa HTML e gera hashes de senhas com password_hash. Não exibe hashes nem detalhes de falhas de banco ao visitante.

## Executar em ambiente de laboratório
PHP 8.2+, extensão mysqli, MySQL local. Crie banco e usuário de menor privilégio e execute `schema.sql` em um banco de testes novo. Defina `CRUD_DB_HOST`, `CRUD_DB_NAME`, `CRUD_DB_USER` e `CRUD_DB_PASSWORD` como variáveis de ambiente. Execute `php -S 127.0.0.1:8000` na raiz.

Não migre um banco real sem backup e avaliação. A coluna senha precisa suportar 255 caracteres; dados legados com hashes fracos exigiriam redefinição de senha. O projeto não possui autenticação/autorização; **não expor na internet**. Se existirem credenciais reais em commits antigos, revogue-as; o histórico não foi reescrito.

## Verificação
```
php -l index.php
php tests/validation.php
```
A CI verifica sintaxe, funções puras e integração HTTP com um MySQL 8 descartável. O teste integrado exercita cadastro, listagem, edição, exclusão, CSRF, validação e hash de senha em dados fictícios. A [execução de CI validada](https://github.com/Rafaelvsmarques/CRUDemPHPeMysql/actions/runs/51624655366) registrou sucesso nas verificações de sintaxe, funções de validação e integração HTTP/MySQL; a integração exige um banco vazio isolado chamado `crud_ci`, nunca uma base real. Implementação assistida por IA.


## Fluxo / Workflow

```mermaid
flowchart LR
  A[Formulário] --> B[PHP: validação e CSRF]
  B --> C[Consultas parametrizadas]
  C --> D[(MySQL de teste)]
```

## English

Legacy educational PHP/MySQL CRUD project preserved as part of the author's development history. The merged defensive modernization uses parameterized queries, POST/CSRF protection, input validation, escaped output and password hashing. Requires PHP 8.2+, mysqli and a disposable local MySQL database; see the setup above. No authentication or authorization is implemented: do not expose it publicly. The original Git history remains intact.
