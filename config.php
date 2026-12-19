<?php
declare(strict_types=1);
if (!defined('CRUD_ENTRY')) { http_response_code(404); exit; }
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$host = getenv('CRUD_DB_HOST') ?: '127.0.0.1';
$name = getenv('CRUD_DB_NAME');
$user = getenv('CRUD_DB_USER');
$password = getenv('CRUD_DB_PASSWORD');
if (!$name || !$user || $password === false || $password === '') {
    throw new RuntimeException('Configure as variáveis de ambiente do banco de demonstração.');
}
$conn = new mysqli($host, $user, $password, $name);
$conn->set_charset('utf8mb4');
