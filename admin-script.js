function mostrarAba(abaId) {
  document.querySelectorAll(".aba-conteudo").forEach(sec => {
    sec.style.display = "none";
  });

  const aba = document.getElementById(abaId);
  if (aba) aba.style.display = "block";
}

function mostrarSecao(id) {
  document.querySelectorAll(".secao-admin").forEach(secao => {
      secao.style.display = "none";
  });

  const secaoSelecionada = document.getElementById(id);
  if (secaoSelecionada) {
      secaoSelecionada.style.display = "block";
  }

  // AQUI VEM A LÓGICA DE CADA SEÇÃO
  if (id === "secao-pedidos") {
      carregarClientesDoBanco();
      carregarModelos(); 
    carregarReparos();
      renderizarPedidos();
  }
}

function mostrarAlerta(mensagem, tipo = "sucesso") {
  const alerta = document.getElementById("alerta");
  if (!alerta) return;

  alerta.textContent = mensagem;
  alerta.className = `alerta ${tipo}`;
  alerta.style.display = "block";

  setTimeout(() => {
    alerta.style.display = "none";
  }, 3000);
}

function exibirAviso(mensagem, tipo) {
  const aviso = document.getElementById("mensagemAviso");
  if (!aviso) return;

  aviso.textContent = mensagem;
  aviso.className = 'aviso ' + (tipo === 'sucesso' ? 'sucesso' : 'erro');
  aviso.style.display = 'block';

  setTimeout(() => {
    aviso.style.display = 'none';
  }, 3500);
}

function mostrarSubsecaoClientes(subsecao) {
  document.querySelectorAll(".secao-admin").forEach(sec => (sec.style.display = "none"));
  const secaoClientes = document.getElementById("secao-clientes");
  if (secaoClientes) secaoClientes.style.display = "block";

  const cadastro = document.getElementById("subsecao-cadastro");
  const listar = document.getElementById("subsecao-listar");

  if (subsecao === "cadastro") {
    if (cadastro) cadastro.style.display = "block";
    if (listar) listar.style.display = "none";
  } else {
    if (cadastro) cadastro.style.display = "none";
    if (listar) listar.style.display = "block";
  }
}

document.addEventListener("DOMContentLoaded", () => {
  const menuClientesTitulo = document.querySelector(".menu-clientes-titulo");
  const submenuClientes = document.querySelector(".submenu-clientes");

  if (menuClientesTitulo && submenuClientes) {
    menuClientesTitulo.addEventListener("click", () => {
      submenuClientes.classList.toggle("aberto");
    });
  }

  mostrarSecao("secao-inicio");

  if (typeof renderizarProdutos === "function") renderizarProdutos();
  if (typeof carregarClientes === "function") carregarClientes();
  if (typeof renderizarOrcamentos === "function") renderizarOrcamentos();
  if (typeof renderizarPedidos === "function") renderizarPedidos();
});

async function renderizarProdutos() {
  const lista = document.getElementById("lista-produtos-admin");
  if (!lista) return;
  lista.innerHTML = "Carregando...";

  try {
    const req = await fetch("lista-produtos.php", { cache: "no-store" });
    const produtos = await req.json();

    lista.innerHTML = "";

    if (!produtos || produtos.length === 0) {
      lista.innerHTML = "<p style='text-align:center;'>Nenhum produto cadastrado.</p>";
      return;
    }

    produtos.forEach(produto => {
      const card = document.createElement("div");
      card.className = "card-produto-admin";
      card.innerHTML = `
        <img src="./${produto.imagem}" alt="${produto.nome}">
        <h3>${produto.nome}</h3>
        <p>Categoria: ${produto.categoria}</p>
        <p>Status: ${produto.status}</p>
        <p>Valor: R$ ${produto.valor}</p>
        <button class="btn-editar-prod" onclick="abrirModalEditarProduto(${produto.id}, '${produto.nome}', '${produto.status}', '${produto.categoria}', ${produto.valor})">Editar</button>
        <button class="btn-remover-prod" onclick="removerProduto(${produto.id})">Remover</button>
      `;
      lista.appendChild(card);
    });
  } catch (error) {
    if (lista) lista.innerHTML = "<p style='color:red;'>Erro ao carregar produtos.</p>";
    console.error("Erro ao carregar produtos:", error);
  }
}

