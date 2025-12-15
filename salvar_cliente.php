<?php
require_once "conexao.php";
$data = json_decode(file_get_contents("php://input"), true);

$nome = trim($data["nome"]);
$email = trim($data["email"]);
$telefone = trim($data["telefone"]);
$senha = password_hash($data["senha"], PASSWORD_BCRYPT);
$data_nascimento = $data["data_nascimento"];

$stmt = $conn->prepare("INSERT INTO usuarios (nome, data_nascimento, telefone, email, senha) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $nome, $data_nascimento, $telefone, $email, $senha);

if ($stmt->execute()) {
  echo json_encode(["success" => true, "message" => "Cliente cadastrado com sucesso!"]);
} else {
  echo json_encode(["success" => false, "message" => "Erro ao cadastrar cliente."]);
}
