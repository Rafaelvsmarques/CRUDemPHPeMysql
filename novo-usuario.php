<?php if (!defined('CRUD_ENTRY')) { http_response_code(404); exit; } ?>
<h1>Novo usuário fictício</h1>
<form action="?page=salvar" method="post">
<input type="hidden" name="csrf" value="<?=escape($_SESSION['csrf'])?>">
<input type="hidden" name="acao" value="cadastrar">
<div class="mb-3"><label for="nome">Nome fictício</label><input class="form-control" id="nome" name="nome" maxlength="120" required></div>
<div class="mb-3"><label for="email">E-mail fictício</label><input class="form-control" id="email" name="email" type="email" maxlength="254" required></div>
<div class="mb-3"><label for="senha">Senha de teste (12 a 72 caracteres)</label><input class="form-control" id="senha" name="senha" type="password" minlength="12" maxlength="72" autocomplete="new-password" required></div>
<div class="mb-3"><label for="data_nasc">Data de nascimento fictícia (opcional)</label><input class="form-control" id="data_nasc" name="data_nasc" type="date"></div>
<button class="btn btn-primary" type="submit">Cadastrar</button>
</form>