function salvarProduto(event) {
  if (event) event.preventDefault();

  const form = document.getElementById("form-produto");
  if (!form) return;

  const formData = new FormData();
  formData.append("id", document.getElementById("produto-id")?.value || "");
  formData.append("nome", document.getElementById("nome-produto")?.value || "");
  formData.append("status", document.getElementById("status-produto")?.value || "");
  formData.append("valor", document.getElementById("valor-produto")?.value || "");
  formData.append("categoria", document.getElementById("produto-categoria")?.value || "");
  const fileInput = document.getElementById("imagem-produto");
  if (fileInput && fileInput.files && fileInput.files[0]) formData.append("imagem", fileInput.files[0]);

  fetch("salvar-produto.php", {
    method: "POST",
    body: formData
  }).then(async res => {
    await renderizarProdutos();
    fecharModal();
    form.reset();
  }).catch(error => {
    console.error("Erro ao salvar produto:", error);
  });
}

function editarProduto(id, nome, status, categoria, valor) {
  if (!document.getElementById("produto-id")) return;
  document.getElementById("produto-id").value = id;
  document.getElementById("nome-produto").value = nome;
  document.getElementById("status-produto").value = status;
  document.getElementById("valor-produto").value = valor;
  document.getElementById("produto-categoria").value = categoria;

  const modal = document.getElementById("modal-editar-produto");
  if (modal) modal.style.display = "flex";
  window.scrollTo(0,0);
}

function removerProduto(id) {
  const formData = new FormData();
  formData.append("id", id);

  fetch("remover-produto.php", {
    method: "POST",
    body: formData
  }).then(() => renderizarProdutos())
    .catch(err => console.error("Erro remover produto:", err));
}

function abrirModalEditarProduto(id, nome, status, categoria, valor) {
  document.getElementById("editar-id-produto").value = id;
  document.getElementById("editar-nome-produto").value = nome;
  document.getElementById("editar-status-produto").value = status;
  document.getElementById("editar-categoria-produto").value = categoria;
  document.getElementById("editar-valor-produto").value = valor;

  const modal = document.getElementById("modal-editar-produto");
  if (modal) modal.style.display = "flex";
}

function fecharModal() {
  const modal = document.getElementById("modal-editar-produto");
  if (modal) modal.style.display = "none";
}

if (document.getElementById("form-cliente")) {
  document.getElementById("form-cliente").addEventListener("submit", async (e) => {
    e.preventDefault();

    const dados = {
      nome: document.getElementById("cliente-nome").value,
      email: document.getElementById("cliente-email").value,
      telefone: document.getElementById("cliente-telefone").value,
      senha: document.getElementById("cliente-senha").value,
      data_nascimento: document.getElementById("cliente-nascimento").value
    };

    try {
      const resp = await fetch("salvar_cliente.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(dados)
      });
      const result = await resp.json();
      alert(result.message);
      if (result.success) {
        document.getElementById("form-cliente").reset();
        carregarClientes();
      }
    } catch (err) {
      console.error(err);
      alert("Erro ao conectar com o servidor.");
    }
  });
}

async function carregarClientes() {
  const resp = await fetch("listar_clientes.php", { cache: "no-store" });
  const clientes = await resp.json();

  const lista = document.getElementById("lista-clientes");
  if (!lista) return;
  lista.innerHTML = "";

  clientes.forEach((c) => {
    const tr = document.createElement("tr");
    tr.innerHTML = `
      <td>${c.id}</td>
      <td>${c.nome}</td>
      <td>${c.email}</td>
      <td>${c.telefone}</td>
      <td>${c.data_nascimento}</td>
      <td>
        <button class="btn-editar" onclick="editarCliente(${c.id}, '${c.nome}', '${c.email}', '${c.telefone}', '${c.data_nascimento}')"> Editar</button>
        <button class="btn-remover" onclick="excluirCliente(${c.id})">Remover</button>
      </td>
    `;
    lista.appendChild(tr);
  });
}

function editarCliente(id, nome, email, telefone, data) {
  abrirModalEditar(id, nome, email, telefone, data);
}

function excluirCliente(id) {
  if (!confirm("Deseja realmente excluir este cliente?")) return;
  fetch("excluir_cliente.php", {
    method: "POST",
    body: new URLSearchParams({ id })
  }).then(() => carregarClientes());
}

