
document.querySelectorAll('.toggle-password').forEach(icon => {
  icon.addEventListener('click', () => {
    const input = icon.previousElementSibling;
    if (!input) return;
    if (input.type === 'password') {
      input.type = 'text';
      icon.classList.replace('fa-eye-slash', 'fa-eye');
    } else {
      input.type = 'password';
      icon.classList.replace('fa-eye', 'fa-eye-slash');
    }
  });
});

const togglePasswordCadastro = document.getElementById("toggle-password-cadastro");
const passwordInputCadastro = document.getElementById("cadastro-senha");

if (togglePasswordCadastro && passwordInputCadastro) {
  togglePasswordCadastro.addEventListener("click", function () {
    const isPassword = passwordInputCadastro.type === "password";
    passwordInputCadastro.type = isPassword ? "text" : "password";
    togglePasswordCadastro.classList.toggle("fa-eye");
    togglePasswordCadastro.classList.toggle("fa-eye-slash");
  });
}

const form = document.getElementById("form-orcamento");
const checkbox = document.getElementById("termos-checkbox");
const botaoEnviar = document.getElementById("btn-e-orcamento");

if (form && checkbox && botaoEnviar) {
  checkbox.addEventListener("change", function () {
    botaoEnviar.disabled = !checkbox.checked;
  });

  form.addEventListener("submit", function (event) {
    if (!checkbox.checked) {
      event.preventDefault();
      alert("Você precisa aceitar os termos e condições antes de enviar o orçamento.");
    }
  });
}

setTimeout(() => {
  const imagePlaceholder = document.querySelector(".image-placeholder");
  const skeletonTexts = document.querySelectorAll(".skeleton-text");
  const skeletonButton = document.querySelector(".skeleton-button");
  if (imagePlaceholder) imagePlaceholder.classList.add("hidden");
  skeletonTexts.forEach((el) => el.classList.add("hidden"));
  if (skeletonButton) skeletonButton.classList.add("hidden");
  const content = document.querySelector(".content");
  if (content) content.style.display = "block";
}, 3000);


const navMenu = document.querySelector(".nav-menu ul");

if (navMenu) {
  // Verifica com PHP se há sessão ativa
  fetch("verificar_sessao.php")
    .then(res => res.json())
    .then(usuario => {
      // ❌ Se não existir sessão -> mostra apenas "Entre / Cadastre-se"
      if (!usuario || !usuario.email) {
        const loginItem = document.getElementById("login-item");
        if (loginItem) loginItem.style.display = "block";
        return;
      }

      // ✅ Se existir usuário logado:
      const loginItem = document.getElementById("login-item");
      if (loginItem) loginItem.style.display = "none";

      // Se for admin, adiciona link do painel
      if (usuario.isAdmin) {
        const painelItem = document.createElement("li");
        painelItem.innerHTML = '<a href="administrador.html">Painel de Controle</a>';
        navMenu.appendChild(painelItem);
      }

      // Cria o menu do usuário
      const itemUsuario = document.createElement("li");
      itemUsuario.classList.add("menu-usuario");
      itemUsuario.innerHTML = `
        <div class="dropdown-usuario">
          <i class="fa-solid fa-user" id="icone-usuario" style="cursor: pointer;"></i>
          <ul class="dropdown-menu" id="menu-usuario">
            <li><a href="minhaconta.php">Minha conta</a></li>
            <li><a href="logout.php" id="sair-conta">Sair</a></li>
          </ul>
        </div>
      `;
      navMenu.appendChild(itemUsuario);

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
}



function abrirModal() {
  document.getElementById("modal-termos").style.display = "block";
}

function fecharModal() {
  document.getElementById("modal-termos").style.display = "none";
}

window.onclick = function (event) {
  const modal = document.getElementById("modal-termos");
  if (event.target === modal) {
    modal.style.display = "none";
  }
};

const formCadastro = document.getElementById("form-cadastro");
if (formCadastro) {
  formCadastro.addEventListener("submit", async (e) => {
    e.preventDefault();

    const formData = new FormData(formCadastro);
    const msg = document.getElementById("mensagem-cadastro");

    msg.innerText = "Enviando...";
    msg.style.color = "#555";

    try {
      const response = await fetch("salvar_cadastro.php", {
        method: "POST",
        body: formData,
      });

      const result = await response.json();

      msg.innerText = result.message;
      msg.style.color = result.success ? "green" : "red";

      if (result.success) {
        formCadastro.reset();
        setTimeout(() => {
          window.location.href = "login.php";
        }, 2000);
      }
    } catch (err) {
      msg.innerText = "Erro de conexão. Tente novamente.";
      msg.style.color = "red";
    }
  });
}
