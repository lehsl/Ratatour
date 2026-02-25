<?php
// ORDEM CORRETA - PASSO 1: Inicia a sessão.
session_start();

// ORDEM CORRETA - PASSO 2: Inclui a conexão com o banco.
require_once '../db_config.php';

// ORDEM CORRETA - PASSO 3: Pega os dados essenciais da URL e inicializa variáveis.
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$mensagem_avaliacao = '';
$usuario_ja_avaliou = false;

if ($id <= 0) {
    die("Restaurante não encontrado.");
}

// ORDEM CORRETA - PASSO 4: Verifica se o usuário já avaliou.
if (isset($_SESSION['usuario_id'])) {
    $sql_check = "SELECT id FROM tb_avaliacoes WHERE usuario_id = ? AND restaurante_id = ?";
    $stmt_check = $pdo->prepare($sql_check);
    $stmt_check->execute([$_SESSION['usuario_id'], $id]);
    if ($stmt_check->fetch()) {
        $usuario_ja_avaliou = true;
    }
}

// ORDEM CORRETA - PASSO 5: Processa um NOVO formulário
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nova_avaliacao'])) {
    if (!isset($_SESSION['usuario_id'])) {
        header("Location: login.php?erro=login_necessario");
        exit();
    }
    if (!$usuario_ja_avaliou) {
        $usuario_id = $_SESSION['usuario_id'];
        $restaurante_id = $_POST['restaurante_id'];
        $nota = $_POST['nota'];
        $comentario = trim($_POST['comentario']);

        if ($nota >= 1 && $nota <= 5 && !empty($comentario)) {
            $sql_insert = "INSERT INTO tb_avaliacoes (restaurante_id, usuario_id, nota, comentario) VALUES (?, ?, ?, ?)";
            $stmt_insert = $pdo->prepare($sql_insert);
            try {
                $stmt_insert->execute([$restaurante_id, $usuario_id, $nota, $comentario]);
                header("Location: detalhes-restaurante.php?id=" . $id . "&status=sucesso_avaliacao");
                exit();
            } catch (PDOException $e) {
                $mensagem_avaliacao = '<div class="alert alert-danger">Erro ao enviar avaliação.</div>';
            }
        } else {
            $mensagem_avaliacao = '<div class="alert alert-danger">Por favor, preencha uma nota e um comentário válidos.</div>';
        }
    }
}

// ORDEM CORRETA - PASSO 6: Verifica status
if (isset($_GET['status']) && $_GET['status'] == 'sucesso_avaliacao') {
    $mensagem_avaliacao = '<div class="alert alert-success">Avaliação enviada com sucesso!</div>';
}

// ORDEM CORRETA - PASSO 7: Busca dados para EXIBIR
$sql_restaurante = "SELECT * FROM tb_restaurantes WHERE id = ? AND status = 'aprovado'";
$stmt_restaurante = $pdo->prepare($sql_restaurante);
$stmt_restaurante->execute([$id]);
$restaurante = $stmt_restaurante->fetch(PDO::FETCH_ASSOC);
if (!$restaurante) { die("Restaurante não encontrado ou não está disponível."); }

// (Busca de fotos, itens, avaliações, stats)
$sql_fotos = "SELECT nome_arquivo, legenda FROM tb_restaurante_fotos WHERE restaurante_id = ?";
$stmt_fotos = $pdo->prepare($sql_fotos);
$stmt_fotos->execute([$id]);
$fotos_galeria = $stmt_fotos->fetchAll(PDO::FETCH_ASSOC);

$sql_itens = "SELECT nome_item, descricao_item, preco_item, foto_item FROM tb_restaurante_itens WHERE restaurante_id = ? ORDER BY id_item ASC LIMIT 10";
$stmt_itens = $pdo->prepare($sql_itens);
$stmt_itens->execute([$id]);
$itens_destaque = $stmt_itens->fetchAll(PDO::FETCH_ASSOC);

