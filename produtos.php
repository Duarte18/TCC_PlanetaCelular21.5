<?php
session_start();
include("conexao.php");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Produtos - Planeta Celular</title>
  <link rel="stylesheet" href="produtos.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
</head>
<body>
<script>
fetch("verificar_sessao.php")
  .then(r => r.json())
  .then(usuario => {
    const loginItem = document.getElementById("login-item");

    if (usuario) {
      loginItem.innerHTML = `
        <div class="dropdown-usuario">
          <i class="fa-solid fa-user" id="icone-usuario" style="cursor: pointer;"></i>
          <ul class="dropdown-menu" id="menu-usuario">
            <li><a href="minhaconta.php">Minha conta</a></li>
            <li><a href="logout.php" id="sair-conta">Sair</a></li>
          </ul>
        </div>
      `;
      navMenu.appendChild(itemUsuario);
    }
      // Ações do dropdown
      document.getElementById("icone-usuario").addEventListener("click", (e) => {
        e.stopPropagation();
        document.getElementById("menu-usuario").classList.toggle("aberto");
      });

      document.addEventListener("click", (e) => {
        const aberto = document.getElementById("menu-usuario").classList.contains("aberto");
        const clicouDentro = e.target.closest(".dropdown-usuario");
        if (aberto && !clicouDentro) {
          document.getElementById("menu-usuario").classList.remove("aberto");
        }
      });

      // Botão sair
      document.getElementById("sair-conta").addEventListener("click", (e) => {
        e.preventDefault();
        window.location.href = "logout.php";
      });
    })
    .catch(() => {
      console.warn("Erro ao verificar sessão.");
    });
</script>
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
      <li><a href="produtos.php" class="ativo">Produtos</a></li>
      <li><a href="https://wa.me/5514996782323" target="_blank">Contato</a></li>
      <li id="login-item"><a href="login.php">Entre / Cadastre-se</a></li>
    </ul>
  </nav>
</header>

  <section class="topo">
    <img src="imagens_em_uso/banner_produto.png" alt="Banner do site" class="banner" />
    <div class="topo-content left-aligned">
      <h2 class="topo-title">Seu smartphone novo ou usado você encontra aqui!</h2>
      <p class="topo-subtitle">Produtos novos e usados com garantia.</p>
      <p class="topo-subtitle2">Todos os produtos novos acompanham nota fiscal.</p>
    </div>
  </section>

  <main>
    <section id="produtos" class="secao">
      <div id="lista-produtos" class="lista-produtos">
      <?php
          $sql = "SELECT * FROM produtos WHERE status = 'Disponivel' ORDER BY id DESC";
          $resultado = $conn->query($sql);

          if ($resultado && $resultado->num_rows > 0) {
            while ($produto = $resultado->fetch_assoc()) {
              $imagem = !empty($produto['imagem']) ? $produto['imagem'] : 'imagens_em_uso/sem-imagem.png';
              $nome = htmlspecialchars($produto['nome']);
              $valorFormatado = isset($produto['valor']) ? number_format((float)$produto['valor'], 2, ',', '.') : '0,00';
              $categoria = htmlspecialchars($produto['categoria']);
              $status = htmlspecialchars($produto['status']);

              echo '<div class="card-produto">';

              // Label da categoria
              $corCategoria = $categoria === 'Usado' ? '#dc3545' : '#28a745';
              echo '<span class="label-categoria" style="background-color:' . $corCategoria . ';">' . $categoria . '</span>';

              // Imagem
              echo '<img src="' . $imagem . '" alt="' . $nome . '">';

              // Nome e preço
              echo '<h3>' . $nome . '</h3>';
              echo '<p class="preco">R$ ' . $valorFormatado . '</p>';

              // Status
              if ($status === 'Esgotado') {
                echo '<p class="status-esgotado">Esgotado</p>';
              } else {
                echo '<p class="status-disponivel">Disponível</p>';
              }

              // Botão WhatsApp
              $mensagem = urlencode("Olá! Tenho interesse no produto: $nome (categoria: $categoria) - Valor: R$ $valorFormatado");
              echo '<a href="https://wa.me/5514996782323?text=' . $mensagem . '" target="_blank" class="button">Tenho Interesse</a>';

              echo '</div>';
            }
          } else {
            echo "<p>Nenhum produto disponível no momento.</p>";
          }
          $conn->close();
          ?>

      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="footer-container">
      <div class="footer-column">
        <h3>Endereço / Contato</h3>
        <ul>
          <li>📍 Rua Quinze de Novembro, 550, Centro</li>
          <li>
            <a href="https://wa.me/SEUNUMERO" target="_blank">
              <i class="fab fa-whatsapp"></i> (14) 99712-8655
            </a>
          </li>
          <li>✉️ suporte@planetacelular.com</li>
        </ul>
      </div>
      <div class="footer-column">
        <h3>Links Rápidos</h3>
        <ul>
          <li><a href="index.php">Início</a></li>
          <li><a href="orcamento.php">Orçamento</a></li>
          <li><a href="produtos.php">Produtos</a></li>
          <li><a href="pedido.php">Status do reparo</a></li>
        </ul>
      </div>
      <div class="footer-column">
        <h3>Redes Sociais</h3>
        <ul>
          <li><a href="https://www.facebook.com/profile.php?id=61572742367532" target="_blank"><i class="fab fa-facebook"></i> Facebook</a></li>
          <li><a href="https://www.instagram.com/planetacelular14/" target="_blank"><i class="fab fa-instagram"></i> Instagram</a></li>
          <li><a href="#">🐦 Twitter</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2025 Planeta Celular. Todos os direitos reservados.</p>
    </div>
  </footer>
</body>
</html>
