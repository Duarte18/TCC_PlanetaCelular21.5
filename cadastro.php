<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cadastro — Planeta Celular</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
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
        <li id="login-item"><a href="login.html">Entre / Cadastre-se</a></li>
      </ul>
    </nav>
  </header>

  <div class="cadastro-container">
    <div class="cadastro-fundo">
      <h1><img src="imagens_em_uso/cadastre_se.png" alt="Cadastre-se" /></h1>

              <form id="form-cadastro">
          <input name="nome" class="input-login" type="text" placeholder="Nome Completo" required>
          <input name="nascimento" class="input-login" type="date" required>
          <input name="telefone" class="input-login" type="tel" placeholder="Telefone" required>
          <input name="email" class="input-login" type="email" placeholder="E-mail" required>

          <div class="senha-container">
            <input name="senha" class="input-login" type="password" placeholder="Senha" required>
            <i class="fa-solid fa-eye-slash toggle-password"></i>
          </div>

          <div class="senha-container">
            <input name="confirmar" class="input-login" type="password" placeholder="Confirmar Senha" required>
            <i class="fa-solid fa-eye-slash toggle-password"></i>
          </div>

          <button id="login-cadastrar" type="submit">Cadastrar</button>
        </form>

        <div id="mensagem-cadastro" style="margin-top:10px; font-weight:bold;"></div>


      <h3 class="clique-link">Já tem uma conta? <a href="login.php">Clique aqui!</a></h3>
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
          <li><a href="pedido.html">Status do reparo</a></li>
        </ul>
      </div>
      <div class="footer-column">
        <h3>Redes Sociais</h3>
        <ul>
          <li><a href="https://www.facebook.com/" target="_blank"><i class="fab fa-facebook"></i> Facebook</a></li>
          <li><a href="https://www.instagram.com/" target="_blank"><i class="fab fa-instagram"></i> Instagram</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom"><p>&copy; 2025 Planeta Celular. Todos os direitos reservados.</p></div>
  </footer>

  <script src="script.js"></script>
</body>
</html>
