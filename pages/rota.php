<?php
// /pages/rota.php
// 1. Inicia a sessão e inclui a conexão
session_start();
require_once '../db_config.php';

// 2. Garante que o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php?erro=login_necessario");
    exit();
}
$usuario_id = $_SESSION['usuario_id'];

// --- LÓGICA DE BUSCA ATUALIZADA ---

// 3. Busca as preferências salvas e SEPARA por tipo
$prefs_cozinha = [];
$prefs_bairro = [];
$prefs_preco = [];

$sql_load = "SELECT tipo, preferencia FROM tb_usuario_preferencias WHERE usuario_id = ?";
$stmt_load = $pdo->prepare($sql_load);

try {
    $stmt_load->execute([$usuario_id]);
    $todas_preferencias_db = $stmt_load->fetchAll(PDO::FETCH_ASSOC); 

    if ($todas_preferencias_db) {
        foreach ($todas_preferencias_db as $pref) {
            switch ($pref['tipo']) {
                case 'cozinha':
                    $prefs_cozinha[] = $pref['preferencia'];
                    break;
                case 'bairro':
                    $prefs_bairro[] = $pref['preferencia'];
                    break;
                case 'preco':
                    $prefs_preco[] = $pref['preferencia'];
                    break;
            }
        }
    }
} catch (PDOException $e) {
    error_log("Erro ao buscar preferências para rota do usuario ID $usuario_id: " . $e->getMessage());
    $todas_preferencias_db = []; 
}

// Junta todas as preferências em um único array (APENAS PARA MOSTRAR NO HTML)
$preferencias_para_exibir = array_merge($prefs_cozinha, $prefs_bairro, $prefs_preco);

// 4. Se não houver NENHUMA preferência, redireciona de volta
if (empty($preferencias_para_exibir)) {
    header("Location: perfil.php?erro=sem_preferencias");
    exit();
}

// 5. Constrói a consulta SQL dinâmica
$sql_rota = "
    SELECT id, nome, descricao, bairro, tipo_cozinha, faixa_preco, foto_principal
    FROM tb_restaurantes 
    WHERE 1=1
"; 

$parametros_sql = []; 

// ===================================================================
// --- FILTRO DE STATUS ---
$sql_rota .= " AND status = ? ";
$parametros_sql[] = 'aprovado';
// ===================================================================

// Adiciona filtro de COZINHA (se houver)
// OBS: Ajustado para usar LIKE se necessário, mas para sugestão randômica o IN ainda funciona bem se a string for exata. 
// Porém, para garantir com múltiplas cozinhas no banco, o ideal seria LIKE OR LIKE.
// Vou manter simplificado aqui, mas se notar que a rota falha ao achar "Pizzaria" dentro de "Pizzaria, Italiana", avise.
if (!empty($prefs_cozinha)) {
    // Lógica para buscar SE a preferência está DENTRO da lista do restaurante
    $or_conditions = [];
    foreach ($prefs_cozinha as $pref) {
        $or_conditions[] = "tipo_cozinha LIKE ?";
        $parametros_sql[] = '%' . $pref . '%';
    }
    if (!empty($or_conditions)) {
        $sql_rota .= " AND (" . implode(' OR ', $or_conditions) . ")";
    }
}

// Adiciona filtro de BAIRRO (se houver)
if (!empty($prefs_bairro)) {
    $placeholders_bairro = implode(',', array_fill(0, count($prefs_bairro), '?'));
    $sql_rota .= " AND bairro IN (" . $placeholders_bairro . ")";
    $parametros_sql = array_merge($parametros_sql, $prefs_bairro);
}

// Adiciona filtro de PREÇO (se houver)
if (!empty($prefs_preco)) {
    $placeholders_preco = implode(',', array_fill(0, count($prefs_preco), '?'));
    $sql_rota .= " AND faixa_preco IN (" . $placeholders_preco . ")";
    $parametros_sql = array_merge($parametros_sql, $prefs_preco);
}

