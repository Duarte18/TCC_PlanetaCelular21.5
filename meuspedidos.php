<?php
session_start();
require_once "conexao.php";

// Se o usuário não estiver logado, redirecionar
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$usuarioId = $_SESSION['usuario']['id'];

// Buscar pedidos do usuário
$sql = "
    SELECT 
        p.id AS codigo_pedido,
        p.status,
        p.previsao_entrega,
        p.mensagem,
        p.valor,
        m.nome AS nome_modelo,
        d.nome AS nome_reparo
    FROM pedidos p
    LEFT JOIN modelos m ON p.id_modelo = m.id
    LEFT JOIN defeitos d ON p.id_reparo = d.id
    WHERE p.id_cliente = ?
    ORDER BY p.id DESC
";


$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuarioId);
$stmt->execute();
$pedidos = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Meus Pedidos</title>

  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      display: flex;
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
      font-weight: bold;
      border-left: 5px solid transparent;
      transition: 0.3s;
    }
    .sidebar a:hover {
      background-color: #4F4F4F;
      border-left-color: #4F4F4F;
    }
    .sidebar a.active {
      background-color: #4F4F4F;
      border-left-color: #4F4F4F;
    }
    .main-content {
      margin-left: 220px;
      padding: 30px;
      width: 100%;
      max-width: 900px;
    }
    h1 {
      color: #4F4F4F;
    }
    .pedido {
      background: white;
      padding: 15px;
      border-radius: 6px;
      margin-bottom: 15px;
      box-shadow: 0 0 5px #ccc;
    }
    .pedido strong {
      color: #333;
    }
  </style>
</head>
<body>

  <div class="sidebar">
    <a href="minhaconta.php"><i class="fa-solid fa-user"></i> Minha Conta</a>
    <a href="meuspedidos.php" class="active"><i class="fa-solid fa-box"></i> Meus Pedidos</a>
    <a href="https:\\wa.me\5514996782323"><i class="fa-solid fa-headset"></i> Suporte</a>
    <a href="alterarsenha.php"><i class="fa-solid fa-key"></i> Alterar Senha</a>
    <a href="index.html">Voltar Página Inicial</a>
  </div>

  <div class="main-content">
      <h1>Meus Pedidos</h1>

      <?php if ($pedidos->num_rows === 0): ?>
          <p>Nenhum pedido encontrado.</p>
      <?php else: ?>
          <?php while ($p = $pedidos->fetch_assoc()): ?>
              <div class="pedido">
                  <p><strong>Código do Pedido:</strong> <?= $p['codigo_pedido'] ?></p>
                  <p><strong>Modelo:</strong> <?= $p['nome_modelo'] ?></p>
                  <p><strong>Reparo:</strong> <?= $p['nome_reparo'] ?></p>
                  <p><strong>Status:</strong> <?= $p['status'] ?></p>
                  <p><strong>Previsão de Entrega:</strong> <?= $p['previsao_entrega'] ?></p>
                  <p><strong>Mensagem:</strong> <?= $p['mensagem'] ?></p>
                  <p><strong>Valor:</strong> R$ <?= $p['valor'] ?></p>
              </div>
          <?php endwhile; ?>
      <?php endif; ?>
  </div>

  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>