const modalCliente = document.getElementById("modal-editar-cliente");
if (modalCliente) {
  const spanCloseCliente = modalCliente.querySelector(".close");
  const formEditarCliente = document.getElementById("form-editar-cliente");

  if (spanCloseCliente) spanCloseCliente.onclick = () => modalCliente.style.display = "none";
  window.onclick = (event) => { if (event.target == modalCliente) modalCliente.style.display = "none"; }

  if (formEditarCliente) {
    formEditarCliente.onsubmit = async function(e) {
      e.preventDefault();
      const id = document.getElementById("editar-id").value;
      const nome = document.getElementById("editar-nome").value;
      const email = document.getElementById("editar-email").value;
      const telefone = document.getElementById("editar-telefone").value;
      const data = document.getElementById("editar-data").value;

      try {
        const resp = await fetch("editar_cliente.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ id, nome, email, telefone, data })
        });

        const result = await resp.json();

        if (result.success) {
          alert("Cliente atualizado com sucesso!");
          modalCliente.style.display = "none";
          carregarClientes();
        } else {
          alert("Erro ao atualizar cliente: " + result.error);
        }

      } catch (err) {
        console.error(err);
        alert("Erro ao conectar com o servidor.");
      }
    };
  }
}

const formEditarProduto = document.getElementById("form-editar-produto");
if (formEditarProduto) {
  formEditarProduto.addEventListener("submit", async function (e) {
    e.preventDefault();

    const formData = new FormData();
    formData.append("id", document.getElementById("editar-id-produto").value);
    formData.append("nome", document.getElementById("editar-nome-produto").value);
    formData.append("status", document.getElementById("editar-status-produto").value);
    formData.append("categoria", document.getElementById("editar-categoria-produto").value);
    formData.append("valor", document.getElementById("editar-valor-produto").value);
    formData.append("acao", "editar");

    const imagem = document.getElementById("editar-imagem-produto")?.files[0];
    if (imagem) formData.append("imagem", imagem);

    try {
      const resp = await fetch("salvar-produto.php", {
        method: "POST",
        body: formData
      });

      const result = await resp.json();

      if (result.success) {
        alert("Produto atualizado com sucesso!");
        fecharModal();
        renderizarProdutos();
      } else {
        alert("Erro ao atualizar produto: " + result.message);
      }
    } catch (err) {
      console.error(err);
      alert("Erro ao conectar com o servidor.");
    }
  });
}

async function renderizarOrcamentos() {
  const tbody = document.getElementById("orcamento-body");
  if (!tbody) return;

  fetch("buscar_orcamentos.php", { cache: "no-store" })
    .then(res => res.json())
    .then(orcamentos => {
      tbody.innerHTML = "";

      if (!orcamentos || orcamentos.length === 0) {
        tbody.innerHTML = "<tr><td colspan='8' style='text-align:center;'>Nenhum orçamento cadastrado.</td></tr>";
        return;
      }

      orcamentos.forEach((orc) => {
        const tr = document.createElement("tr");
        tr.innerHTML = `
          <td>${orc.id}</td>
          <td>${orc.modelo || "—"}</td>
          <td>${orc.defeito || "—"}</td>
          <td>${orc.telefone || "—"}</td>
          <td>${orc.endereco || "—"}</td>
          <td>${orc.valor ? "R$ " + orc.valor : "—"}</td>
          <td>${orc.data || "—"}</td>
          <td>
            <button onclick="aceitarOrcamento(${orc.id})">Aceitar</button>
            <button onclick="excluirOrcamento(${orc.id})">Excluir</button>
          </td>
        `;
        tbody.appendChild(tr);
      });
    });
}

function aceitarOrcamento(id) {
  if (!confirm("Confirmar aprovação e gerar pedido?")) return;

  fetch("aceitar_orcamento.php", {
    method: "POST",
    body: new URLSearchParams({ id })
  }).then(() => {
    alert("✅ Pedido criado com sucesso!");
    renderizarOrcamentos();
  });
}

function excluirOrcamento(id) {
  if (!confirm("Deseja excluir este orçamento?")) return;

  fetch("excluir_orcamento.php", {
    method: "POST",
    body: new URLSearchParams({ id })
  }).then(() => renderizarOrcamentos());
}

window.isEditingPedido = false;

