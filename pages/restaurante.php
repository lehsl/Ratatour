<?php
require_once '../db_config.php';

// --- BUSCAR FILTROS DINÂMICOS ---
try {
    $stmt_bairros = $pdo->query("SELECT nome_bairro, e_famoso FROM tb_bairros ORDER BY nome_bairro ASC");
    $todos_os_bairros = $stmt_bairros->fetchAll(PDO::FETCH_ASSOC);
    $stmt_cozinhas = $pdo->query("SELECT nome_cozinha, icone_cozinha, e_famoso FROM tb_tipos_cozinha ORDER BY nome_cozinha ASC");
    $todos_os_tipos_cozinha = $stmt_cozinhas->fetchAll(PDO::FETCH_ASSOC);
    $stmt_precos = $pdo->query("SELECT valor_preco, descricao_preco FROM tb_faixas_preco ORDER BY id_preco ASC");
    $todos_os_precos = $stmt_precos->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro fatal: Não foi possível carregar os filtros do banco de dados. " . $e->getMessage());
}

// --- LÓGICA DE FILTRAGEM ---
$termo_busca_atual = $_GET['busca'] ?? '';
$filtros_bairro_atual = $_GET['bairro'] ?? []; 
$filtros_cozinha_atual = $_GET['tipo_cozinha'] ?? []; 
$filtro_preco_atual = $_GET['faixa_preco'] ?? '';

$sql = "SELECT * FROM tb_restaurantes";
$where_clauses = [];
$parametros = [];
$titulo_pagina = "Todos os Restaurantes";
$filtro_de_cozinha_ja_aplicado = false; 

// FILTRO DE STATUS (Segurança)
$where_clauses[] = "status = ?";
$parametros[] = 'aprovado';

// 3. FILTRO DE TIPO DE COZINHA (ATUALIZADO PARA MÚLTIPLAS OPÇÕES)
if (!empty($filtros_cozinha_atual) && is_array($filtros_cozinha_atual)) {
    $nomes_cozinha_validos = array_column($todos_os_tipos_cozinha, 'nome_cozinha');
    $cozinhas_filtradas = array_intersect($filtros_cozinha_atual, $nomes_cozinha_validos);

    if(!empty($cozinhas_filtradas)){
        // Lógica antiga: usava IN (...) -> só funcionava para valor exato
        // Lógica nova: usa LIKE %...% para cada opção, unidos por OR
        
        $or_clauses = [];
        foreach ($cozinhas_filtradas as $cozinha) {
            $or_clauses[] = "tipo_cozinha LIKE ?";
            $parametros[] = '%' . $cozinha . '%'; // Adiciona curingas %
        }
        
        // Exemplo do resultado: (tipo_cozinha LIKE '%Pizzaria%' OR tipo_cozinha LIKE '%Italiana%')
        $where_clauses[] = "(" . implode(' OR ', $or_clauses) . ")";
        
        $filtro_de_cozinha_ja_aplicado = true;
    }
}

// 1. FILTRO DE BUSCA POR TEXTO
if (!empty($termo_busca_atual)) {
    $termo_busca_param = '%' . trim($termo_busca_atual) . '%';
    if ($filtro_de_cozinha_ja_aplicado) {
        $where_clauses[] = "nome LIKE ?";
        $parametros[] = $termo_busca_param;
    } else {
        $where_clauses[] = "(nome LIKE ? OR tipo_cozinha LIKE ?)";
        $parametros[] = $termo_busca_param;
        $parametros[] = $termo_busca_param;
    }
    $titulo_pagina = 'Resultados para "' . htmlspecialchars($termo_busca_atual) . '"';
}

// 2. FILTRO DE BAIRRO
if (!empty($filtros_bairro_atual) && is_array($filtros_bairro_atual)) {
    $nomes_bairro_validos = array_column($todos_os_bairros, 'nome_bairro');
    $bairros_filtrados = array_intersect($filtros_bairro_atual, $nomes_bairro_validos);

    if(!empty($bairros_filtrados)){
        $placeholders = implode(',', array_fill(0, count($bairros_filtrados), '?'));
        $where_clauses[] = "bairro IN (" . $placeholders . ")";
        foreach ($bairros_filtrados as $bairro) {
            $parametros[] = $bairro;
        }
    }
}

// 4. FILTRO DE PREÇO
if (!empty($filtro_preco_atual)) {
    $valores_preco_validos = array_column($todos_os_precos, 'valor_preco');
    if(in_array($filtro_preco_atual, $valores_preco_validos)){
        $where_clauses[] = "faixa_preco = ?";
        $parametros[] = $filtro_preco_atual;
    }
}

