<?php
session_start();
require_once "conexao.php"; // mantém sua conexão existente

header('Content-Type: application/json');

$email = trim($_POST['email'] ?? '');
$senha = trim($_POST['senha'] ?? '');

// Verifica se é o admin fixo
if ($email === 'planetacelular@admin.com.br' && $senha === '123456') {
    $_SESSION['usuario'] = [
        'nome' => 'Admin',
        'email' => $email,
        'isAdmin' => true
    ];

    echo json_encode([
        'success' => true,
        'redirect' => 'administrador.html',
        'message' => 'Login de administrador realizado com sucesso!'
    ]);
    exit;
}

// Verificação para usuários comuns
if (!empty($email) && !empty($senha)) {
    $stmt = $conn->prepare("SELECT id, nome, email, senha, telefone FROM usuarios WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();

        // Verifica a senha (criptografada)
        if (password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario'] = [
                'id' => $usuario['id'],
                'nome' => $usuario['nome'],
                'email' => $usuario['email'],
                'telefone' => $usuario['telefone'],
                'isAdmin' => false
            ];

            echo json_encode([
                'success' => true,
                'message' => 'Login realizado com sucesso!'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Senha incorreta.'
            ]);
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Usuário não encontrado.'
        ]);
    }

    $stmt->close();
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Preencha todos os campos.'
    ]);
}
