document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Encontra o botão de favoritar
    const btnFavoritar = document.getElementById('btn-favoritar');

    // 2. Só executa se o botão existir (se o usuário estiver logado)
    if (btnFavoritar) {
        
        // 3. Adiciona o "escutador" de clique
        btnFavoritar.addEventListener('click', function(event) {
            
            // Impede que o botão faça qualquer outra coisa (como enviar um form)
            event.preventDefault(); 
            
            // 4. Pega os dados que estão guardados no próprio botão
            const restauranteId = btnFavoritar.dataset.restauranteId;
            let currentAction = btnFavoritar.dataset.action;
            const iconeSpan = document.getElementById('icone-favorito');

            // 5. ATUALIZAÇÃO OTIMISTA (Muda o ícone ANTES de falar com o servidor)
            // Isso faz o site parecer instantâneo
            if (currentAction === 'adicionar') {
                // Muda o visual para "Salvo!"
                iconeSpan.innerHTML = '<i class="bi bi-heart-fill"></i> Salvo!';
                btnFavoritar.classList.add('favoritado');
                // Atualiza a próxima ação para 'remover'
                btnFavoritar.dataset.action = 'remover';
            } else {
                // Muda o visual para "Favoritar"
                iconeSpan.innerHTML = '<i class="bi bi-heart"></i> Favoritar';
                btnFavoritar.classList.remove('favoritado');
                // Atualiza a próxima ação para 'adicionar'
                btnFavoritar.dataset.action = 'adicionar';
            }

            // 6. PREPARA E ENVIA O AJAX (Fetch)
            const formData = new URLSearchParams();
            formData.append('restaurante_id', restauranteId);
            formData.append('action', currentAction);
            formData.append('ajax', '1'); // Avisa o PHP que é um AJAX

            fetch('scripts/processa_favorito.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'sucesso') {
                    // Deu tudo certo, o servidor salvou.
                    // Não precisamos fazer nada, o visual já foi atualizado.
                    console.log('Favorito atualizado com sucesso!');
                } else {
                    // Se o servidor der erro, desfazemos a mudança visual
                    console.error('Erro ao salvar favorito:', data.message);
                    // (Aqui você poderia reverter o ícone, mas por ora vamos só logar o erro)
                }
            })
            .catch(error => {
                console.error('Erro de rede ao favoritar:', error);
                // (Aqui também reverteríamos o ícone)
            });
        });
    }
});
