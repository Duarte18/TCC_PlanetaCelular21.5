<?php
require_once "conexao.php";

// Lê dados JSON enviados via fetch
$data = json_decode(file_get_contents("php://input"), true);

$id = intval($data['id']);
$nome = $data['nome'];
$email = $data['email'];
$telefone = $data['telefone'];
$data_nascimento = $data['data'];

// Atualiza cliente
$stmt = $conn->prepare("UPDATE usuarios SET nome=?, email=?, telefone=?, data_nascimento=? WHERE id=?");
$stmt->bind_param("ssssi", $nome, $email, $telefone, $data_nascimento, $id);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "error" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
