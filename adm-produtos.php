<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('conexao.php');
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Gerenciamento de Produtos</title>
<style>
body {
  font-family: Arial, sans-serif;
  background-color: #f8f9fa;
  margin: 0;
  padding: 10px;
  overflow-x: auto; /* permite rolagem horizontal */
  display: flex;
  align-items: flex-start;
  gap: 20px;
}

h2 {
  margin: 0 0 10px 0;
}

/* === Formulário compacto === */
#form-produto {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: nowrap;
  background: #fff;
  padding: 10px;
  border-radius: 8px;
  box-shadow: 0 0 5px rgba(0,0,0,0.1);
  white-space: nowrap;
}

#form-produto label {
  font-weight: 600;
  white-space: nowrap;
}

#form-produto input[type="text"],
#form-produto select {
  padding: 6px 8px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 14px;
  width: 100px; /* era 140px */
}

.botao-upload {
  background-color: #007bff;
  color: white;
  padding: 8px 12px;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 600;
  white-space: nowrap;
}

#nome-arquivo {
  max-width: 90px;
  overflow: hidden;
  text-overflow: ellipsis;
  display: inline-block;
}

button[type="submit"] {
  background-color: #007bff;
  color: white;
  padding: 8px 14px;
  border: none;
  border-radius: 6px;
  font-weight: 600;
  cursor: pointer;
}
button[type="submit"]:hover {
  background-color: #0056b3;
}

/* === Lista de produtos ao lado === */
#lista-produtos-admin {
  display: flex;
  gap: 12px;
  flex-wrap: nowrap;
  overflow-x: auto;
  padding: 10px;
}
#valor-produto {
  width: 80px !important;
}

.card-produto-admin {
  background: #fff;
  border-radius: 8px;
  padding: 10px;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  text-align: center;
  min-width: 180px;
  flex-shrink: 0;
}

.card-produto-admin img {
  width: 100%;
  max-width: 120px;
  border-radius: 6px;
  margin-bottom: 6px;
}

.btn-remover-prod {
  background-color: #dc3545;
  color: white;
  border: none;
  padding: 6px 10px;
  border-radius: 5px;
  cursor: pointer;
}
.btn-remover-prod:hover {
  background-color: #b02a37;
}
</style>
</head>
<body>

<form id="form-produto" enctype="multipart/form-data">
  <label for="nome-produto">Nome:</label>
  <input type="text" name="nome" id="nome-produto" required>

  <label for="imagem-produto" class="botao-upload">Imagem</label>
  <input type="file" name="imagem" id="imagem-produto" accept="image/*" hidden required>
  <span id="nome-arquivo">Nenhuma Imagem</span>

  <label for="valor-produto">Valor:</label>
<input type="text" name="valor" id="valor-produto" placeholder="R$ 0,00" required>


  <label for="status-produto">Status:</label>
  <select name="status" id="status-produto" required>
    <option value="Disponível">Disponível</option>
    <option value="Esgotado">Esgotado</option>
  </select>

  <label for="produto-categoria">Categoria:</label>
  <select name="categoria" id="produto-categoria" required>
    <option value="Novo">Novo</option>
    <option value="Semi-novo">Semi-novo</option>
  </select>

  <button type="submit">Adicionar</button>
</form>

<div id="lista-produtos-admin"></div>

<div id="modal-editar-produto">
                <div>
                  <h3>Editar Produto</h3>
                  <form id="form-editar-produto">
                    <input type="hidden" id="editar-id-produto" name="id">

                    <label>Nome do Produto:</label>
                    <input type="text" id="editar-nome-produto" name="nome" required>

                    <label>Status do Produto:</label>
                    <select id="editar-status-produto" name="status" required>
                      <option value="Disponível">Disponível</option>
                      <option value="Esgotado">Esgotado</option>
                    </select>

                    <label>Categoria do Produto:</label>
                    <select id="editar-categoria-produto" name="categoria" required>
                      <option value="Novo">Novo</option>
                      <option value="Semi-novo">Semi-novo</option>
                    </select>

                    <label>Valor do Produto:</label>
                    <input type="text" id="editar-valor-produto" name="valor" required>

                    <div style="margin-top:10px; display:flex; justify-content:space-between;">
                      <button type="submit">Salvar Produto</button>
                      <button type="button" onclick="fecharModal()" class="cancelar-btn">Cancelar</button>
                    </div>
                  </form>
                </div>
              </div>

<script>
document.getElementById("imagem-produto").addEventListener("change", function() {
  const nomeArquivo = document.getElementById("nome-arquivo");
  nomeArquivo.textContent = this.files.length > 0 ? this.files[0].name.slice(0,12) + "..." : "Sem Imagem";
});

document.addEventListener("DOMContentLoaded", carregarProdutos);

document.getElementById("form-produto").addEventListener("submit", async function(e) {
  e.preventDefault();
  const formData = new FormData(this);

  const response = await fetch("produtos-api.php?action=add", {
    method: "POST",
    body: formData
  });

  const data = await response.json();
  if (data.success) {
    alert("✅ Produto adicionado!");
    this.reset();
    document.getElementById("nome-arquivo").textContent = "Nenhuma Imagem";
    carregarProdutos();
  } else {
    alert("❌ Erro: " + data.message);
  }
});

async function carregarProdutos() {
  const res = await fetch("produtos-lista.php");
  const produtos = await res.json();
  const lista = document.getElementById("lista-produtos-admin");
  lista.innerHTML = "";

  if (produtos.length === 0) {
    lista.innerHTML = "<p style='text-align:center;'>Nenhum produto cadastrado.</p>";
    return;
  }

  produtos.forEach(produto => {
  const card = document.createElement("div");
  card.className = "card-produto-admin";
  card.innerHTML = `
    <p><strong>${produto.nome}</strong></p>
    <img src="../${produto.imagem}" alt="${produto.nome}">
    <p>Status: ${produto.status}</p>
    <p>Categoria: ${produto.categoria}</p>
    <p>Valor: R$ ${produto.valor}</p>
     <button class="btn-editar-prod" onclick="abrirModalEditarProduto(${produto.id}, '${produto.nome}', '${produto.status}', '${produto.categoria}', ${produto.valor})">Editar</button>
    <button onclick="removerProduto(${produto.id})">Remover</button>
  `;
  lista.appendChild(card);
});
}

async function removerProduto(id) {
  if (!confirm("Deseja realmente excluir este produto?")) return;
  const res = await fetch("produtos-api.php?action=delete&id=" + id);
  const data = await res.json();
  if (data.success) {
    alert("🗑️ Produto removido!");
    carregarProdutos();
  } else {
    alert("Erro ao remover produto!");
  }
}
</script>
</body>
</html>
