<?php
session_start();
if (isset($_SESSION["usuario_id"])) {
  header("Location: index.html");
  exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login / Cadastro</title>
    <link rel="stylesheet" href="style.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
    />
  </head>
  <body>
    <header>
      <div class="logo-container">
        <a href="index.html">
          <img src="imagens_em_uso/planetacelularlogo.png" alt="Planeta Celular" class="logo" />
        </a>
      </div>
      <button class="menu-toggle"><span aria-label="Abrir menu">☰</span></button>
      <nav class="nav-menu">
        <ul>
          <li><a href="orcamento.html">Orçamento</a></li>
          <li><a href="produtos.php">Produto</a></li>
          <li><a href="https:\\wa.me\5514996782323" target="_blank">Contato</a></li>
          <li id="login-item"><a href="login.php">Entre / Cadastre-se</a></li>
        </ul>
      </nav>
    </header>

    <div class="login-container">
      <div class="login-fundo">
        <h1><img src="imagens_em_uso/iniciar_sessao.png" alt="Iniciar Sessão" /></h1>

        <form id="form-login">
          <input name="email" id="login-email" class="input-login" type="email" placeholder="E-mail" required />
          <div class="senha-container">
            <input name="senha" id="login-senha" class="input-login" type="password" placeholder="Senha" required />
            <i class="fa-solid fa-eye-slash toggle-password"></i>
          </div>
          <button id="login-entrar" type="submit">Entrar</button>
        </form>

        <div id="mensagem-login" style="margin-top:10px; font-weight:bold;"></div>

        <h3 class="clique-link">
          Esqueceu sua senha? <a href="esqueceu_senha.html">Clique aqui!</a>
        </h3>
        <h3 class="cadastre-se">
          Ainda não tem conta? <a href="cadastro.php">Cadastre-se Já!</a>
        </h3>
        <h3 class="clique-link"><a href="index.html">Página Inicial!</a></h3>
      </div>
    </div>

    <footer class="footer">
      <div class="footer-container">
        <div class="footer-column">
          <h3>Endereço / Contato</h3>
          <ul>
            <li>📍 Rua Quinze de Novembro, 550, Centro</li>
            <li><a href="https://wa.me/SEUNUMERO" target="_blank"><i class="fab fa-whatsapp"></i> (14) 99712-8655</a></li>
            <li>✉️ suporte@planetacelular.com</li>
          </ul>
        </div>
        <div class="footer-column">
          <h3>Links Rápidos</h3>
          <ul>
            <li><a href="index.html">Início</a></li>
            <li><a href="orcamento.html">Orçamento</a></li>
            <li><a href="produtos.html">Produtos</a></li>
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
  // LOGIN VIA AJAX
  const formLogin = document.getElementById("form-login");
  if (formLogin) {
    formLogin.addEventListener("submit", async (e) => {
      e.preventDefault();

      const msg = document.getElementById("mensagem-login");
      msg.innerText = "Verificando...";
      msg.style.color = "#555";

      const formData = new FormData(formLogin);
      try {
        const res = await fetch("verificar_login.php", {
          method: "POST",
          body: formData
        });
        const result = await res.json();

        msg.innerText = result.message;
        msg.style.color = result.success ? "green" : "red";

        if (result.success) {
          setTimeout(() => {
            // Se o PHP enviou "redirect", vai pra essa página, senão vai pro index
            window.location.href = result.redirect || "index.html";
          }, 1500);
        }
      } catch (err) {
        msg.innerText = "Erro de conexão.";
        msg.style.color = "red";
      }
    });
  }
</script>

  </body>
</html>
