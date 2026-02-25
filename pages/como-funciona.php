<?php
// como-funciona.php
session_start();
require_once __DIR__ . '/../db_config.php'; // Ajuste o caminho conforme necessário

$logado = isset($_SESSION['usuario_id']);
$nome_usuario = $logado ? htmlspecialchars($_SESSION['usuario_nome']) : '';

// Lógica de foto de perfil (copiada do header.php para consistência, embora não seja estritamente necessária aqui)
$caminho_foto_padrao = '/ratatour/assets/img/default_profile.svg';
$caminho_foto_perfil_header = $caminho_foto_padrao;

if ($logado) {
    $foto_na_sessao = $_SESSION['usuario_foto'] ?? null;
    if (!empty($foto_na_sessao) && $foto_na_sessao !== 'default_profile.svg' && $foto_na_sessao !== 'default_profile.png') {
        $caminho_foto_perfil_header = '/ratatour/uploads/perfil/' . htmlspecialchars($foto_na_sessao);
    } else {
        try {
            $stmt = $pdo->prepare("SELECT foto_perfil FROM tb_usuario WHERE id = ?");
            $stmt->execute([$_SESSION['usuario_id']]);
            $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
            $foto_no_banco = $user_data['foto_perfil'] ?? null;
            if (!empty($foto_no_banco) && $foto_no_banco !== 'default_profile.svg' && $foto_no_banco !== 'default_profile.png') {
                $caminho_foto_perfil_header = '/ratatour/uploads/perfil/' . htmlspecialchars($foto_no_banco);
                $_SESSION['usuario_foto'] = $foto_no_banco;
            } else {
                $caminho_foto_perfil_header = $caminho_foto_padrao;
                $_SESSION['usuario_foto'] = 'default_profile.svg';
            }
        } catch (PDOException $e) {
            error_log("Erro ao carregar foto de perfil no header para user ID {$_SESSION['usuario_id']}: " . $e->getMessage());
        }
    }
}
// Fim da lógica de foto de perfil

$body_class = $logado ? 'body-logged-in' : 'body-guest';

// Dados estáticos para a seção "Como Funciona"
$como_funciona_items = [
    [
        'titulo' => '1. Encontre Restaurantes Incríveis',
        'descricao' => 'Nosso catálogo completo permite que você explore uma vasta seleção de restaurantes. Use a barra de busca para encontrar estabelecimentos por nome, tipo de cozinha, faixa de preço e muito mais. Cada restaurante possui uma página detalhada com fotos, informações de contato, horários de funcionamento e localização no mapa.'
    ],
    [
        'titulo' => '2. Avalie e Compartilhe Suas Experiências',
        'descricao' => 'Após visitar um restaurante, você pode deixar sua avaliação. Compartilhe sua nota e um comentário sobre o serviço, ambiente e qualidade da comida. Suas avaliações ajudam outros usuários a fazerem escolhas informadas e os restaurantes a melhorarem seus serviços.'
    ],
    [
        'titulo' => '3. Salve Seus Restaurantes Favoritos',
        'descricao' => 'Encontrou um lugar que você amou? Clique no botão "Favoritar" na página do restaurante para adicioná-lo à sua lista de favoritos. Assim, você nunca mais esquecerá aquele lugar especial e poderá revisitá-lo sempre que quiser, ou compartilhá-lo com amigos.'
    ],
    [
        'titulo' => '4. Acesse seu Perfil Personalizado',
        'descricao' => 'No seu perfil, você pode gerenciar suas informações, visualizar todas as suas avaliações feitas e acessar sua lista de restaurantes favoritos. Mantenha seu perfil atualizado para uma experiência ainda mais personalizada.'
    ],
    [
        'titulo' => '5. Conecte-se e Descubra Mais', // <-- CORRIGIDO
        'descricao' => 'Siga nossas redes sociais e o nosso blog para ficar por dentro das últimas novidades, dicas de restaurantes, culinária e eventos especiais. O Ratatour é mais do que um guia, é uma comunidade de amantes da boa comida!'
    ],
];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Como Funciona - Ratatour</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/ratatour/css/main.css">
    <link rel="stylesheet" href="/ratatour/css/pages/como-funciona.css"> 
</head>
<body class="<?php echo $body_class; ?>">

    <?php require_once '../includes/header.php'; ?>

    <main class="container-como-funciona" id="conteudo-principal">
        <h1 class="titulo-principal">Como Funciona o Ratatour?</h1>
        <p class="subtitulo">Descubra como você pode aproveitar ao máximo a sua experiência gastronômica com o Ratatour, encontrando os melhores restaurantes, avaliando suas experiências e salvando seus favoritos.</p>

        <div class="como-funciona-accordion">
            <?php foreach ($como_funciona_items as $index => $item): ?>
                <div class="como-funciona-item">
                    <button class="como-funciona-pergunta" aria-expanded="false" aria-controls="resposta-<?php echo $index; ?>">
                        <?php echo htmlspecialchars($item['titulo']); ?>
                        <i class="bi bi-chevron-down"></i>
                    </button>
                    <div id="resposta-<?php echo $index; ?>" class="como-funciona-resposta" role="region" aria-hidden="true">
                        <p><?php echo nl2br(htmlspecialchars($item['descricao'])); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <?php require_once '../includes/scripts.php'; ?>
    <script src="/ratatour/js/como-funciona-accordion.js"></script>

</body>
</html>