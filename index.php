<?php
declare(strict_types=1);
define('CRUD_ENTRY', true);
require __DIR__.'/helpers.php';
session_start(['cookie_httponly'=>true, 'cookie_samesite'=>'Strict', 'cookie_secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off']);
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
$page = is_string($_GET['page'] ?? null) ? $_GET['page'] : 'home';
$error = null;
try {
    if (!in_array($page,['home','novo','listar','editar','salvar'],true)) {
        http_response_code(404); $page='home';
    }
    if ($page !== 'home') require __DIR__.'/config.php';
    if ($page === 'salvar') {
        require __DIR__.'/salvar-usuario.php';
    }
} catch (InvalidArgumentException $e) {
    http_response_code(400); $error = $e->getMessage(); $page='home';
} catch (Throwable $e) {
    http_response_code(500); error_log('CRUD demo: '.get_class($e)); $error='Não foi possível concluir a operação.'; $page='home';
}
?><!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>CRUD PHP/MySQL — Laboratório</title><link rel="stylesheet" href="css/bootstrap.min.css"></head><body>
<nav class="navbar navbar-light bg-light"><div class="container"><a class="navbar-brand" href="index.php">CRUD de laboratório</a><a href="?page=novo">Novo</a><a href="?page=listar">Listar</a></div></nav>
<main class="container py-4">
<p class="alert alert-warning">Laboratório local: use somente dados fictícios. Não contém autenticação nem autorização de produção.</p>
<?php if ($error !== null): ?><p role="alert" class="alert alert-danger"><?=escape($error)?></p><?php endif; ?>
<?php
try {
    switch ($page) {
        case 'novo': require __DIR__.'/novo-usuario.php'; break;
        case 'listar': require __DIR__.'/listar-usuario.php'; break;
        case 'editar': require __DIR__.'/editar-usuario.php'; break;
        default: echo '<h1>Cadastro demonstrativo</h1><p>Exercício de PHP e MySQL com consultas parametrizadas e validação.</p>';
    }
} catch (InvalidArgumentException $e) {
    echo '<p role="alert" class="alert alert-danger">'.escape($e->getMessage()).'</p>';
} catch (Throwable $e) {
    error_log('CRUD demo: '.get_class($e));
    echo '<p role="alert" class="alert alert-danger">Não foi possível concluir a operação.</p>';
}
?>
</main></body></html>