// MONTAGEM DA CONSULTA FINAL
if (!empty($where_clauses)) {
    $sql .= " WHERE " . implode(' AND ', $where_clauses);
}
$sql .= " ORDER BY nome ASC";

// EXECUÇÃO DA CONSULTA
try{
    $stmt = $pdo->prepare($sql);
    $stmt->execute($parametros);
    $restaurantes_encontrados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $total_resultados = count($restaurantes_encontrados);
} catch (PDOException $e){
    error_log("Erro busca: " . $e->getMessage());
    $restaurantes_encontrados = [];
    $total_resultados = 0;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurantes em Praia Grande - Ratatour</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/ratatour/css/main.css">
    <link rel="stylesheet" href="/ratatour/css/pages/restaurante.css">
</head>
<body>

   <?php require_once '../includes/header.php'; ?>

    <main class="container-restaurantes" id="conteudo-principal">
        
        <aside class="filtros">
        <form action="restaurante.php" method="GET">

            <div class="filtros-header">
                <h2>Filtros</h2>
                <a href="restaurante.php" class="btn-limpar-filtros">
                    <i class="bi bi-arrow-counterclockwise"></i> Limpar filtros
                </a>
            </div>

            <div class="filtro-grupo">
                <h3><i class="bi bi-search"></i> Buscar</h3>
                <input type="text" name="busca" class="form-control" placeholder="Nome do restaurante..." value="<?php echo htmlspecialchars($termo_busca_atual); ?>">
            </div>

            <div class="filtro-grupo">
                <h3><i class="bi bi-geo-alt"></i> Bairro</h3>
                <?php
                $contagem_bairros_modal = 0;
                foreach ($todos_os_bairros as $bairro) {
                    $nome = htmlspecialchars($bairro['nome_bairro']);
                    $esta_marcado = in_array($bairro['nome_bairro'], $filtros_bairro_atual) ? 'checked' : '';

                    if ($bairro['e_famoso'] == 1) {
                        echo "<label class='filtro-item'><input type='checkbox' name='bairro[]' value='$nome' $esta_marcado> <span class='filtro-texto'>$nome</span></label>";
                    } else {
                        $contagem_bairros_modal++;
                    }
                }
                ?>
                <?php if ($contagem_bairros_modal > 0): ?>
                    <button type="button" class="btn-ver-todos" data-bs-toggle="modal" data-bs-target="#modalFiltroBairros">
                        Ver todos os bairros <i class="bi bi-chevron-down"></i>
                    </button>
                <?php endif; ?>
            </div>

            <div class="filtro-grupo">
                <h3><i class="bi bi-egg-fried"></i> Cozinha</h3>
                <?php
                $contagem_cozinhas_modal = 0;
                foreach ($todos_os_tipos_cozinha as $cozinha) {
                    $nome = htmlspecialchars($cozinha['nome_cozinha']);
                    $icone_raw = trim($cozinha['icone_cozinha']);
                    $icone = htmlspecialchars($icone_raw);
                    
                    $esta_marcado = in_array($cozinha['nome_cozinha'], $filtros_cozinha_atual) ? 'checked' : '';

                    if ($cozinha['e_famoso'] == 1) {
                        echo "<label class='filtro-item'><input type='checkbox' name='tipo_cozinha[]' value='$nome' $esta_marcado> <i class='$icone'></i> <span class='filtro-texto'>$nome</span></label>";
                    } else {
                        $contagem_cozinhas_modal++;
                    }
                }
                ?>
                <?php if ($contagem_cozinhas_modal > 0): ?>
                    <button type="button" class="btn-ver-todos" data-bs-toggle="modal" data-bs-target="#modalFiltroCozinhas">
                        Ver todas as cozinhas <i class="bi bi-chevron-down"></i>
                    </button>
                <?php endif; ?>
            </div>

            <div class="filtro-grupo">
                <h3><i class="bi bi-cash-coin"></i> Preço</h3>
                <?php
                foreach ($todos_os_precos as $preco) {
                    $valor = htmlspecialchars($preco['valor_preco']);
                    $desc = htmlspecialchars($preco['descricao_preco']);
                    $esta_marcado = ($filtro_preco_atual == $preco['valor_preco']) ? 'checked' : '';
                    
                    // PADRONIZAÇÃO DE TEXTO
                    $texto_exibicao = "";
                    switch ($valor) {
                        case '$': $texto_exibicao = "Até R$ 30,00 (Barato)"; break;
                        case '$$': $texto_exibicao = "De R$ 30,00 a R$ 70,00 (Moderado)"; break;
                        case '$$$': $texto_exibicao = "Acima de R$ 70,00 (Sofisticado)"; break;
                        default: $texto_exibicao = "$desc ($valor)"; break;
                    }

                    echo "<label class='filtro-item'><input type='radio' name='faixa_preco' value='$valor' $esta_marcado> <span class='filtro-texto'>$texto_exibicao</span></label>";
                }
                ?>
                <?php if (!empty($filtro_preco_atual)): ?>
                    <a href="restaurante.php?busca=<?php echo htmlspecialchars($termo_busca_atual); ?>&<?php echo http_build_query(['bairro' => $filtros_bairro_atual]); ?>&<?php echo http_build_query(['tipo_cozinha' => $filtros_cozinha_atual]); ?>" class="limpar-radio">Limpar seleção de preço</a>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-aplicar-filtros">Aplicar Filtros</button>

        </form>
        </aside>
        
        <div class="modal fade" id="modalFiltroBairros" tabindex="-1">
            <div class="modal-dialog modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Todos os Bairros</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="filtro-grupo-modal">
                            <?php
                            foreach ($todos_os_bairros as $bairro) {
                                $nome = htmlspecialchars($bairro['nome_bairro']);
                                $esta_marcado = in_array($bairro['nome_bairro'], $filtros_bairro_atual) ? 'checked' : '';
                                echo "<label class='filtro-item'><input type='checkbox' name='bairro[]' value='$nome' $esta_marcado> <span class='filtro-texto'>$nome</span></label>";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Confirmar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalFiltroCozinhas" tabindex="-1">
            <div class="modal-dialog modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Todos os Tipos de Cozinha</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="filtro-grupo-modal filtro-com-icones">
                            <?php
                            foreach ($todos_os_tipos_cozinha as $cozinha) {
                                $nome = htmlspecialchars($cozinha['nome_cozinha']);
                                $icone_raw = trim($cozinha['icone_cozinha']);
                                $icone = htmlspecialchars($icone_raw);
                                $esta_marcado = in_array($cozinha['nome_cozinha'], $filtros_cozinha_atual) ? 'checked' : '';
                                echo "<label class='filtro-item'><input type='checkbox' name='tipo_cozinha[]' value='$nome' $esta_marcado> <i class='$icone'></i> <span class='filtro-texto'>$nome</span></label>";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Confirmar</button>
                    </div>
                </div>
            </div>
        </div>
        
        <section class="lista-resultados">
            <h1><?php echo $titulo_pagina; ?></h1>
            <p><?php echo $total_resultados; ?> restaurante(s) encontrado(s).</p> 
            
            <?php if ($total_resultados > 0): ?>
                <div class="grid-restaurantes">
                    <?php foreach ($restaurantes_encontrados as $restaurante): ?>
                    <article class="restaurant-card">
                        <a href="detalhes-restaurante.php?id=<?php echo $restaurante['id']; ?>">
                            <img src="../assets/img/<?php echo htmlspecialchars($restaurante['foto_principal']); ?>" alt="Foto de <?php echo htmlspecialchars($restaurante['nome']); ?>">
                            <div class="card-content">
                                <h3><?php echo htmlspecialchars($restaurante['nome']); ?></h3>
                                <div class="card-info">
                                    <span class="rating">⭐ <?php echo htmlspecialchars($restaurante['nota_avaliacao']); ?></span>
                                    
                                    <span class="cuisine-container" style="display:inline-flex; gap:5px; flex-wrap:wrap;">
                                        <?php 
                                        $cozinhas_db = explode(',', $restaurante['tipo_cozinha']);
                                        foreach($cozinhas_db as $cz):
                                        ?>
                                            <span class="cuisine"><?php echo htmlspecialchars(trim($cz)); ?></span>
                                        <?php endforeach; ?>
                                    </span>
                                    <span class="location"><?php echo htmlspecialchars($restaurante['bairro']); ?></span>
                                </div>
                            </div>
                        </a>
                    </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-warning mt-4" role="alert">
                  <h4 class="alert-heading"><i class="bi bi-emoji-frown"></i> Ops!</h4>
                  <p>Não encontramos nenhum restaurante que corresponda a todos esses filtros.</p>
                  <hr>
                  <p class="mb-0">Tente remover alguns filtros ou <a href="restaurante.php" class="alert-link">ver todos os restaurantes</a>.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>
    <?php require_once '../includes/scripts.php'; ?>
    <script src="../js/script.js"></script>
    <script src="../js/restaurante.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>