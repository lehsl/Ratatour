// Verifica se o elemento do mapa existe na página para evitar erros
const mapaContainer = document.getElementById('mapaDetalhes');

if (mapaContainer) {
    // --- ESTAS COORDENADAS VIRÃO DO SEU PHP NO FUTURO ---
    // Por enquanto, usaremos coordenadas fixas para a Primo's Pizzaria de exemplo.
    const lat = -24.0092; // Latitude da Primo's Pizzaria (exemplo)
    const lng = -46.4010; // Longitude da Primo's Pizzaria (exemplo)
    const nomeRestaurante = "Primo's Pizzaria"; // Nome para o popup

    // 1. Inicializa o mapa
    const map = L.map('mapaDetalhes').setView([lat, lng], 16); // 16 é um bom zoom para um local específico

    // 2. Adiciona a camada de tiles do OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    // 3. Adiciona um marcador na localização do restaurante
    L.marker([lat, lng])
        .addTo(map)
        .bindPopup(`<b>${nomeRestaurante}</b><br>Aqui estamos!`) // Popup com o nome do restaurante
        .openPopup(); // Abre o popup automaticamente ao carregar
}