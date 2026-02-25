
<?php
// Inicia a sessão para podermos acessar os dados do usuário logado
session_start();

// Se o usuário não estiver logado, redireciona para a página de login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php?erro=login_necessario");
    exit();
}

require_once '../db_config.php';

$usuario_id = $_SESSION['usuario_id'];
$mensagem_preferencias = ''; 
$mensagem_perfil = '';

$dados_usuario = null;
$sql_user = "SELECT nome, email, foto_perfil FROM tb_usuario WHERE id = ?";
$stmt_user = $pdo->prepare($sql_user);
try {
    $stmt_user->execute([$usuario_id]);
    $dados_usuario = $stmt_user->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erro ao buscar dados do usuário ID $usuario_id: " . $e->getMessage());
}

if (!$dados_usuario) {
    die("Erro: Não foi possível carregar os dados do perfil.");
}

// --- Definições de Preferências ---
$opcoes_cozinha = [
    'Pizzaria', 'Comida Japonesa', 'Lanchonete', 'Italiana', 'Frutos do mar',
    'Vegetariano', 'Vegano', 'Churrascaria', 'Ao ar livre', 'Familiar', 'Drinks', 'Pet friendly'
];
$opcoes_bairro = [
    'Canto do Forte', 'Boqueirão', 'Guilhermina', 'Aviação', 'Tupi',
    'Ocian', 'Mirim', 'Maracanã', 'Caiçara'
];
$opcoes_preco = [
    '$', '$$', '$$$'
];

// ==========================================================
// --- LÓGICA: LIMPAR PREFERÊNCIAS (GET) ---
// ==========================================================
if (isset($_GET['acao']) && $_GET['acao'] == 'limpar_preferencias') {
    try {
        $sql_clean = "DELETE FROM tb_usuario_preferencias WHERE usuario_id = ?";
        $stmt_clean = $pdo->prepare($sql_clean);
        $stmt_clean->execute([$usuario_id]);
        
        header("Location: perfil.php?status=preferencias_limpas");
        exit();
    } catch (PDOException $e) {
        error_log("Erro ao limpar preferências: " . $e->getMessage());
        $mensagem_preferencias = '<div class="alert alert-danger">Erro ao limpar preferências.</div>';
    }
}

// --- PROCESSAR ENVIO DO FORMULÁRIO ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $prefs_cozinha_post = $_POST['pref_cozinha'] ?? [];
    $prefs_bairro_post = $_POST['pref_bairro'] ?? [];
    $prefs_preco_post = $_POST['pref_preco'] ?? [];

    $sql_delete = "DELETE FROM tb_usuario_preferencias WHERE usuario_id = ?";
    $stmt_delete = $pdo->prepare($sql_delete);
    
    try {
        $pdo->beginTransaction(); 
        $stmt_delete->execute([$usuario_id]);

        $sql_insert = "INSERT INTO tb_usuario_preferencias (usuario_id, tipo, preferencia) VALUES (?, ?, ?)";
        $stmt_insert = $pdo->prepare($sql_insert);

        foreach ($prefs_cozinha_post as $pref) {
            $pref_limpa = trim($pref);
            if (!empty($pref_limpa)) $stmt_insert->execute([$usuario_id, 'cozinha', $pref_limpa]);
        }
        foreach ($prefs_bairro_post as $pref) {
            $pref_limpa = trim($pref);
            if (!empty($pref_limpa)) $stmt_insert->execute([$usuario_id, 'bairro', $pref_limpa]);
        }
        foreach ($prefs_preco_post as $pref) {
            $pref_limpa = trim($pref);
            if (!empty($pref_limpa)) $stmt_insert->execute([$usuario_id, 'preco', $pref_limpa]);
        }
        $pdo->commit(); 

        header("Location: perfil.php?status=preferencias_salvas");
        exit();

    } catch (PDOException $e) {
        $pdo->rollBack(); 
        $mensagem_preferencias = '<div class="alert alert-danger">Erro ao salvar preferências. Tente novamente.</div>';
        error_log("Erro ao salvar preferências para usuario ID $usuario_id: " . $e->getMessage());
    }
}

// --- CARREGAR PREFERÊNCIAS ATUAIS ---
$prefs_cozinha_marcadas = [];
$prefs_bairro_marcadas = [];
$prefs_preco_marcadas = [];

$sql_load = "SELECT tipo, preferencia FROM tb_usuario_preferencias WHERE usuario_id = ?";
$stmt_load = $pdo->prepare($sql_load);

try {
    $stmt_load->execute([$usuario_id]);
    $todas_preferencias_db = $stmt_load->fetchAll(PDO::FETCH_ASSOC); 

    if ($todas_preferencias_db) {
        foreach ($todas_preferencias_db as $pref) {
            switch ($pref['tipo']) {
                case 'cozinha': $prefs_cozinha_marcadas[] = $pref['preferencia']; break;
                case 'bairro': $prefs_bairro_marcadas[] = $pref['preferencia']; break;
                case 'preco': $prefs_preco_marcadas[] = $pref['preferencia']; break;
            }
        }
    }
} catch (PDOException $e) {
    error_log("Erro ao buscar preferências para usuario ID $usuario_id: " . $e->getMessage());
}