$sql_avaliacoes = "SELECT ava.id, ava.nota, ava.comentario, ava.data_avaliacao, ava.usuario_id, usu.nome AS nome_usuario FROM tb_avaliacoes AS ava JOIN tb_usuario AS usu ON ava.usuario_id = usu.id WHERE ava.restaurante_id = ? ORDER BY ava.data_avaliacao DESC";
$stmt_avaliacoes = $pdo->prepare($sql_avaliacoes);
$stmt_avaliacoes->execute([$id]);
$avaliacoes = $stmt_avaliacoes->fetchAll(PDO::FETCH_ASSOC);

$sql_stats = "SELECT COUNT(id) AS total_avaliacoes, AVG(nota) AS media_notas FROM tb_avaliacoes WHERE restaurante_id = ?";
$stmt_stats = $pdo->prepare($sql_stats);
$stmt_stats->execute([$id]);
$stats = $stmt_stats->fetch(PDO::FETCH_ASSOC);
$total_avaliacoes = $stats['total_avaliacoes'] ?? 0;
// Lógica da Nota Média
$media_notas_num = $stats['media_notas'] ? round($stats['media_notas'], 1) : 0;
$media_notas_texto = $media_notas_num > 0 ? number_format($media_notas_num, 1, ',', '') : "Novo!";

$ja_e_favorito = false;
if (isset($_SESSION['usuario_id'])) {
    $sql_check_fav = "SELECT restaurante_id FROM tb_favoritos WHERE usuario_id = ? AND restaurante_id = ?";
    $stmt_check_fav = $pdo->prepare($sql_check_fav);
    try {
        $stmt_check_fav->execute([$_SESSION['usuario_id'], $id]);
        if ($stmt_check_fav->fetch()) {
            $ja_e_favorito = true;
        }
    } catch (PDOException $e) {
        error_log("Erro ao verificar favorito: " . $e->getMessage());
    }
}

