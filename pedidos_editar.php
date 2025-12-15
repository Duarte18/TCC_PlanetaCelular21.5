<?php
header("Content-Type: application/json");
require_once "conexao.php";

$id = $_POST['id'] ?? null;
$status = $_POST['status'] ?? null;
$previsao = $_POST['previsao_entrega'] ?? null;
$mensagem = $_POST['mensagem'] ?? null;

if (!$id) {
    echo json_encode(["success" => false, "message" => "ID do pedido não enviado"]);
    exit;
}

$sql = "UPDATE pedidos 
        SET 
            status = ?, 
            previsao_entrega = ?, 
            mensagem = ?
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssi", $status, $previsao, $mensagem, $id);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => $stmt->error]);
}
?>
