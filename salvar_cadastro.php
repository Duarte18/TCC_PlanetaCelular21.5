<?php
require_once "conexao.php";
header("Content-Type: application/json; charset=UTF-8");

$response = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"]);
    $nascimento = $_POST["nascimento"];
    $telefone = trim($_POST["telefone"]);
    $email = trim($_POST["email"]);
    $senha = $_POST["senha"];
    $confirmar = $_POST["confirmar"];

    if ($senha !== $confirmar) {
        echo json_encode(["success" => false, "message" => "As senhas não coincidem!"]);
        exit;
    }

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    // Verificar se o e-mail já existe
    $sqlCheck = "SELECT id FROM usuarios WHERE email = ?";
    $stmt = $conn->prepare($sqlCheck);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo json_encode(["success" => false, "message" => "E-mail já cadastrado!"]);
        exit;
    }

    $stmt->close();

    // Inserir novo usuário
    $sql = "INSERT INTO usuarios (nome, data_nascimento, telefone, email, senha) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $nome, $nascimento, $telefone, $email, $senhaHash);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Cadastro realizado com sucesso!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Erro ao cadastrar."]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(["success" => false, "message" => "Requisição inválida."]);
}
?>