$e_o_dono = false;
if (isset($_SESSION['usuario_id']) && $restaurante['usuario_id'] == $_SESSION['usuario_id']) {
    $e_o_dono = true;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($restaurante['nome']); ?> - Ratatour</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/pages/detalhes.css">
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoXXYow+qfkdE/fdQY6XS/h/wWYdAnFLc0h6jCo=" crossorigin=""/>
</head>
<body>
    
    <?php require_once '../includes/header.php'; ?>

    <main class="container-detalhes-v2">

        <section class="detalhes-header">
            <h1><?php echo htmlspecialchars($restaurante['nome']); ?></h1>
            <div class="header-info-bar">
                <span class="rating-box">
                    <i class="bi bi-star-fill"></i>
                    <strong><?php echo $media_notas_texto; ?></strong>
                    (<?php echo $total_avaliacoes; ?> avaliações)
                </span>
                <span class="info-dot"><i class="bi bi-dot"></i></span>
                <span class="info-item"><i class="bi bi-geo-alt-fill"></i> <?php echo htmlspecialchars($restaurante['bairro']); ?></span>
                <span class="info-dot"><i class="bi bi-dot"></i></span>
                
                <span class="info-item">
                    <i class="bi bi-tag-fill"></i> 
                    <?php 
                        $cozinhas = explode(',', $restaurante['tipo_cozinha']);
                        // Limpa espaços extras e junta com o separador bonito
                        $cozinhas_formatadas = array_map('trim', $cozinhas);
                        echo htmlspecialchars(implode(' • ', $cozinhas_formatadas)); 
                    ?>
                </span>
                
            </div>
        </section>

        <section class="gallery-carousel">
            <div class="carousel-container">
                <div id="restaurantCarousel" class="carousel slide" data-bs-ride="carousel">
                    
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#restaurantCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Foto Principal"></button>
                        <?php foreach ($fotos_galeria as $index => $foto): ?>
                            <button type="button" data-bs-target="#restaurantCarousel" data-bs-slide-to="<?php echo $index + 1; ?>" aria-label="Foto <?php echo $index + 2; ?>"></button>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="../assets/img/<?php echo htmlspecialchars($restaurante['foto_principal']); ?>" class="d-block w-100" alt="Foto principal de <?php echo htmlspecialchars($restaurante['nome']); ?>">
                            <div class="carousel-caption d-none d-md-block">
                                <h5><?php echo htmlspecialchars($restaurante['nome']); ?></h5>
                            </div>
                        </div>
                        <?php foreach ($fotos_galeria as $foto): ?>
                            <div class="carousel-item">
                                <img src="../assets/img/<?php echo htmlspecialchars($foto['nome_arquivo']); ?>" class="d-block w-100" alt="<?php echo htmlspecialchars($foto['legenda']); ?>">
                                <?php if (!empty($foto['legenda'])): ?>
                                    <div class="carousel-caption d-none d-md-block">
                                        <h5><?php echo htmlspecialchars($foto['legenda']); ?></h5>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#restaurantCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#restaurantCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </section>

        <div class="detalhes-layout-grid">
            
            <div class="detalhes-col-main">
                
                <section class="detalhes-section" id="descricao">
                    <h2>Sobre o Local</h2>
                    <p class="descricao"><?php echo nl2br(htmlspecialchars($restaurante['descricao'])); ?></p>
                </section>
                
                <hr class="detalhes-divider">

                <?php if (!empty($itens_destaque)): ?>
                <section class="detalhes-section" id="destaques">
                    <h2>Destaques do Cardápio</h2>
                    <div class="destaques-grid">
                        <?php foreach (array_slice($itens_destaque, 0, 4) as $item): ?>
                        <div class="item-card">
                            <?php 
                            $foto_prato = '../assets/img/placeholder_prato.jpg'; 
                            if (!empty($item['foto_item'])) {
                                $foto_prato = '../assets/img/' . htmlspecialchars($item['foto_item']);
                            }
                            ?>
                            <img src="<?php echo $foto_prato; ?>" alt="<?php echo htmlspecialchars($item['nome_item']); ?>">
                            <h4><?php echo htmlspecialchars($item['nome_item']); ?></h4>
                            <span class="item-preco"><?php echo htmlspecialchars($item['preco_item']); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if (count($itens_destaque) > 4): ?>
                        <button class="btn-ver-todos" data-bs-toggle="modal" data-bs-target="#modalItensDestaque">
                            Ver cardápio completo
                        </button>
                    <?php endif; ?>
                </section>
                <hr class="detalhes-divider">
                <?php endif; ?>

                <section class="detalhes-section" id="localizacao">
                    <h2>Localização</h2>
                    <p class="endereco-texto"><i class="bi bi-pin-map-fill"></i> <?php echo htmlspecialchars($restaurante['endereco']); ?>, <?php echo htmlspecialchars($restaurante['bairro']); ?></p>
                    <div class="mapa-container">
                        <?php
                        $endereco_completo = $restaurante['endereco'] . ', ' . $restaurante['bairro'] . ', Praia Grande, SP';
                        $endereco_formatado_google = urlencode($endereco_completo);
                        ?>
                        <iframe
                            width="100%" height="350" style="border:0;" 
                            loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"
                            src="https://maps.google.com/maps?q=?q=<?php echo $endereco_formatado_google; ?>&output=embed&hl=pt-BR&z=16">
                        </iframe>
                    </div>
                </section>

                <hr class="detalhes-divider">

                <section class="detalhes-section" id="avaliacoes">
                    <h2>Avaliações (<?php echo $total_avaliacoes; ?>)</h2>
                    <div class="resumo-avaliacoes">
                        <span class="nota-geral"><?php echo $media_notas_texto; ?></span>
                        <div class="estrelas-gerais">
                            <?php 
                            $media_num_float = floatval(str_replace(',', '.', $media_notas_texto));
                            for ($i = 1; $i <= floor($media_num_float); $i++) { echo '<i class="bi bi-star-fill"></i>'; }
                            if ($media_num_float - floor($media_num_float) >= 0.5) { echo '<i class="bi bi-star-half"></i>'; }
                            ?>
                        </div>
                        <span class="total-avaliacoes">(Baseado em <?php echo $total_avaliacoes; ?> avaliações)</span>
                    </div>
                    
                    <?php echo $mensagem_avaliacao; ?>
                    <?php if (isset($_SESSION['usuario_id'])): ?>
                        <?php if ($e_o_dono): ?>
                            <div class="aviso-login">
                                <p><i class="bi bi-shield-lock"></i> Você é o responsável por este estabelecimento e não pode enviar uma avaliação.</p>
                            </div>
                        <?php elseif (!$usuario_ja_avaliou): ?>
                            <div class="form-avaliacao-container">
                                <h4>Deixe sua avaliação</h4>
                                <form action="detalhes-restaurante.php?id=<?php echo $restaurante['id']; ?>" method="POST">
                                    <input type="hidden" name="restaurante_id" value="<?php echo $restaurante['id']; ?>">
                                    <div class="form-group">
                                        <label for="nota">Sua Nota:</label>
                                        <select name="nota" id="nota" required>
                                            <option value="">Escolha uma nota</option>
                                            <option value="5">⭐⭐⭐⭐⭐ Excelente</option>
                                            <option value="4">⭐⭐⭐⭐ Muito Bom</option>
                                            <option value="3">⭐⭐⭐ Bom</option>
                                            <option value="2">⭐⭐ Regular</option>
                                            <option value="1">⭐ Ruim</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="comentario">Seu Comentário:</label>
                                        <textarea name="comentario" id="comentario" rows="4" required></textarea>
                                    </div>
                                    <input type="hidden" name="nova_avaliacao" value="1">
                                    <button type="submit" class="btn-avaliar-submit">Enviar Avaliação</button>
                                </form>
                            </div>
                        <?php else: ?>
                            <div class="aviso-login">
                                <p>Você já avaliou este restaurante.</p>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="aviso-login">
                            <p>Você precisa <a href="login.php">fazer login</a> para deixar uma avaliação.</p>
                        </div>
                    <?php endif; ?>
                    
                    <div class="lista-comentarios">
                        <?php if (count($avaliacoes) > 0): ?>
                            <?php foreach ($avaliacoes as $avaliacao): ?>
                                <article class="comentario">
                                    <div class="comentario-autor">
                                        <div>
                                            <h4><?php echo htmlspecialchars($avaliacao['nome_usuario']); ?></h4>
                                            <small class="data-avaliacao">Avaliado em: <?php echo date('d/m/Y', strtotime($avaliacao['data_avaliacao'])); ?></small>
                                        </div>
                                    </div>
                                    <div class="comentario-conteudo">
                                        <span class="estrelas-comentario">
                                            <?php echo str_repeat('<i class="bi bi-star-fill"></i>', $avaliacao['nota']); ?>
                                            <?php echo str_repeat('<i class="bi bi-star"></i>', 5 - $avaliacao['nota']); ?>
                                        </span>
                                        <p><?php echo htmlspecialchars($avaliacao['comentario']); ?></p>
                                        
                                        <?php if (isset($_SESSION['usuario_id']) && $_SESSION['usuario_id'] == $avaliacao['usuario_id']): ?>
                                            <button type="button" 
                                                    class="btn-excluir-pequeno" 
                                                    style="background:none; border:none; color: red; font-size: 0.9em; cursor: pointer; padding: 0;"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#modalExcluirAvaliacao"
                                                    onclick="setarExclusao(<?php echo $avaliacao['id']; ?>)">
                                                Excluir
                                            </button>
                                        <?php endif; ?>
                                        
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p>Este estabelecimento ainda não possui avaliações. Seja o primeiro a comentar!</p>
                        <?php endif; ?>
                    </div>
                </section>
            </div>
            
            <aside class="detalhes-col-aside">
                <div class="card-acoes-flutuante">
                    <div class="acoes-botoes">
                        <?php if (!empty($restaurante['link_cardapio'])): 
                            $link_cardapio = $restaurante['link_cardapio'];
                            if (!str_starts_with($link_cardapio, 'http')) $link_cardapio = 'https://' . $link_cardapio;
                        ?>
                            <a href="<?php echo htmlspecialchars($link_cardapio); ?>" class="btn-acao-card" target="_blank">
                                <i class="bi bi-journal-text"></i>
                                <span>Ver Cardápio</span>
                            </a>
                        <?php endif; ?>
                        
                        <?php if (!empty($restaurante['link_instagram'])): ?>
                            <a href="https://www.instagram.com/<?php echo htmlspecialchars($restaurante['link_instagram']); ?>" class="btn-acao-card" target="_blank">
                                <i class="bi bi-instagram"></i>
                                <span>Instagram</span>
                            </a>
                        <?php endif; ?>
                        
                        <?php if (!empty($restaurante['link_whatsapp'])): 
                            $link_wa = $restaurante['link_whatsapp'];
                            if (!str_starts_with($link_wa, 'http')) {
                                $numero_limpo = preg_replace('/[^0-9]/', '', $link_wa);
                                if (strlen($numero_limpo) == 11) $numero_limpo = '55' . $numero_limpo;
                                $link_wa = 'https://wa.me/' . $numero_limpo;
                            }
                        ?>
                            <a href="<?php echo htmlspecialchars($link_wa); ?>" class="btn-acao-card" target="_blank">
                                <i class="bi bi-whatsapp"></i>
                                <span>WhatsApp</span>
                            </a>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($e_o_dono): ?>
                        <div class="dono-actions mb-3 p-3 border rounded bg-light">
                            <h5 class="text-center mb-3" style="font-family: var(--fonte-titulos); color: var(--text-color);">Gerenciar Local</h5>
                            
                            <a href="editar_restaurante.php?id=<?php echo $restaurante['id']; ?>" class="btn btn-warning w-100 mb-2 fw-bold" style="color: var(--secondary-color);">
                                <i class="bi bi-pencil-square"></i> Editar Informações
                            </a>
                            
                            <button type="button" class="btn btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#modalExcluirRestaurante">
                                <i class="bi bi-trash"></i> Excluir Local
                            </button>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['usuario_id'])): ?>
                        <button type="button" 
                                class="btn-favorito <?php echo $ja_e_favorito ? 'favoritado' : ''; ?>" 
                                id="btn-favoritar"
                                data-restaurante-id="<?php echo $restaurante['id']; ?>"
                                data-action="<?php echo $ja_e_favorito ? 'remover' : 'adicionar'; ?>">
                            <span id="icone-favorito">
                                <?php if ($ja_e_favorito): ?>
                                    <i class="bi bi-heart-fill"></i> Salvo!
                                <?php else: ?>
                                    <i class="bi bi-heart"></i> Favoritar
                                <?php endif; ?>
                            </span>
                        </button>
                    <?php endif; ?>
                    
                    <div class="info-card-lista">
                        <h4>Detalhes</h4>
                        <ul>
                            <li>
                                <i class="bi bi-pin-map"></i>
                                <div>
                                    <strong>Endereço</strong>
                                    <span><?php echo htmlspecialchars($restaurante['endereco']); ?></span>
                                </div>
                            </li>
                             <li>
                                <i class="bi bi-clock-history"></i>
                                <div>
                                    <strong>Horário</strong>
                                    <span><?php echo nl2br(htmlspecialchars($restaurante['horario']));?></span>
                                </div>
                            </li>
                             <li>
                                <i class="bi bi-telephone"></i>
                                <div>
                                    <strong>Telefone</strong>
                                    <span><?php echo htmlspecialchars($restaurante['telefone']);?></span>
                                </div>
                            </li>
                             <li>
                                <i class="bi bi-cash-coin"></i>
                                <div>
                                    <strong>Preço</strong>
                                    <?php 
                                    $simbolo_banco = $restaurante['faixa_preco'];
                                    $texto_exibicao = $simbolo_banco; 

                                    switch ($simbolo_banco) {
                                        case '$':
                                            $texto_exibicao = "Até R$ 30,00 (Barato)";
                                            break;
                                        case '$$':
                                            $texto_exibicao = "De R$ 30,00 a R$ 70,00 (Moderado)";
                                            break;
                                        case '$$$':
                                            $texto_exibicao = "Acima de R$ 70,00 (Sofisticado)";
                                            break;
                                        default:
                                            $texto_exibicao = $simbolo_banco; 
                                            break;
                                    }
                                    ?>
                                    <span><?php echo htmlspecialchars($texto_exibicao);?></span>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </aside>
            
        </div>
    </main>
    
    <?php if (!empty($itens_destaque)): ?>
    <div class="modal fade" id="modalItensDestaque" tabindex="-1">
        </div>
    <?php endif; ?>
    
    <div class="modal fade" id="modalGaleriaCompleta" tabindex="-1" aria-labelledby="modalGaleriaCompletaLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content modal-galeria-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalGaleriaCompletaLabel">Galeria de <?php echo htmlspecialchars($restaurante['nome']); ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="carouselModal" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="../assets/img/<?php echo htmlspecialchars($restaurante['foto_principal']); ?>" class="d-block w-100" alt="Foto principal">
                            </div>
                            <?php foreach ($fotos_galeria as $foto): ?>
                                <div class="carousel-item">
                                    <img src="../assets/img/<?php echo htmlspecialchars($foto['nome_arquivo']); ?>" class="d-block w-100" alt="<?php echo htmlspecialchars($foto['legenda']); ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselModal" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselModal" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalExcluirRestaurante" tabindex="-1" aria-labelledby="modalExcluirLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title text-danger" id="modalExcluirLabel">Excluir Restaurante?</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
          </div>
          <div class="modal-body">
            <p>Tem certeza absoluta que deseja excluir o <strong><?php echo htmlspecialchars($restaurante['nome']); ?></strong>?</p>
            <p class="small text-muted">Isso apagará permanentemente:</p>
            <ul class="small text-muted">
                <li>Todas as fotos da galeria;</li>
                <li>Todos os itens do cardápio;</li>
                <li>Todas as avaliações recebidas.</li>
            </ul>
            <p class="fw-bold text-danger">Essa ação não pode ser desfeita.</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <a href="scripts/excluir_restaurante.php?id=<?php echo $restaurante['id']; ?>" class="btn btn-danger">Sim, Excluir Tudo</a>
          </div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="modalExcluirAvaliacao" tabindex="-1" aria-labelledby="modalExcluirAvaliacaoLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title text-danger" id="modalExcluirAvaliacaoLabel">Excluir Avaliação?</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
          </div>
          <div class="modal-body">
            <p>Tem certeza que deseja apagar sua avaliação? Essa ação não pode ser desfeita.</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <a href="#" id="btnConfirmarExclusaoAvaliacao" class="btn btn-danger">Sim, Excluir</a>
          </div>
        </div>
      </div>
    </div>

    <?php require_once '../includes/scripts.php'; ?>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjGwZGEkMMpQpYNgFkABY9ekLzJQ7A=" crossorigin=""></script>
    <script src="../js/detalhes-map.js"></script>
    <script src="/js/script.js"></script>
    <script src="../js/detalhes_ajax.js" defer></script>
    
    <script>
        function setarExclusao(idAvaliacao) {
            var linkExclusao = '/ratatour/pages/scripts/excluir_avaliacao.php?id=' + idAvaliacao;
            document.getElementById('btnConfirmarExclusaoAvaliacao').setAttribute('href', linkExclusao);
        }
    </script>
</body>
</html>