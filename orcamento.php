<?php
session_start();
require_once("conexao.php");


if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$id_cliente = $_SESSION['usuario']['id'];

$id_cliente = $_SESSION['usuario']['id'];
$marca     = isset($_POST['marca']) ? htmlspecialchars($_POST['marca']) : '';
$modelo    = isset($_POST['modelo']) ? htmlspecialchars($_POST['modelo']) : '';
$defeito   = isset($_POST['defeito']) ? htmlspecialchars($_POST['defeito']) : '';
$telefone  = isset($_POST['telefone']) ? htmlspecialchars($_POST['telefone']) : '';
$coleta    = isset($_POST['coleta']) ? 'Sim' : 'Não';
$endereco = $coleta ? htmlspecialchars($_POST['endereco'] ?? '') : 'Coleta não solicitada';

$valoresDefeitos = [
  "Tela quebrada" => 100,
  "Bateria"       => 150,
  "Não liga"      => 250,
  "Som"           => 200
];

$valor = $valoresDefeitos[$defeito] ?? 0;

if ($valor > 0) {
  switch ($marca) {
    case "Samsung":  $valor *= 1.3; break;
    case "iPhone":   $valor *= 1.5; break;
    case "LG":       $valor *= 1.2; break;
    case "Motorola": $valor *= 1.2; break;
    case "Xiaomi":   $valor *= 1.4; break;
  }
}

if ($coleta) {
  $valor += 50;
}

function getIdPorNome($conn, $tabela, $nome) {
  $stmt = $conn->prepare("SELECT id FROM $tabela WHERE nome = ?");
  $stmt->bind_param("s", $nome);
  $stmt->execute();
  $result = $stmt->get_result();
  if ($result->num_rows > 0) {
    $id = $result->fetch_assoc()['id'];
  } else {
    $insert = $conn->prepare("INSERT INTO $tabela (nome) VALUES (?)");
    $insert->bind_param("s", $nome);
    $insert->execute();
    $id = $insert->insert_id;
    $insert->close();
  }
  $stmt->close();
  return $id;
}


$id_marca   = getIdPorNome($conn, "marcas", $marca);
$id_modelo  = getIdPorNome($conn, "modelos", $modelo);
$id_defeito = getIdPorNome($conn, "defeitos", $defeito);

$sql = "INSERT INTO orcamentos (id_cliente, id_marca, id_modelo, id_defeito, telefone, endereco, coleta, vlr_orcamento)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iiiisssd", $id_cliente, $id_marca, $id_modelo, $id_defeito, $telefone, $endereco, $coleta, $valor);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirmar'])) {


  if ($stmt->execute()) {
    echo "<script>
            window.location.href = 'orcamento.html';
          </script>";
} else {
    echo "<script>
            window.location.href = 'orcamento.html';
          </script>";
}
exit;

  header("Location: orcamento.html");
  exit;
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Confirmação de Orçamento</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="orcamento-style.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
    />
  </head>
  <body>
    <!-- Cabeçalho -->
    <header>
      <div class="logo-container">
        <a href="index.html">
          <img src="imagens_em_uso/planetacelularlogo.png" alt="Planeta Celular" class="logo" />
        </a>
      </div>
      <button class="menu-toggle">
        <span aria-label="Abrir menu">☰</span>
      </button>

      <nav class="nav-menu">
        <ul>
          <li><a href="orcamento.html">Orçamento</a></li>
          <li><a href="produtos.php">Produto</a></li>
          <li><a href="https://wa.me/5514996782323" target="_blank">Contato</a></li>
          <li id="login-item"><a href="login.php">Entre / Cadastre-se</a></li>
        </ul>
      </nav>
    </header>

    <!-- Formulário de Confirmação de Orçamento -->
    <main>
      <div class="orcamento-container">
        <div class="orcamento-fundo">
          <h1 class="orcamento-titulo">
            <img src="imagens_em_uso/solicite_orcamento.png" alt="Solicite Orçamento" />
          </h1>

          <form action="orcamento.php" method="post">
            <div class="info-box">
              <label for="marca">Marca:</label>
              <input type="text" id="marca" name="marca" value="<?php echo $marca; ?>" readonly />
            </div>

            <div class="info-box">
              <label for="modelo">Modelo:</label>
              <input type="text" id="modelo" name="modelo" value="<?php echo $modelo; ?>" readonly />
            </div>

            <div class="info-box">
              <label for="defeito">Defeito:</label>
              <input type="text" id="defeito" name="defeito" value="<?php echo $defeito; ?>" readonly />
            </div>

            <div class="info-box">
              <label for="telefone">Telefone:</label>
              <input type="text" id="telefone" name="telefone" value="<?php echo $telefone; ?>" readonly />
            </div>

            <div class="info-box">
              <label for="endereco">Endereço:</label>
              <input type="text" id="endereco" name="endereco" 
                     value="<?php echo !empty($endereco) ? $endereco : 'Coleta não solicitada'; ?>" readonly />
            </div>

            <br><br>
            <p><strong>Valor do Orçamento:</strong> R$ <span id="valor-orcamento"><?= number_format($valor, 2, ',', '.') ?></span></p>
            
            <!-- Botões de Ação -->
            <button id="btn-e-orcamento" type="button">Confirmar Orçamento</button>

            <div class="clique-link">
              <a href="orcamento.html" class="botao-menor">Cancelar Orçamento</a>
            </div>
          </form>
        </div>
      </div>
    </main>

    <!-- Rodapé -->
    <footer class="footer">
      <div class="footer-container">
        <div class="footer-column">
          <h3>Endereço / Contato</h3>
          <ul>
            <li>📍 Rua Quinze de Novembro, 550, Centro</li>
            <li><a href="https://wa.me/5514996782323" target="_blank">
              <i class="fab fa-whatsapp"></i> (14) 99712-8655
            </a></li>
            <li>✉️ suporte@planetacelular.com</li>
          </ul>
        </div>

        <div class="footer-column">
          <h3>Links Rápidos</h3>
          <ul>
            <li><a href="index.html">Início</a></li>
            <li><a href="orcamento.html">Orçamento</a></li>
            <li><a href="produtos.html">Produtos</a></li>
            <li><a href="pedido.html">Status do reparo</a></li>
          </ul>
        </div>

        <div class="footer-column">
          <h3>Redes Sociais</h3>
          <ul>
            <li><a href="https://www.facebook.com/profile.php?id=61572742367532" target="_blank"><i class="fab fa-facebook"></i> Facebook</a></li>
            <li><a href="https://www.instagram.com/planetacelular14/" target="_blank"><i class="fab fa-instagram"></i> Instagram</a></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <p>&copy; 2025 Planeta Celular. Todos os direitos reservados.</p>
      </div>
    </footer>

    <script src="script.js"></script>
    <script>
document.getElementById("btn-e-orcamento").addEventListener("click", function() {
  // Mostra o pop-up antes de enviar
  if (confirm("Deseja realmente confirmar o orçamento?")) {
    // Cria um campo oculto para enviar o 'confirmar' para o PHP
    const inputConfirmar = document.createElement("input");
    inputConfirmar.type = "hidden";
    inputConfirmar.name = "confirmar";
    inputConfirmar.value = "1";
    document.querySelector("form").appendChild(inputConfirmar);

    // Agora envia o formulário
    document.querySelector("form").submit();
  } else {
    alert("Confirmação cancelada.");
  }
});
</script>
  </body>
</html>
