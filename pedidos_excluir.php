<?php
require_once "conexao.php";
header("Content-Type: application/json");

$codigo = $_POST["codigo"] ?? null;

if (!$codigo) {
    echo json_encode([
        "success" => false,
        "message" => "Código não enviado."
    ]);
    exit;
}

// Busca o ID do pedido pelo código
$sql = $conn->prepare("SELECT id FROM pedidos WHERE codigo_pedido = ?");
$sql->bind_param("s", $codigo);
$sql->execute();
$result = $sql->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        "success" => false,
        "message" => "Pedido não encontrado."
    ]);
    exit;
}

$pedido = $result->fetch_assoc();
$id = $pedido["id"];

// Apaga o pedido
$del = $conn->prepare("DELETE FROM pedidos WHERE id = ?");
$del->bind_param("i", $id);

if ($del->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Erro ao excluir: " . $del->error
    ]);
}

?>
