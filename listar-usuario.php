<?php
if (!defined('CRUD_ENTRY')) { http_response_code(404); exit; }
$res=$conn->query('SELECT id,nome,email,data_nasc FROM usuarios ORDER BY id');
?>
<h1>Usuários fictícios</h1>
<?php if (!$res->num_rows): ?><p>Nenhum registro encontrado.</p><?php else: ?>
<div class="table-responsive"><table class="table table-striped"><caption>Registros de demonstração</caption><thead><tr><th scope="col">ID</th><th scope="col">Nome</th><th scope="col">E-mail</th><th scope="col">Data</th><th scope="col">Ações</th></tr></thead><tbody>
<?php while ($row=$res->fetch_assoc()): ?><tr><td><?=escape($row['id'])?></td><td><?=escape($row['nome'])?></td><td><?=escape($row['email'])?></td><td><?=escape($row['data_nasc'])?></td><td>
<a class="btn btn-secondary" href="?page=editar&amp;id=<?=escape($row['id'])?>">Editar</a>
<form class="d-inline" method="post" action="?page=salvar"><input type="hidden" name="acao" value="excluir"><input type="hidden" name="id" value="<?=escape($row['id'])?>"><input type="hidden" name="csrf" value="<?=escape($_SESSION['csrf'])?>"><button class="btn btn-danger" type="submit">Excluir</button></form>
</td></tr><?php endwhile; ?></tbody></table></div><?php endif; ?>
