document.addEventListener("DOMContentLoaded", () => {
  const container = document.getElementById("lista-produtos");
  const produtos = JSON.parse(localStorage.getItem("produtos")) || [];

  if (produtos.length === 0) {
    container.innerHTML =
      '<p style="text-align:center;">Nenhum produto disponível no momento.</p>';
    return;
  }

  produtos.forEach((produto) => {
    const cartao = document.createElement("div");
    cartao.classList.add("cartao");

    const content = document.createElement("div");
    content.classList.add("content");

    const label = document.createElement("div");
    label.classList.add("label");
    label.textContent = produto.categoria?.trim() || "Novo";

    if (produto.status.toLowerCase() === "novo") {
      label.classList.add("novo");
    } else if (produto.status.toLowerCase() === "semi-novo") {
      label.classList.add("semi-novo");
    }

    const imagem = document.createElement("img");
    imagem.src = produto.imagem;
    imagem.alt = produto.nome;

    const nome = document.createElement("h3");
    nome.textContent = produto.nome;

    const status = document.createElement("h5");
status.textContent = produto.status || "Disponível";

if (status.textContent.toLowerCase() === "esgotado") {
  status.classList.add("status-esgotado");
} else {
  status.classList.add("status-disponivel");
}

    const botao = document.createElement("a");
    botao.href = "#";
    botao.classList.add("button");
    botao.textContent = "Tenho Interesse";

    content.appendChild(label);
    content.appendChild(imagem);
    content.appendChild(nome);
    content.appendChild(status);
    content.appendChild(botao);
    cartao.appendChild(content);
    container.appendChild(cartao);
  });
});
