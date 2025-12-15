<?php
session_start();
require_once "conexao.php";

// 🔒 Verifica se o usuário está logado
if (!isset($_SESSION['usuario']) || !isset($_SESSION['usuario']['id'])) {
    header("Location: login.php");
    exit();
}

$usuarioId = $_SESSION['usuario']['id'];
$mensagem = "";
$classeMensagem = "";

// 🧩 Quando o formulário é enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $senhaAtual = $_POST['senhaAtual'] ?? '';
    $novaSenha = $_POST['novaSenha'] ?? '';
    $confirmarSenha = $_POST['confirmarSenha'] ?? '';

    // ✅ Verifica se os campos foram preenchidos
    if (empty($senhaAtual) || empty($novaSenha) || empty($confirmarSenha)) {
        $mensagem = "Preencha todos os campos.";
        $classeMensagem = "error";
    } elseif ($novaSenha !== $confirmarSenha) {
        $mensagem = "As senhas não coincidem.";
        $classeMensagem = "error";
    } else {
        // Busca a senha atual do banco
        $sql = "SELECT senha FROM usuarios WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $usuarioId);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc();

        if ($usuario && password_verify($senhaAtual, $usuario['senha'])) {
            // Atualiza a senha no banco
            $novaSenhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);

            $updateSql = "UPDATE usuarios SET senha = ? WHERE id = ?";
            $updateStmt = $conn->prepare($updateSql);
            $updateStmt->bind_param("si", $novaSenhaHash, $usuarioId);

            if ($updateStmt->execute()) {
                $mensagem = "Senha alterada com sucesso!";
                $classeMensagem = "success";
            } else {
                $mensagem = "Erro ao alterar senha: " . $conn->error;
                $classeMensagem = "error";
            }
        } else {
            $mensagem = "Senha atual incorreta.";
            $classeMensagem = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Alterar Senha</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      display: flex;
      min-height: 100vh;
      background-color: #f5f5f5;
    }

    .sidebar {
      width: 220px;
      background-color: #363636;
      color: white;
      display: flex;
      flex-direction: column;
      padding-top: 20px;
      position: fixed;
      top: 0;
      bottom: 0;
    }

    .sidebar a {
      padding: 15px 20px;
      text-decoration: none;
      color: white;
      display: flex;
      align-items: center;
      font-weight: bold;
      border-left: 5px solid transparent;
      transition: background-color 0.3s, border-color 0.3s;
    }

    .sidebar a:hover,
    .sidebar a.active {
      background-color: #4F4F4F;
      border-left-color: #4F4F4F;
    }

    .main-content {
      margin-left: 220px;
      padding: 30px;
      flex: 1;
      background-color: #f5f5f5;
      max-width: 500px;
      width: 100%;
      box-sizing: border-box;
    }

    h1 {
      color: #4F4F4F;
      margin-bottom: 20px;
    }

    form label {
      display: block;
      margin: 12px 0 5px;
    }

    form input {
      width: 100%;
      padding: 8px;
      font-size: 1em;
      border-radius: 4px;
      border: 1px solid #ccc;
      box-sizing: border-box;
    }

    form button {
      margin-top: 20px;
      padding: 12px 20px;
      background-color: #007bff;
      color: white;
      font-size: 1em;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    form button:hover {
      background-color: #0056b3;
    }

    .message {
      margin-top: 20px;
      font-weight: bold;
    }

    .message.success {
      color: green;
    }

    .message.error {
      color: red;
    }
  </style>
</head>
<body>

  <div class="sidebar">
    <a href="minhaconta.php"><i class="fa-solid fa-user"></i> Minha Conta</a>
    <a href="meuspedidos.php"><i class="fa-solid fa-box"></i> Meus Pedidos</a>
    <a href="https:\\wa.me\5514996782323"><i class="fa-solid fa-headset"></i> Suporte</a>
    <a href="alterarsenha.php" class="active"><i class="fa-solid fa-key"></i> Alterar Senha</a>
    <a href="index.html">Voltar Página Inicial</a>
  </div>

  <div class="main-content">
    <h1>Alterar Senha</h1>

    <form method="POST">
      <label for="senhaAtual">Senha Atual:</label>
      <input type="password" id="senhaAtual" name="senhaAtual" required placeholder="Digite sua senha atual" />

      <label for="novaSenha">Nova Senha:</label>
      <input type="password" id="novaSenha" name="novaSenha" required placeholder="Digite a nova senha" />

      <label for="confirmarSenha">Confirmar Nova Senha:</label>
      <input type="password" id="confirmarSenha" name="confirmarSenha" required placeholder="Confirme a nova senha" />

      <button type="submit">Alterar Senha</button>
    </form>

    <?php if (!empty($mensagem)): ?>
      <div class="message <?= htmlspecialchars($classeMensagem) ?>">
        <?= htmlspecialchars($mensagem) ?>
      </div>
    <?php endif; ?>
  </div>

  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>
