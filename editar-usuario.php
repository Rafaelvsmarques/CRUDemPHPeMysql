<?php
if (!defined('CRUD_ENTRY')) { http_response_code(404); exit; }
$id=valid_id($_GET['id'] ?? null);
$stmt=$conn->prepare('SELECT id,nome,email,data_nasc FROM usuarios WHERE id=?');
$stmt->bind_param('i',$id);$stmt->execute();
$stmt->bind_result($userId,$nome,$email,$data);
if (!$stmt->fetch()) throw new InvalidArgumentException('Usuário não encontrado.');
$stmt->close();
?>
<h1>Editar usuário fictício</h1>
<form method="post" action="?page=salvar">
<input type="hidden" name="csrf" value="<?=escape($_SESSION['csrf'])?>">
<input type="hidden" name="acao" value="editar"><input type="hidden" name="id" value="<?=escape($userId)?>">
<div class="mb-3"><label for="nome">Nome</label><input class="form-control" id="nome" name="nome" value="<?=escape($nome)?>" maxlength="120" required></div>
<div class="mb-3"><label for="email">E-mail</label><input class="form-control" id="email" name="email" type="email" value="<?=escape($email)?>" maxlength="254" required></div>
<div class="mb-3"><label for="senha">Nova senha fictícia (opcional)</label><input class="form-control" id="senha" name="senha" type="password" minlength="12" maxlength="72" autocomplete="new-password"></div>
<div class="mb-3"><label for="data_nasc">Data de nascimento</label><input class="form-control" id="data_nasc" name="data_nasc" type="date" value="<?=escape($data)?>"></div>
<button type="submit" class="btn btn-primary">Salvar</button>
</form>