// --- MENSAGENS ---
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'preferencias_salvas') {
        $mensagem_preferencias = '<div class="alert alert-success">Preferências salvas com sucesso!</div>';
    } elseif ($_GET['status'] == 'perfil_atualizado') {
        $mensagem_perfil = '<div class="alert alert-success">Perfil atualizado com sucesso!</div>';
    } elseif ($_GET['status'] == 'preferencias_limpas') {
        $mensagem_preferencias = '<div class="alert alert-info">Todas as preferências foram limpas!</div>';
    }
}
if (isset($_GET['erro']) && $_GET['erro'] == 'sem_preferencias') {
    $mensagem_preferencias = '<div class="alert alert-warning">Selecione pelo menos uma preferência para gerar a rota!</div>';
}


// --- BUSCAR AVALIAÇÕES ---
$minhas_avaliacoes = [];
$sql_minhas_avaliacoes = "SELECT ava.nota, ava.comentario, ava.data_avaliacao, res.nome AS nome_restaurante, res.id AS restaurante_id FROM tb_avaliacoes AS ava JOIN tb_restaurantes AS res ON ava.restaurante_id = res.id WHERE ava.usuario_id = ? ORDER BY ava.data_avaliacao DESC LIMIT 5";
$stmt_minhas_avaliacoes = $pdo->prepare($sql_minhas_avaliacoes);
try {
    $stmt_minhas_avaliacoes->execute([$usuario_id]);
    $minhas_avaliacoes = $stmt_minhas_avaliacoes->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erro ao buscar avaliações: " . $e->getMessage());
}

// --- BUSCAR FAVORITOS ---
$favoritos = [];
$sql_favoritos = "SELECT res.id, res.nome, res.bairro, res.foto_principal FROM tb_favoritos AS fav JOIN tb_restaurantes AS res ON fav.restaurante_id = res.id WHERE fav.usuario_id = ? ORDER BY res.nome ASC";
$stmt_favoritos = $pdo->prepare($sql_favoritos);
try {
    $stmt_favoritos->execute([$usuario_id]);
    $favoritos = $stmt_favoritos->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erro ao buscar favoritos: " . $e->getMessage());
}