async function renderizarPedidos() {

  if (window.isEditingPedido) {
    console.log("Ignorando renderizarPedidos() porque está editando.");
    return;
  }

  const lista = document.getElementById("lista-pedidos");
  if (!lista) return;
  lista.innerHTML = "<p>Carregando pedidos...</p>";

  try {
    const resposta = await fetch("pedidos_listar.php", { cache: "no-store" });
    const pedidos = await resposta.json();

    lista.innerHTML = "";

    if (!pedidos || pedidos.length === 0) {
        lista.innerHTML = "<p>Nenhum pedido encontrado.</p>";
        return;
    }

    pedidos.forEach(p => {
        const card = document.createElement("div");
        card.className = "card-pedido";
        card.setAttribute("data-numero", p.id);

        card.innerHTML = `
            <h3>Pedido #${p.id}</h3>

            <p><strong>Cliente:</strong> ${p.nome_cliente ?? "Desconhecido"}</p>
            <p><strong>Modelo:</strong> ${p.nome_modelo}</p>
            <p><strong>Reparo:</strong> ${p.nome_defeito}</p>
            <p><strong>Telefone:</strong> ${p.telefone}</p>
            <p><strong>Endereço:</strong> ${p.endereco}</p>
            <p><strong>Status:</strong> ${p.status}</p>
            <p><strong>Previsão:</strong> ${p.previsao_entrega}</p>
            <p><strong>Mensagem:</strong> ${p.mensagem}</p>
            <p><strong>Código do Pedido:</strong> ${p.codigo_pedido}</p>
        `;

        lista.appendChild(card);
    });
  } catch (err) {
    console.error("Erro ao listar pedidos:", err);
    if (lista) lista.innerHTML = "<p style='color:red;'>Erro ao carregar pedidos.</p>";
  }
}

async function carregarClientesDoBanco() {
  const select = document.getElementById("cliente-pedido");
  select.innerHTML = "<option value=''>Carregando...</option>";

  try {
      const response = await fetch("clientes_listar.php");
      const clientes = await response.json();

      select.innerHTML = "<option value=''>Selecione um cliente</option>";

      clientes.forEach(cliente => {
          const opt = document.createElement("option");
          opt.value = cliente.id;
          opt.textContent = cliente.nome;
          select.appendChild(opt);
      });

  } catch (error) {
      select.innerHTML = "<option value=''>Erro ao carregar</option>";
  }
}

async function editarPedidoPorNumero() {
  const codigo = document.getElementById("numero-excluir").value.trim();

  if (!codigo) {
      alert("Digite o código do pedido!");
      return;
  }

  const resp = await fetch("pedidos_listar.php");
  const pedidos = await resp.json();

  // Agora busca pelo código REAL
  const pedido = pedidos.find(p => p.codigo_pedido == codigo);

  if (!pedido) {
      alert("Pedido não encontrado!");
      return;
  }

  abrirModal({
      id: pedido.id,
      nome_cliente: pedido.nome_cliente,
      nome_modelo: pedido.nome_modelo,
      nome_defeito: pedido.nome_defeito, // <- nome correto
      telefone: pedido.telefone,
      endereco: pedido.endereco,
      status: pedido.status,
      previsao_entrega: pedido.previsao_entrega,
      mensagem: pedido.mensagem
  });
}



function abrirModal(pedido) {
  document.getElementById("modal-editar-pedido").style.display = "flex";;

  document.getElementById("edit-id").value = pedido.id;
  document.getElementById("edit-cliente").value = pedido.nome_cliente;
  document.getElementById("edit-modelo").value = pedido.nome_modelo;
  document.getElementById("edit-reparo").value = pedido.nome_defeito; // corrigido

  document.getElementById("edit-telefone").value = pedido.telefone ?? "";
  document.getElementById("edit-endereco").value = pedido.endereco ?? "";

  document.getElementById("edit-status").value = pedido.status;
  document.getElementById("edit-previsao").value = pedido.previsao_entrega;
  document.getElementById("edit-mensagem").value = pedido.mensagem;
}


async function salvarEdicao() {
  const formData = new FormData();

  formData.append("id", document.getElementById("edit-id").value);
  formData.append("status", document.getElementById("edit-status").value);
  formData.append("previsao_entrega", document.getElementById("edit-previsao").value);
  formData.append("mensagem", document.getElementById("edit-mensagem").value);

  // NOVOS CAMPOS
  formData.append("telefone", document.getElementById("edit-telefone").value);
  formData.append("endereco", document.getElementById("edit-endereco").value);

  try {
    const response = await fetch("pedidos_editar.php", {
      method: "POST",
      body: formData
    });

    const res = await response.json();

    if (res.success) {
      alert("Pedido atualizado com sucesso!");
      fecharModalPedido(); // ✅ Corrigido: chama a função correta
      renderizarPedidos();
    } else {
      alert("Erro ao salvar: " + (res.message || "Erro desconhecido"));
    }

  } catch (erro) {
    console.error("Erro na atualização:", erro);
    alert("Erro inesperado ao atualizar o pedido.");
  }
}

async function editarPedidoPorCodigo() {
  const codigo = document.getElementById("codigo-pedido-busca").value.trim();

  if (!codigo) {
      alert("Digite o código do pedido!");
      return;
  }

  const resp = await fetch("pedidos_buscar.php?codigo=" + codigo);
  const pedido = await resp.json();

  if (!pedido) {
      alert("Pedido não encontrado!");
      return;
  }

  // Abre o modal preenchendo tudo
  abrirModal(pedido);
}

