window.onload = function() {
    // 1. Verificação de Alerta de Login
    if (localStorage.getItem("logado") === "true") {
        alert("Logado com sucesso!");
        localStorage.removeItem("logado"); // Limpa para não repetir

        // Altera o texto do menu para indicar que está logado
        const loginLink = document.querySelector('.user-access span a');
        if(loginLink) loginLink.innerText = "Minha Conta";
    }

    // 2. Lógica da Página de Reservas (Preenchimento automático)
    const urlParams = new URLSearchParams(window.location.search);
    const quartoSelecionado = urlParams.get('quarto');

    if (quartoSelecionado) {
        const resumo = document.getElementById('resumoContainer');
        if (resumo) resumo.style.display = 'block';
        
        const nomeElement = document.getElementById('resumoNome');
        const imgElement = document.getElementById('resumoImg');
        const precoElement = document.getElementById('resumoTotal');

        if (nomeElement) nomeElement.innerText = "Suíte " + quartoSelecionado;
        
        // Exemplo de troca de imagem/preço baseada na escolha
        if(quartoSelecionado === "Brisa do Mar") {
            if (imgElement) imgElement.src = "imagens/image-recife-recife-praia-hotel-19.jpeg";
            if (precoElement) precoElement.innerText = "R$ 500,00"; 
        }
    }

    // 3. Ativação do botão Buscar (Barra amarela)
    const btnSearch = document.querySelector('.btn-search');
    if(btnSearch) {
        btnSearch.addEventListener('click', () => {
            alert("Buscando os melhores quartos para as datas selecionadas...");
        });
    }
};

// --- FUNÇÕES GERAIS ---

function realizarLogin(event) {
    event.preventDefault(); 
    localStorage.setItem("logado", "true");
    window.location.href = "index.html";
}

function selecionarQuarto(nomeQuarto) {
    // Codifica o nome para funcionar na URL (ex: espaços viram %20)
    window.location.href = `reservas.html?quarto=${encodeURIComponent(nomeQuarto)}`;
}

function confirmarReserva() {
    const modalSucesso = document.getElementById('modalSucesso') || document.getElementById('modalConfirmacao');
    if(modalSucesso) {
        modalSucesso.style.display = 'flex';
    } else {
        alert("Reserva Confirmada com Sucesso! Verifique seu e-mail.");
    }
}

function voltarHome() {
    window.location.href = "index.html";
}