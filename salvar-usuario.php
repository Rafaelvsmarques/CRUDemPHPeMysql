<?php
declare(strict_types=1);
if (!defined('CRUD_ENTRY')) { http_response_code(404); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf'] ?? null, $_SESSION['csrf'])) {
    http_response_code(403); exit('Solicitação não autorizada.');
}
$acao = $_POST['acao'] ?? null;
if ($acao === 'cadastrar') {
    [$nome,$email,$senha,$data] = validated_user($_POST,true);
    $stmt=$conn->prepare('INSERT INTO usuarios (nome,email,senha,data_nasc) VALUES (?,?,?,?)');
    $stmt->bind_param('ssss',$nome,$email,$senha,$data);
} elseif ($acao === 'editar') {
    $id=valid_id($_POST['id'] ?? null);
    [$nome,$email,$senha,$data]=validated_user($_POST,false);
    if ($senha === null) {
        $stmt=$conn->prepare('UPDATE usuarios SET nome=?,email=?,data_nasc=? WHERE id=?');
        $stmt->bind_param('sssi',$nome,$email,$data,$id);
    } else {
        $stmt=$conn->prepare('UPDATE usuarios SET nome=?,email=?,senha=?,data_nasc=? WHERE id=?');
        $stmt->bind_param('ssssi',$nome,$email,$senha,$data,$id);
    }
} elseif ($acao === 'excluir') {
    $id=valid_id($_POST['id'] ?? null);
    $stmt=$conn->prepare('DELETE FROM usuarios WHERE id=?');
    $stmt->bind_param('i',$id);
} else {
    throw new InvalidArgumentException('Ação inválida.');
}
$stmt->execute();
$stmt->close();
header('Location: ?page=listar', true, 303);
exit;
