<?php
// /pages/editar_restaurante.php
session_start();
require_once '../db_config.php';

// 1. Segurança e Busca de Dados
if (!isset($_SESSION['usuario_id']) || !isset($_GET['id'])) {
    header("Location: restaurante.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$restaurante_id = intval($_GET['id']);

// Busca os dados atuais
$stmt = $pdo->prepare("SELECT * FROM tb_restaurantes WHERE id = ? AND usuario_id = ?");
$stmt->execute([$restaurante_id, $usuario_id]);
$dados = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$dados) {
    die("Restaurante não encontrado ou você não tem permissão.");
}

// --- CONVERTER STRING DO BANCO PARA ARRAY (PARA PREENCHER OS CHECKBOXES) ---
// Se no banco estiver "Pizzaria, Italiana", vira ["Pizzaria", "Italiana"]
$cozinhas_atuais = !empty($dados['tipo_cozinha']) ? array_map('trim', explode(',', $dados['tipo_cozinha'])) : [];

// Busca os itens atuais
$stmt_itens = $pdo->prepare("SELECT * FROM tb_restaurante_itens WHERE restaurante_id = ? ORDER BY id_item ASC");
$stmt_itens->execute([$restaurante_id]);
$itens_atuais = $stmt_itens->fetchAll(PDO::FETCH_ASSOC);

// Preparação dos selects
$todos_os_bairros = $pdo->query("SELECT nome_bairro FROM tb_bairros ORDER BY nome_bairro ASC")->fetchAll(PDO::FETCH_ASSOC);
$todos_os_tipos_cozinha = $pdo->query("SELECT nome_cozinha FROM tb_tipos_cozinha ORDER BY nome_cozinha ASC")->fetchAll(PDO::FETCH_ASSOC);
$todos_os_precos = $pdo->query("SELECT valor_preco, descricao_preco FROM tb_faixas_preco ORDER BY id_preco ASC")->fetchAll(PDO::FETCH_ASSOC);

$erros = [];
$sucesso = '';

// 2. Processamento do Formulário (UPDATE)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Coleta simples
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);
    $endereco = trim($_POST['endereco']);
    $bairro = $_POST['bairro'];
    
    // --- ALTERAÇÃO: Recebendo array de cozinhas ---
    $tipo_cozinha_array = $_POST['tipo_cozinha'] ?? [];
    
    $faixa_preco = $_POST['faixa_preco'];
    $horario = trim($_POST['horario']);
    $telefone = trim($_POST['telefone']);
    $wpp = trim($_POST['link_whatsapp']);
    $insta = trim($_POST['link_instagram']);
    $cardapio = trim($_POST['link_cardapio']);

    if (empty($nome) || empty($descricao) || empty($endereco) || empty($horario)) {
        $erros[] = "Preencha os campos obrigatórios.";
    }
    
    // --- VALIDAÇÃO COZINHA ---
    if (empty($tipo_cozinha_array)) {
        $erros[] = "Selecione pelo menos 1 tipo de cozinha.";
    } elseif (count($tipo_cozinha_array) > 3) {
        $erros[] = "Selecione no máximo 3 tipos de cozinha.";
    }

    if (empty($erros)) {
        try {
            $pdo->beginTransaction();
            
            // --- CONVERTER ARRAY PARA STRING ---
            $tipo_cozinha_string = implode(', ', $tipo_cozinha_array);

            // A. Update do Restaurante (Foto Principal e Textos)
            $sql_foto = "";
            $params_foto = [];
            
            // Troca de Foto Principal
            if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
                $novo_nome = 'principal_' . uniqid() . '.' . $ext;
                if (move_uploaded_file($_FILES['imagem']['tmp_name'], '../assets/img/' . $novo_nome)) {
                    // Apaga a antiga se existir
                    if (!empty($dados['foto_principal']) && file_exists('../assets/img/' . $dados['foto_principal'])) {
                        unlink('../assets/img/' . $dados['foto_principal']);
                    }
                    $sql_foto = ", foto_principal = ?";
                    $params_foto[] = $novo_nome;
                }
            }

            $sql = "UPDATE tb_restaurantes SET 
                    nome=?, descricao=?, endereco=?, bairro=?, tipo_cozinha=?, faixa_preco=?, horario=?, 
                    telefone=?, link_whatsapp=?, link_instagram=?, link_cardapio=? $sql_foto 
                    WHERE id=? AND usuario_id=?";
            
            $params = array_merge(
                [$nome, $descricao, $endereco, $bairro, $tipo_cozinha_string, $faixa_preco, $horario, $telefone, $wpp, $insta, $cardapio],
                $params_foto,
                [$restaurante_id, $usuario_id]
            );

            $stmt_up = $pdo->prepare($sql);
            $stmt_up->execute($params);

            // ==========================================================
            // --- B. LÓGICA COMPLETA DOS ITENS (MANTIDA IGUAL) ---
            // ==========================================================
            if (isset($_POST['item_nome'])) {
                foreach ($_POST['item_nome'] as $id_item => $nome_item) {
                    
                    if (isset($_POST['excluir_item']) && in_array($id_item, $_POST['excluir_item'])) {
                        $stmt_busca_foto = $pdo->prepare("SELECT foto_item FROM tb_restaurante_itens WHERE id_item = ?");
                        $stmt_busca_foto->execute([$id_item]);
                        $foto_antiga = $stmt_busca_foto->fetchColumn();
                        
                        if ($foto_antiga && file_exists('../assets/img/' . $foto_antiga)) {
                            unlink('../assets/img/' . $foto_antiga);
                        }

                        $stmt_del = $pdo->prepare("DELETE FROM tb_restaurante_itens WHERE id_item = ? AND restaurante_id = ?");
                        $stmt_del->execute([$id_item, $restaurante_id]);
                        continue; 
                    }

                    $desc_item = $_POST['item_desc'][$id_item] ?? '';
                    $preco_item = $_POST['item_preco'][$id_item] ?? '';
                    
                    $sql_foto_item = "";
                    $params_foto_item = [];

                    if (isset($_FILES['item_foto_update']['name'][$id_item]) && $_FILES['item_foto_update']['error'][$id_item] === UPLOAD_ERR_OK) {
                        
                        $tmp_name = $_FILES['item_foto_update']['tmp_name'][$id_item];
                        $name = $_FILES['item_foto_update']['name'][$id_item];
                        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                        $novo_nome_item = 'item_' . uniqid() . '.' . $ext;

                        if (move_uploaded_file($tmp_name, '../assets/img/' . $novo_nome_item)) {
                            $stmt_busca_foto = $pdo->prepare("SELECT foto_item FROM tb_restaurante_itens WHERE id_item = ?");
                            $stmt_busca_foto->execute([$id_item]);
                            $foto_antiga = $stmt_busca_foto->fetchColumn();
                            
                            if ($foto_antiga && file_exists('../assets/img/' . $foto_antiga)) {
                                unlink('../assets/img/' . $foto_antiga);
                            }

                            $sql_foto_item = ", foto_item = ?";
                            $params_foto_item[] = $novo_nome_item;
                        }
                    }

                    $sql_update_item = "UPDATE tb_restaurante_itens SET nome_item=?, descricao_item=?, preco_item=? $sql_foto_item WHERE id_item=? AND restaurante_id=?";
                    $params_update_item = array_merge([$nome_item, $desc_item, $preco_item], $params_foto_item, [$id_item, $restaurante_id]);
                    
                    $stmt_up_item = $pdo->prepare($sql_update_item);
                    $stmt_up_item->execute($params_update_item);
                }
            }
            // ==========================================================

            $pdo->commit();
            $sucesso = "Dados atualizados com sucesso!";
            
            // Recarrega os dados para mostrar atualizado
            $stmt->execute([$restaurante_id, $usuario_id]);
            $dados = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Recarrega array de cozinhas para exibir marcado corretamente
            $cozinhas_atuais = !empty($dados['tipo_cozinha']) ? array_map('trim', explode(',', $dados['tipo_cozinha'])) : [];
            
            $stmt_itens->execute([$restaurante_id]);
            $itens_atuais = $stmt_itens->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            $pdo->rollBack();
            $erros[] = "Erro ao atualizar: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Restaurante - Ratatour</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/pages/cadastro-local.css">
    <style>
        .cozinha-checkbox-container {
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
            padding: 10px;
            background-color: #fff;
        }
        .cozinha-checkbox-container .form-check {
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="form-container-card"> 
        <h1 class="text-center mb-4">Editar: <?php echo htmlspecialchars($dados['nome']); ?></h1>
        
        <?php if ($sucesso): ?>
            <div class="alert alert-success"><?php echo $sucesso; ?> <a href="detalhes-restaurante.php?id=<?php echo $restaurante_id; ?>">Ver página</a></div>
        <?php endif; ?>
        <?php if (!empty($erros)): ?>
            <div class="alert alert-danger"><?php echo implode('<br>', $erros); ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            
            <h3 class="form-section-title">Informações Básicas</h3>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text" class="form-control" name="nome" value="<?php echo htmlspecialchars($dados['nome']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descrição</label>
                        <textarea class="form-control" name="descricao" rows="5" required><?php echo htmlspecialchars($dados['descricao']); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Trocar Foto Principal</label>
                        <input type="file" class="form-control" name="imagem" accept="image/*">
                        <div class="form-text">Deixe vazio para manter a atual.</div>
                    </div>
                </div>
                <div class="col-md-6">
                     <div class="mb-3">
                        <label class="form-label">Endereço</label>
                        <input type="text" class="form-control" name="endereco" value="<?php echo htmlspecialchars($dados['endereco']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bairro</label>
                        <select class="form-select" name="bairro">
                            <?php foreach ($todos_os_bairros as $b): 
                                $sel = ($b['nome_bairro'] == $dados['bairro']) ? 'selected' : '';
                                echo "<option value='{$b['nome_bairro']}' $sel>{$b['nome_bairro']}</option>";
                            endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tipo de Cozinha (Selecione até 3)</label>
                        <div class="cozinha-checkbox-container">
                             <?php if (!empty($todos_os_tipos_cozinha)): ?>
                                <?php foreach ($todos_os_tipos_cozinha as $c): 
                                    $nome = htmlspecialchars($c['nome_cozinha']);
                                    // Verifica se está no array de cozinhas atuais do banco
                                    $checked = in_array($nome, $cozinhas_atuais) ? 'checked' : '';
                                    ?>
                                    <div class="form-check">
                                        <input class="form-check-input check-cozinha" type="checkbox" name="tipo_cozinha[]" value="<?php echo $nome; ?>" id="cozinha_<?php echo $nome; ?>" <?php echo $checked; ?>>
                                        <label class="form-check-label" for="cozinha_<?php echo $nome; ?>">
                                            <?php echo $nome; ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        <div class="form-text text-danger" id="aviso-cozinha" style="display: none;">Você já selecionou 3 opções.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Preço</label>
                        <select class="form-select" name="faixa_preco">
                             <?php foreach ($todos_os_precos as $p): 
                                $valor_simbolo = htmlspecialchars($p['valor_preco']);
                                $desc = htmlspecialchars($p['descricao_preco']);
                                
                                // Lógica de exibição padronizada
                                $texto_exibicao = "";
                                switch ($valor_simbolo) {
                                    case '$': $texto_exibicao = "Até R$ 30,00 (Barato)"; break;
                                    case '$$': $texto_exibicao = "De R$ 30,00 a R$ 70,00 (Moderado)"; break;
                                    case '$$$': $texto_exibicao = "Acima de R$ 70,00 (Sofisticado)"; break;
                                    default: $texto_exibicao = "$desc ($valor_simbolo)"; break;
                                }

                                $sel = ($valor_simbolo == $dados['faixa_preco']) ? 'selected' : '';
                                echo "<option value='$valor_simbolo' $sel>$texto_exibicao</option>";
                            endforeach; ?>
                        </select>
                    </div>
                     <div class="mb-3">
                        <label class="form-label">Horário</label>
                        <textarea class="form-control" name="horario" rows="2" required><?php echo htmlspecialchars($dados['horario']); ?></textarea>
                    </div>
                </div>
            </div>

            <h3 class="form-section-title">Contatos</h3>
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Telefone</label><input type="text" class="form-control" name="telefone" value="<?php echo htmlspecialchars($dados['telefone']); ?>"></div>
                <div class="col-md-6 mb-3"><label class="form-label">WhatsApp</label><input type="text" class="form-control" name="link_whatsapp" value="<?php echo htmlspecialchars($dados['link_whatsapp']); ?>"></div>
                <div class="col-md-6 mb-3"><label class="form-label">Instagram</label><input type="text" class="form-control" name="link_instagram" value="<?php echo htmlspecialchars($dados['link_instagram']); ?>"></div>
                <div class="col-md-6 mb-3"><label class="form-label">Cardápio (Link)</label><input type="text" class="form-control" name="link_cardapio" value="<?php echo htmlspecialchars($dados['link_cardapio']); ?>"></div>
            </div>

            <?php if (!empty($itens_atuais)): ?>
            <h3 class="form-section-title">Gerenciar Destaques</h3>
            <p class="form-text mb-3">Edite os textos, troque a foto ou marque para excluir o item.</p>
            
            <div class="row g-3">
                <?php foreach ($itens_atuais as $i => $item): ?>
                    <div class="col-md-4">
                        <div class="p-3 border rounded bg-white shadow-sm h-100 d-flex flex-column">
                            <h6 class="fw-bold mb-3" style="color: #E0A800;">Prato #<?php echo $i+1; ?><h6>
                            
                            <?php if (!empty($item['foto_item'])): ?>
                                <div class="mb-2 text-center">
                                    <img src="../assets/img/<?php echo htmlspecialchars($item['foto_item']); ?>" 
                                         alt="Foto atual" 
                                         style="height: 80px; width: 100%; object-fit: cover; border-radius: 8px; border: 1px solid #eee;">
                                </div>
                            <?php endif; ?>

                            <div class="mb-2">
                                <label class="small fw-bold">Nome</label>
                                <input type="text" class="form-control form-control-sm" name="item_nome[<?php echo $item['id_item']; ?>]" value="<?php echo htmlspecialchars($item['nome_item']); ?>">
                            </div>
                            <div class="mb-2">
                                <label class="small fw-bold">Preço</label>
                                <input type="text" class="form-control form-control-sm" name="item_preco[<?php echo $item['id_item']; ?>]" value="<?php echo htmlspecialchars($item['preco_item']); ?>">
                            </div>
                             <div class="mb-3">
                                <label class="small fw-bold">Descrição</label>
                                <input type="text" class="form-control form-control-sm" name="item_desc[<?php echo $item['id_item']; ?>]" value="<?php echo htmlspecialchars($item['descricao_item']); ?>">
                            </div>

                            <div class="mb-3">
                                <label class="small fw-bold">Trocar Foto</label>
                                <input type="file" class="form-control form-control-sm" name="item_foto_update[<?php echo $item['id_item']; ?>]" accept="image/*">
                            </div>
                            
                            <div class="mt-auto pt-3 border-top">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="excluir_item[]" value="<?php echo $item['id_item']; ?>" id="del_<?php echo $item['id_item']; ?>">
                                    <label class="form-check-label text-danger fw-bold small" for="del_<?php echo $item['id_item']; ?>">
                                        <i class="bi bi-trash"></i> Excluir este item
                                    </label>
                                </div>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <div class="text-center mt-5">
                <a href="detalhes-restaurante.php?id=<?php echo $restaurante_id; ?>" class="btn btn-secondary me-2">Cancelar</a>
                <button type="submit" class="btn-submit-local" style="display: inline-block; width: auto; margin: 0;">Salvar Alterações</button>
            </div>
        </form>
    </div>
    <?php require_once '../includes/scripts.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkboxes = document.querySelectorAll('.check-cozinha');
            const aviso = document.getElementById('aviso-cozinha');
            const max = 3;

            checkboxes.forEach(cb => {
                cb.addEventListener('change', function() {
                    const checkedCount = document.querySelectorAll('.check-cozinha:checked').length;
                    
                    if (checkedCount > max) {
                        this.checked = false;
                        aviso.style.display = 'block';
                    } else {
                        aviso.style.display = 'none';
                    }
                });
            });
        });
    </script>
</body>
</html>