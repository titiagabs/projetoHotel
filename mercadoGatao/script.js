/*index*/
// Dados simulados
const produtosMaisVendidos = [
    { nome: "Pão Francês", preco: "0.80", img: "https://via.placeholder.com/150" },
    { nome: "Brigadeiro", preco: "1.20", img: "https://via.placeholder.com/150" },
    { nome: "Frango Assado", preco: "45.00", img: "https://via.placeholder.com/150" },
    { nome: "Leite Elegê", preco: "6.90", img: "https://via.placeholder.com/150" }
];

const produtosOfertas = [
    { nome: "Mortadela", preco: "32.90", img: "https://via.placeholder.com/150" },
    { nome: "Pão de Milho", preco: "1.20", img: "https://via.placeholder.com/150" },
    { nome: "Leite Italac", preco: "6.00", img: "https://via.placeholder.com/150" },
    { nome: "Fanta Laranja", preco: "6.90", img: "https://via.placeholder.com/150" }
];

// Função para renderizar cards
function carregarProdutos(lista, containerId) {
    const container = document.getElementById(containerId);
    lista.forEach(prod => {
        container.innerHTML += `
            <div class="card">
                <img src="${prod.img}" alt="${prod.nome}">
                <h4>${prod.nome}</h4>
                <span class="price">R$ ${prod.preco}</span>
                <button class="add-btn" onclick="addCarrinho()">+ Adicionar</button>
            </div>
        `;
    });
}

let contador = 0;
function addCarrinho() {
    contador++;
    document.getElementById('cartCount').innerText = contador;
}

// Iniciar
window.onload = () => {
    carregarProdutos(produtosMaisVendidos, 'maisVendidos');
    carregarProdutos(produtosOfertas, 'ofertas');
};
/*fim index*/