function fecharModalPedido() {
  const modal = document.getElementById("modal-editar-pedido");
  if (modal) modal.style.display = "none";
}

async function adicionarPedido(e) {
  e.preventDefault();

  const dados = {
    cliente_id: document.getElementById("cliente-pedido").value,
    modelo_id: document.getElementById("modelo-pedido").value,
    reparo_id: document.getElementById("reparo-pedido").value,
    endereco: document.getElementById("endereco-pedido").value,
    telefone: document.getElementById("telefone-pedido").value,
    status: document.getElementById("status-pedido-form").value,
previsao: document.getElementById("previsao-entrega-form").value,

    valor: document.getElementById("valor-pedido").value,
    mensagem: document.getElementById("status-pedido-pedidos").value
  };

  console.log("-> Dados que vou enviar:", dados);

  try {
    const response = await fetch("salvar_pedido.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(dados)
    });

    // mostra status HTTP
    console.log("-> response.ok:", response.ok, "status:", response.status);

    // pega texto bruto da resposta (útil pra ver warnings/HTML)
    const text = await response.text();
    console.log("-> resposta bruta do servidor:", text);

    // tenta parsear JSON apenas se começar com { ou [
    const trimmed = text.trim();
    if (trimmed.startsWith("{") || trimmed.startsWith("[")) {
      try {
        const json = JSON.parse(trimmed);
        console.log("-> resposta JSON:", json);

        if (json.success) {
          alert("Pedido salvo com sucesso!");
          document.getElementById("form-pedido").reset();
        } else {
          alert("Erro do servidor: " + (json.message || json.erro_sql || JSON.stringify(json)));
        }
        renderizarPedidos();
      } catch (je) {
        console.error("Falha ao parsear JSON:", je);
        alert("Resposta do servidor não pôde ser parseada como JSON. Veja console.");
      }
    } else {
      // não é JSON — mostra ao usuário e no console
      console.error("Resposta não é JSON (HTML/erro):", trimmed);
      alert("Servidor retornou erro ou HTML. Veja console para a resposta completa.");
    }

  } catch (err) {
    console.error("Erro na requisição (fetch):", err);
    alert("Erro na requisição. Veja console para detalhes.");
  }
}





async function carregarModelos() {
  const select = document.getElementById("modelo-pedido");
  select.innerHTML = "<option>Carregando...</option>";

  try {
      const r = await fetch("modelos_listar.php");
      const lista = await r.json();

      console.log("Modelos carregados:", lista); // DEBUG

      select.innerHTML = "<option value=''>Selecione</option>";

      lista.forEach(m => {
          const opt = document.createElement("option");
          opt.value = m.id;
          opt.textContent = m.nome;
          select.appendChild(opt);
      });

  } catch (e) {
      console.error("Erro ao carregar modelos:", e);
      select.innerHTML = "<option>Erro ao carregar</option>";
  }
}


async function carregarReparos() {
  const select = document.getElementById("reparo-pedido");
  select.innerHTML = "<option>Carregando...</option>";

  try {
      const r = await fetch("reparos_listar.php");
      const lista = await r.json();

      console.log("Reparos carregados:", lista); // DEBUG

      select.innerHTML = "<option value=''>Selecione</option>";

      lista.forEach(rp => {
          const opt = document.createElement("option");
          opt.value = rp.id;
          opt.textContent = rp.nome;
          select.appendChild(opt);
      });

  } catch (e) {
      console.error("Erro:", e);
      select.innerHTML = "<option>Erro ao carregar</option>";
  }
}

async function excluirPedido() {
  const codigo = document.getElementById("numero-excluir").value.trim();

  if (!codigo) {
      alert("Digite o código do pedido!");
      return;
  }

  if (!confirm("Tem certeza que deseja excluir o pedido?")) {
      return;
  }

  try {
      const resp = await fetch("pedidos_excluir.php", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: "codigo=" + encodeURIComponent(codigo)
      });

      const result = await resp.json();

      if (result.success) {
          alert("Pedido excluído com sucesso!");
          document.getElementById("numero-excluir").value = "";
          renderizarPedidos();   // <- atualiza a lista
      } else {
          alert("Erro ao excluir: " + result.message);
      }
      renderizarPedidos();
  } catch (err) {
      console.error(err);
      alert("Erro ao conectar ao servidor.");
  }
}