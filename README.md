# CRUD em PHP e MySQL — proposta de modernização defensiva

Projeto de aprendizagem legado. Esta revisão proposta preserva o histórico Git, elimina credenciais do código atual (configuração por ambiente), usa consultas parametrizadas, protege alterações com POST e token CSRF, valida entradas, escapa HTML e gera hashes de senhas com password_hash. Não exibe hashes nem detalhes de falhas de banco ao visitante.

## Executar em ambiente de laboratório
PHP 8.2+, extensão mysqli, MySQL local. Crie banco e usuário de menor privilégio e execute `schema.sql` em um banco de testes novo. Defina `CRUD_DB_HOST`, `CRUD_DB_NAME`, `CRUD_DB_USER` e `CRUD_DB_PASSWORD` como variáveis de ambiente. Execute `php -S 127.0.0.1:8000` na raiz.

Não migre um banco real sem backup e avaliação. A coluna senha precisa suportar 255 caracteres; dados legados com hashes fracos exigiriam redefinição de senha. O projeto não possui autenticação/autorização; **não expor na internet**. Se existirem credenciais reais em commits antigos, revogue-as; o histórico não foi reescrito.

## Verificação
```
php -l index.php
php tests/validation.php
```
CI proposta para verificação sintática e funções puras. Testes integrados com MySQL ainda pendentes, portanto a alteração deve permanecer em revisão até validação. Implementação assistida por IA.
