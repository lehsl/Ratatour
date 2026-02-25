

// Seleciona o botão hamburger no HTML
const hamburger = document.querySelector(".hamburger-menu");

// Seleciona a lista de links (o menu) no HTML
const navMenu = document.querySelector(".nav-menu");

// Adiciona um "escutador de eventos" que espera por um clique no botão
hamburger.addEventListener("click", () => {
    // Quando o botão for clicado, ele adiciona ou remove a classe "active" do menu
    navMenu.classList.toggle("active");
});

/* --- ACESSIBILIDADE --- */

// Função para aumentar/diminuir fonte
function mudarTamanhoFonte(acao) {
    const html = document.documentElement;
    // Pega o tamanho atual (se não tiver, assume 16px)
    let atual = parseFloat(window.getComputedStyle(html, null).getPropertyValue('font-size'));
    
    if (acao === 'aumentar' && atual < 24) {
        html.style.fontSize = (atual + 2) + 'px';
    } else if (acao === 'diminuir' && atual > 12) {
        html.style.fontSize = (atual - 2) + 'px';
    }
}

// Função Alto Contraste
function alternarAltoContraste() {
    document.body.classList.toggle('high-contrast');
}