<?php
session_start();
include("conexao.php");
?>
<!DOCTYPE html>
<html lang="pt-br">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Peidos - PLaneta Celular</title>
    <link rel="stylesheet" href="style.css" />

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
    />
    <link
      rel="stylesheet"
      href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"
    />
  </head>
  <body>
    <header>
      <div class="logo-container">
        <a href="index.html">
          <img
            src="imagens_em_uso/planetacelularlogo.png"
            alt="Planeta Celular"
            class="logo"
          />
        </a>
      </div>
      <button class="menu-toggle">
        <span aria-label="Abrir menu">☰</span>
      </button>

      <nav class="nav-menu">
        <ul>
          <li><a href="orcamento.html">Orçamento</a></li>
          <li><a href="produtos.php">Produto</a></li>
          <li><a href="https:\\wa.me\5514996782323" target="_blank">Contato</a></li>
          <li><a href="pedido.php">Status do pedido</a></li>
          <li id="login-item"><a href="login.php">Entre / Cadastre-se</a></li>
        </ul>
      </nav>
    </header>

    <form class="form-pedido">
      <div class="main-pedido">
        <div class="pedido-fundo">
          <div class="pedido-titulo">
            <img src="imagens_em_uso/rastreamento.png" alt="Rastreamento" />
          </div>

          <div class="pedido-info-ordem">
            <label for="pedido-numero">Ordem de Serviço:</label>
            <input
              type="number"
              id="pedido-numero"
              name="pedido-numero"
              placeholder="Insira o Número do Pedido"
              class="sem-setinhas"
              required
            />
            <button type="submit" class="btn-rastrear">Rastrear</button>
          </div>

          <div id="mensagem-pedido" class="mensagem-pedido"></div>

          <div class="pedido-informacoes">
            <div class="pedido-info-item">
              <label for="status-pedido">Status do pedido:</label>
              <span id="status-pedido">Aguardando atualização...</span>
            </div>
            <div class="pedido-info-item">
              <label for="aparelho-reparo">Aparelho em reparo:</label>
              <span id="aparelho-reparo">---</span>
            </div>
            <div class="pedido-info-item">
              <label for="tipo-reparo">Tipo de reparo:</label>
              <span id="tipo-reparo">---</span>
            </div>
            <div class="pedido-info-item">
              <label for="previsao-entrega">Previsão de entrega:</label>
              <span id="previsao-entrega">---</span>
            </div>

            <div class="pedido-info-item">
              <label for="data-recebimento">Status do pagamento:</label>
              <span id="data-recebimento">---</span>
            </div>
            <div class="pedido-info-item">
              <label for="mensagem-adicional">Mensagem adicional:</label>
              <span id="mensagem-adicional">---</span>
            </div>
          </div>
          <button class="botao-menor" onclick="window.location.href='index.html'">Voltar para a Página Inicial</button>
        </div>
      </div>
    </form>

    <main>
      <section id="pedidos" class="secao">
        <div id="lista-pedidos" class="lista-pedidos"></div>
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
            <li><a href="index.html">Início</a></li>
            <li><a href="orcamento.html">Orçamento</a></li>
            <li><a href="produtos.html">Produtos</a></li>
            <li><a href="pedido.html">Status do reparo</a></li>
          </ul>
        </div>
        <div class="footer-column">
          <h3>Redes Sociais</h3>
          <ul>
            <li>
              <a
                href="https://www.facebook.com/profile.php?id=61572742367532"
                target="_blank"
              >
                <i class="fab fa-facebook"></i> Facebook
              </a>
            </li>

            <li>
              <a
                href="https://www.instagram.com/planetacelular14/"
                target="_blank"
              >
                <i class="fab fa-instagram"></i> Instagram
              </a>
            </li>
            <li><a href="#">🐦 Twitter</a></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2025 Planeta Celular. Todos os direitos reservados.</p>
      </div>
    </footer>
    <script src="script.js"></script>
  </body>
</html>
