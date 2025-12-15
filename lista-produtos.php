<?php
header("Content-Type: application/json; charset=utf-8");
error_reporting(E_ALL);
ini_set('display_errors', 1);

require "conexao.php";

// Verifica se a conexão está ok
if ($conn->connect_errno) {
    echo json_encode([
        "error" => "Falha na conexão com o banco de dados: " . $conn->connect_error
    ]);
    exit;
}

$sql = "SELECT * FROM produtos ORDER BY id DESC";
$result = $conn->query($sql);

if (!$result) {
    echo json_encode([
        "error" => "Erro na consulta SQL: " . $conn->error,
        "query" => $sql
    ]);
    exit;
}

$produtos = [];
while ($row = $result->fetch_assoc()) {
    $produtos[] = $row;
}

// Retorna os produtos
echo json_encode($produtos);
?>