$caminho_foto_perfil = !empty($dados_usuario['foto_perfil']) ? '../uploads/perfil/' . htmlspecialchars($dados_usuario['foto_perfil']) : '../assets/img/default_profile.svg';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil - Ratatour</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/pages/perfil.css"> 
</head>
<body>

    <?php require_once '../includes/header.php'; ?>

    <main class="container-perfil" id="conteudo-principal">
        <h1>Meu Perfil</h1>

        <?php if ($mensagem_perfil) echo $mensagem_perfil; ?>

        <section class="perfil-card dados-usuario">
            <h2><i class="bi bi-person-fill"></i> Meus Dados</h2>
            <div class="dados-conteudo">
                <?php if (!empty($dados_usuario['foto_perfil']) && $dados_usuario['foto_perfil'] != 'default_profile.svg'): ?>
                    <img src="<?php echo $caminho_foto_perfil; ?>" alt="Foto de Perfil" class="profile-image">
                <?php else: ?>
                    <i class="bi bi-person-circle perfil-avatar"></i>
                <?php endif; ?>
                
               <div class="dados-texto">
                    <h3><?php echo htmlspecialchars($dados_usuario['nome']); ?></h3> 
                    <p>Email: <?php echo htmlspecialchars($dados_usuario['email']); ?></p> 
                    <a href="editar_perfil.php" class="btn-editar">Editar Dados</a>
                </div>
            </div>
        </section>

        <section class="perfil-card preferencias-usuario">
            <h2><i class="bi bi-heart-fill"></i> Minhas Preferências Gastronômicas</h2>
            <?php if ($mensagem_preferencias) echo $mensagem_preferencias; ?>
            
            <p class="description">Selecione seus gostos para receber as melhores recomendações na sua Rota Gastronômica!</p>
            
            <form action="perfil.php" method="POST">
                <div class="accordion" id="accordionPreferencias">

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingCozinha">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCozinha" aria-expanded="true" aria-controls="collapseCozinha">
                                Tipos de Cozinha e Ambiente
                            </button>
                        </h2>
                        <div id="collapseCozinha" class="accordion-collapse collapse show" aria-labelledby="headingCozinha" data-bs-parent="#accordionPreferencias">
                            <div class="accordion-body">
                                <div class="checkbox-grid">
                                    <?php foreach ($opcoes_cozinha as $opcao): ?>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="pref_cozinha[]" value="<?php echo htmlspecialchars($opcao); ?>" id="cozinha-<?php echo str_replace(' ', '-', $opcao); ?>"
                                                <?php echo in_array($opcao, $prefs_cozinha_marcadas) ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="cozinha-<?php echo str_replace(' ', '-', $opcao); ?>">
                                                <?php echo htmlspecialchars($opcao); ?>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingBairros">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBairros" aria-expanded="false" aria-controls="collapseBairros">
                                Bairros de Interesse
                            </button>
                        </h2>
                        <div id="collapseBairros" class="accordion-collapse collapse" aria-labelledby="headingBairros" data-bs-parent="#accordionPreferencias">
                            <div class="accordion-body">
                                <div class="checkbox-grid">
                                    <?php foreach ($opcoes_bairro as $opcao): ?>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="pref_bairro[]" value="<?php echo htmlspecialchars($opcao); ?>" id="bairro-<?php echo str_replace(' ', '-', $opcao); ?>"
                                                <?php echo in_array($opcao, $prefs_bairro_marcadas) ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="bairro-<?php echo str_replace(' ', '-', $opcao); ?>">
                                                <?php echo htmlspecialchars($opcao); ?>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingPreco">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePreco" aria-expanded="false" aria-controls="collapsePreco">
                                Faixa de Preço
                            </button>
                        </h2>
                        <div id="collapsePreco" class="accordion-collapse collapse" aria-labelledby="headingPreco" data-bs-parent="#accordionPreferencias">
                            <div class="accordion-body">
                                <div class="checkbox-grid">
                                    <?php foreach ($opcoes_preco as $opcao): ?>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="pref_preco[]" value="<?php echo htmlspecialchars($opcao); ?>" id="preco-<?php echo str_replace(' ', '-', $opcao); ?>"
                                                <?php echo in_array($opcao, $prefs_preco_marcadas) ? 'checked' : ''; ?>>
                                            
                                            <label class="form-check-label" for="preco-<?php echo str_replace(' ', '-', $opcao); ?>">
                                                <?php 
                                                $texto_exibicao = $opcao;
                                                switch ($opcao) {
                                                    case '$': $texto_exibicao = "Até R$ 30,00 (Barato)"; break;
                                                    case '$$': $texto_exibicao = "De R$ 30,00 a R$ 70,00 (Moderado)"; break;
                                                    case '$$$': $texto_exibicao = "Acima de R$ 70,00 (Sofisticado)"; break;
                                                }
                                                echo htmlspecialchars($texto_exibicao); 
                                                ?>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                
                <div class="form-actions mt-3" style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <button type="submit" class="btn">Salvar Preferências</button>
                    
                    <a href="rota.php" class="btn btn-secondary">Gerar Rota Sugerida</a>
                    
                    <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modalConfirmarLimpeza">
                       Limpar Preferências
                    </button>
                </div>
            </form>
        </section>

        <section class="perfil-card minhas-avaliacoes">
            <h2><i class="bi bi-star-fill"></i> Minhas Avaliações Recentes</h2>
            <div class="lista-minhas-avaliacoes">
                <?php if (!empty($minhas_avaliacoes)): ?>
                    <?php foreach ($minhas_avaliacoes as $avaliacao): ?>
                        <article class="avaliacao-item">
                            <p>
                                <strong><a href="detalhes-restaurante.php?id=<?php echo $avaliacao['restaurante_id']; ?>"><?php echo htmlspecialchars($avaliacao['nome_restaurante']); ?></a>:</strong> 
                                <span style="color: var(--primary-color);"><?php echo str_repeat('⭐', $avaliacao['nota']); ?></span> 
                                "<?php echo htmlspecialchars($avaliacao['comentario']); ?>"
                                <small style="color: #888; display: block;">(<?php echo date('d/m/Y', strtotime($avaliacao['data_avaliacao'])); ?>)</small>
                            </p>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Você ainda não fez nenhuma avaliação. Que tal explorar alguns restaurantes?</p>
                <?php endif; ?>
            </div>
        </section>

        <section class="perfil-card meus-favoritos">
            <h2><i class="bi bi-bookmark-fill"></i> Meus Restaurantes Favoritos</h2>
            <?php if (!empty($favoritos)): ?>
                <div class="lista-favoritos">
                    <?php foreach ($favoritos as $fav): ?>
                        <div class="favorito-item">
                            <img src="../assets/img/<?php echo htmlspecialchars($fav['foto_principal']); ?>" alt="Foto de <?php echo htmlspecialchars($fav['nome']); ?>" class="favorito-img">
                            <div class="favorito-info">
                                <h3><a href="detalhes-restaurante.php?id=<?php echo $fav['id']; ?>"><?php echo htmlspecialchars($fav['nome']); ?></a></h3>
                                <p><?php echo htmlspecialchars($fav['bairro']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>Você ainda não favoritou nenhum restaurante.</p>
            <?php endif; ?>
        </section>
    </main>

    <div class="modal fade" id="modalConfirmarLimpeza" tabindex="-1" aria-labelledby="modalLimpezaLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalLimpezaLabel">Limpar Preferências</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
          </div>
          <div class="modal-body">
            Tem certeza que deseja limpar todas as suas seleções? Essa ação não pode ser desfeita e sua Rota Gastronômica será resetada.
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <a href="perfil.php?acao=limpar_preferencias" class="btn btn-danger">Sim, Limpar Tudo</a>
          </div>
        </div>
      </div>
    </div>

    <?php require_once '../includes/scripts.php'; ?>
</body>
</html>
