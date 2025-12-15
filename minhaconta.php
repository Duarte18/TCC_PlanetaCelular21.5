<?php
session_start();
require_once "conexao.php";


$usuarioId = $_SESSION['usuario']['id'];
$mensagem = "";

// Atualizar dados do usuário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);

    $sql = "UPDATE usuarios SET nome = ?, email = ?, telefone = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $nome, $email, $telefone, $usuarioId);

    if ($stmt->execute()) {
        $mensagem = "Alterações salvas com sucesso!";

        // Atualiza os dados na sessão para refletir as mudanças
        $_SESSION['usuario']['nome'] = $nome;
        $_SESSION['usuario']['email'] = $email;
        $_SESSION['usuario']['telefone'] = $telefone;
    } else {
        $mensagem = "Erro ao salvar as alterações: " . $conn->error;
    }
}

// Buscar dados atualizados do usuário no banco
$sql = "SELECT nome, email, telefone FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuarioId);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

// Verifica se os dados do usuário foram encontrados
if ($usuario) {
    // Dados encontrados, você pode usá-los com segurança
    $nome = htmlspecialchars($usuario['nome']);
    $email = htmlspecialchars($usuario['email']);
    $telefone = htmlspecialchars($usuario['telefone']);
} else {
    // Dados não encontrados, trate o erro adequadamente
    $nome = $email = $telefone = '';
    $mensagem = "Erro ao carregar os dados do usuário.";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Minha Conta</title>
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
    .sidebar a:hover {
      background-color: #4F4F4F;
      border-left-color: #4F4F4F;
    }
    .sidebar a.active {
      background-color: #4F4F4F;
      border-left-color: #4F4F4F;
    }
    .sidebar a i {
      margin-right: 12px;
    }
    .main-content {
      margin-left: 220px;
      padding: 30px;
      flex: 1;
      background-color: #f5f5f5;
      max-width: 800px;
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
      color: green;
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <a href="minhaconta.php" class="active"><i class="fa-solid fa-user"></i> Minha Conta</a>
    <a href="meuspedidos.php"><i class="fa-solid fa-box"></i> Meus Pedidos</a>
    <a href="https:\\wa.me\5514996782323"><i class="fa-solid fa-headset"></i> Suporte</a>
    <a href="alterarsenha.php"><i class="fa-solid fa-key"></i> Alterar Senha</a>
    <a href="index.html">Voltar Página Inicial</a>
  </div>

  <div class="main-content">
    <h1>Minha Conta</h1>
    <form method="POST">
      <label for="nome">Nome Completo:</label>
      <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($usuario['nome']) ?>" required>

      <label for="email">E-mail:</label>
      <input type="email" id="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required>

      <label for="telefone">Telefone:</label>
      <input type="tel" id="telefone" name="telefone" value="<?= htmlspecialchars($usuario['telefone']) ?>">

      <button type="submit">Salvar Alterações</button>
    </form>

    <?php if (!empty($mensagem)): ?>
      <div class="message"><?= htmlspecialchars($mensagem) ?></div>
    <?php endif; ?>
  </div>

  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>
