// /ratatour/js/como-funciona-accordion.js

document.addEventListener('DOMContentLoaded', function() {
    const comoFuncionaPerguntas = document.querySelectorAll('.como-funciona-pergunta');

    comoFuncionaPerguntas.forEach(pergunta => {
        pergunta.addEventListener('click', function() {
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            const targetId = this.getAttribute('aria-controls');
            const resposta = document.getElementById(targetId);

            // Fecha todas as outras respostas abertas
            comoFuncionaPerguntas.forEach(otherPergunta => {
                if (otherPergunta !== this && otherPergunta.getAttribute('aria-expanded') === 'true') {
                    otherPergunta.setAttribute('aria-expanded', 'false');
                    const otherTargetId = otherPergunta.getAttribute('aria-controls');
                    const otherResposta = document.getElementById(otherTargetId);
                    otherResposta.setAttribute('aria-hidden', 'true');
                    // Remove a classe 'expanded'
                    otherResposta.classList.remove('expanded');
                }
            });

            // Alterna a resposta clicada
            if (isExpanded) {
                this.setAttribute('aria-expanded', 'false');
                resposta.setAttribute('aria-hidden', 'true');
                // Remove a classe 'expanded'
                resposta.classList.remove('expanded');
            } else {
                this.setAttribute('aria-expanded', 'true');
                resposta.setAttribute('aria-hidden', 'false');
                // Adiciona a classe 'expanded' para o CSS lidar com a transição
                resposta.classList.add('expanded');
            }
        });
    });
});