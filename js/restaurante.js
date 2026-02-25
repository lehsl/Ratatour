document.addEventListener('DOMContentLoaded', function () {
    
    // Função para sincronizar os checkboxes
    function syncCheckboxes(name, value, isChecked) {
        // Encontra todos os inputs que têm o mesmo NOME (ex: 'bairro[]')
        const allCheckboxes = document.querySelectorAll(`input[name="${name}"]`);
        
        // Faz um loop em todos
        allCheckboxes.forEach(checkbox => {
            // Se o VALOR for o mesmo (ex: 'Boqueirao')
            if (checkbox.value === value) {
                // Força o estado (marcado/desmarcado) a ser o mesmo
                checkbox.checked = isChecked;
            }
        });
    }

    // Adiciona o "escutador" para os filtros de BAIRRO
    const bairroCheckboxes = document.querySelectorAll('input[name="bairro[]"]');
    bairroCheckboxes.forEach(cb => {
        cb.addEventListener('change', function () {
            // Quando um 'bairro[]' mudar, chama a sincronização
            syncCheckboxes('bairro[]', this.value, this.checked);
        });
    });

    // Adiciona o "escutador" para os filtros de COZINHA
    const cozinhaCheckboxes = document.querySelectorAll('input[name="tipo_cozinha[]"]');
    cozinhaCheckboxes.forEach(cb => {
        cb.addEventListener('change', function () {
            // Quando um 'tipo_cozinha[]' mudar, chama a sincronização
            syncCheckboxes('tipo_cozinha[]', this.value, this.checked);
        });
    });
});