<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header("Content-Type: text/plain");
require_once "conexao.php";
$data = json_decode(file_get_contents("php://input"), true);

$cliente_id = $data["cliente_id"] ?? null;
$modelo_id  = $data["modelo_id"] ?? null;
$reparo_id  = $data["reparo_id"] ?? null;

$endereco = $data["endereco"] ?? '';
$telefone = $data["telefone"] ?? '';
$status   = $data["status"] ?? '';
$previsao = $data["previsao"] ?? '';
$valor    = $data["valor"] ?? '';
$mensagem = $data["mensagem"] ?? '';

$stmt = $conn->prepare("
    INSERT INTO pedidos 
    (id_cliente, id_modelo, id_reparo, endereco, telefone, status, previsao_entrega, mensagem, valor)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "iiisssssd",
    $cliente_id,   // 1
    $modelo_id,    // 2
    $reparo_id,    // 3
    $endereco,     // 4
    $telefone,     // 5
    $status,       // 6
    $previsao,     // 7
    $mensagem,     // 8
    $valor         // 9
);


if (!$stmt->execute()) {
    echo json_encode([
        "success" => false,
        "erro_sql" => $stmt->error
    ]);
    exit;
}

echo json_encode(["success" => true]);
?>
