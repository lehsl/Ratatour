<?php
session_start();
require_once '../db_config.php'; // Inclua seu arquivo de configuração do banco se precisar, embora para FAQ estática não seja essencial.

// Dados estáticos de FAQ. Você pode pegar isso de um banco de dados se quiser.
$faqs = [
    [
        'pergunta' => 'O que é o Ratatour?',
        'resposta' => 'O Ratatour é uma plataforma que te ajuda a descobrir os melhores restaurantes e estabelecimentos gastronômicos em Praia Grande, com base nas suas preferências e avaliações de outros usuários.'
    ],
    [
        'pergunta' => 'Como posso encontrar restaurantes?',
        'resposta' => 'Você pode usar a barra de pesquisa na página inicial para buscar por tipo de cozinha, bairro ou nome do restaurante. Além disso, pode explorar as categorias ou usar nossa "Rota Gastronômica" personalizada no seu perfil.'
    ],
    [
        'pergunta' => 'Preciso estar logado para ver os restaurantes?',
        'resposta' => 'Não! Você pode navegar e ver os restaurantes sem estar logado. No entanto, para deixar avaliações, salvar favoritos ou usar a Rota Gastronômica, você precisará criar uma conta e fazer login.'
    ],
    [
        'pergunta' => 'Como faço para avaliar um restaurante?',
        'resposta' => 'Após fazer login, vá até a página de detalhes do restaurante desejado. Na seção de avaliações, você encontrará um formulário para dar uma nota e escrever um comentário.'
    ],
    [
        'pergunta' => 'Posso editar ou excluir minhas avaliações?',
        'resposta' => 'Sim! Se você for o autor de uma avaliação, verá um botão "Excluir" ao lado dela na página de detalhes do restaurante. Atualmente, a edição direta não está disponível, mas você pode excluir e postar uma nova.'
    ],
    [
        'pergunta' => 'O que são as "Minhas Preferências" no perfil?',
        'resposta' => 'As preferências permitem que você diga ao Ratatour quais tipos de cozinha ou experiências gastronômicas você mais gosta. Usamos essas informações para personalizar sua "Rota Gastronômica Sugerida" e outras recomendações.'
    ],
    [
        'pergunta' => 'Minhas informações pessoais estão seguras?',
        'resposta' => 'Sim, a segurança dos seus dados é uma prioridade. Utilizamos práticas de segurança padrão da indústria para proteger suas informações. Consulte nossa Política de Privacidade para mais detalhes.'
    ],
    [
        'pergunta' => 'Como posso entrar em contato para suporte?',
        'resposta' => 'Se você tiver alguma dúvida ou precisar de ajuda, entre em contato conosco através do formulário de contato (se tiver um) ou envie um e-mail para suporte@ratatour.com.br.'
    ],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - Perguntas Frequentes - Ratatour</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/pages/faq.css">
</head>
<body>

    <?php require_once '../includes/header.php'; ?>

    <main class="container-faq" id="conteudo-principal">
        <h1 class="titulo-principal">Perguntas Frequentes (FAQ)</h1>
        <p class="subtitulo">Encontre respostas para as dúvidas mais comuns sobre o Ratatour e como usar nossa plataforma.</p>

        <div class="faq-accordion">
            <?php foreach ($faqs as $index => $faq): ?>
                <div class="faq-item">
                    <button class="faq-pergunta" aria-expanded="false" aria-controls="resposta-<?php echo $index; ?>">
                        <?php echo htmlspecialchars($faq['pergunta']); ?>
                        <i class="bi bi-chevron-down"></i>
                    </button>
                    <div id="resposta-<?php echo $index; ?>" class="faq-resposta" role="region" aria-hidden="true">
                        <p><?php echo nl2br(htmlspecialchars($faq['resposta'])); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <?php require_once '../includes/scripts.php'; ?>
    <script src="../js/faq-accordion.js"></script>
</body>
</html>