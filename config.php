<?php
// Dados de conexão com o banco de dados
$host = "localhost";
$user = "root";
$password = "";
$database = "cadastro";

// Criar conexão
$conn = new mysqli($host, $user, $password, $database);

// Verificar conexão
if ($conn->connect_error) {
    die("Erro na conexão com o banco de dados: " . $conn->connect_error);
}
?>