// Adiciona um LIMIT para pegar apenas 7 sugestões, e um ORDER BY RAND() para serem aleatórias
$sql_rota .= " ORDER BY RAND() LIMIT 7";

// 6. Executa a consulta
$stmt_rota = $pdo->prepare($sql_rota);
$stmt_rota->execute($parametros_sql);
$restaurantes_sugeridos = $stmt_rota->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sua Rota Gastronômica - Ratatour</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/pages/rota.css"> 
    
</head>
<body>

    <?php require_once '../includes/header.php'; ?>

    <main class="container-rota" id="conteudo-principal">
        <h1 class="titulo-principal">Sua Rota Gastronômica Sugerida</h1>
        
        <?php if (!empty($restaurantes_sugeridos)): ?>
            
            <p class="subtitulo">Baseado nas suas preferências (<?php echo htmlspecialchars(implode(', ', $preferencias_para_exibir)); ?>), preparamos um roteiro especial para você!</p>

            <?php $dia = 1; ?>
            <?php foreach ($restaurantes_sugeridos as $restaurante): ?>
                
                <?php 
                // --- EXIBIÇÃO DO PREÇO ---
                $simbolo_preco = $restaurante['faixa_preco'];
                $texto_preco = $simbolo_preco; 

                switch ($simbolo_preco) {
                    case '$': $texto_preco = "Até R$ 30,00 (Barato)"; break;
                    case '$$': $texto_preco = "De R$ 30,00 a R$ 70,00 (Moderado)"; break;
                    case '$$$': $texto_preco = "Acima de R$ 70,00 (Sofisticado)"; break;
                    default: $texto_preco = $simbolo_preco; break;
                }
                ?>

                <article class="rota-card">
                    <img src="../assets/img/<?php echo htmlspecialchars($restaurante['foto_principal']); ?>" alt="Foto de <?php echo htmlspecialchars($restaurante['nome']); ?>" class="rota-card-img">
                    <div class="rota-card-body">
                        <h2><i class="bi bi-calendar-check"></i> Dia <?php echo $dia++; ?>: <?php echo htmlspecialchars($restaurante['nome']); ?></h2>
                        <div class="d-flex flex-wrap mb-3" style="gap: 5px;"> 
                            
                            <?php 
                            $cozinhas_lista = explode(',', $restaurante['tipo_cozinha']);
                            foreach($cozinhas_lista as $cz):
                            ?>
                                <span class="badge-info badge-cozinha"><?php echo htmlspecialchars(trim($cz)); ?></span>
                            <?php endforeach; ?>
                            <span class="badge-info badge-bairro"><?php echo htmlspecialchars($restaurante['bairro']); ?></span>
                            <span class="badge-info badge-preco"><?php echo htmlspecialchars($texto_preco); ?></span>
                        </div>
                        
                        <p class="mt-2"><?php echo htmlspecialchars(substr($restaurante['descricao'], 0, 150)) . '...'; ?></p> 
                        <a href="detalhes-restaurante.php?id=<?php echo $restaurante['id']; ?>" class="btn btn-primary">Ver Detalhes do Restaurante</a>
                    </div>
                </article>

            <?php endforeach; ?>

            <div class="global-actions">
                <a href="rota.php" class="btn btn-primary">Gerar Nova Rota</a>
                <a href="perfil.php" class="btn btn-secondary">Ajustar Preferências</a>
            </div>

        <?php else: ?>
            
            <div class="no-suggestions-wrapper">
                <i class="bi bi-emoji-frown fs-1"></i>
                <p class="fs-5">
                    Ops! Não encontramos restaurantes que combinem com <strong>todas</strong> as suas preferências (<?php echo htmlspecialchars(implode(', ', $preferencias_para_exibir)); ?>).
                </p>
                <p>
                    Tente remover alguns filtros no seu <a href="perfil.php" class="btn btn-secondary">perfil</a> para uma busca mais ampla!
                </p>
            </div>

        <?php endif; ?>

    </main>

    <?php require_once '../includes/scripts.php'; ?>

</body>
</html>