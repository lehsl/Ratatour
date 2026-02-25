<?php
// /admin/aprovacoes.php

session_start();
require_once '../db_config.php'; 

// ETAPA DE SEGURANÇA
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] != 'admin') {
    header('Location: ../pages/login.php?erro=acesso_negado');
    exit();
}

// 1. Lógica para buscar os locais PENDENTES
try {
    $sql_locais = "SELECT r.*, u.nome AS nome_dono, u.email AS email_dono 
                    FROM tb_restaurantes AS r
                    JOIN tb_usuario AS u ON r.usuario_id = u.id
                    WHERE r.status = ? 
                    ORDER BY r.id ASC";
    $stmt_locais = $pdo->prepare($sql_locais);
    $stmt_locais->execute(['pendente']);
    $locais_pendentes = $stmt_locais->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erro ao buscar solicitações: " . $e->getMessage());
}

// 2. BUSCAR OS ITENS EM DESTAQUE
$itens_agrupados = []; 
if (!empty($locais_pendentes)) {
    try {
        $ids_pendentes = array_column($locais_pendentes, 'id');
        $placeholders = implode(',', array_fill(0, count($ids_pendentes), '?'));
        
        $sql_itens = "SELECT * FROM tb_restaurante_itens WHERE restaurante_id IN (" . $placeholders . ")";
        $stmt_itens = $pdo->prepare($sql_itens);
        $stmt_itens->execute($ids_pendentes);
        $todos_os_itens = $stmt_itens->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($todos_os_itens)) {
            error_log("DEBUG: Nenhum item em destaque encontrado para os restaurantes pendentes.");
        }

        foreach ($todos_os_itens as $item) {
            if (!isset($itens_agrupados[$item['restaurante_id']])) {
                $itens_agrupados[$item['restaurante_id']] = [];
            }
            $itens_agrupados[$item['restaurante_id']][] = $item;
        }
    } catch (PDOException $e) {
        error_log("Erro ao buscar itens para aprovação: " . $e->getMessage());
    }
}

// 3. Lógica para mostrar mensagens de feedback
$mensagem = '';
if (isset($_GET['status'])) {
    switch ($_GET['status']) {
        case 'aprovado':
            $mensagem = '<div class="alert alert-success d-flex align-items-center" role="alert"><i class="bi bi-check-circle-fill me-2"></i><div>Restaurante aprovado com sucesso!</div></div>';
            break;
        case 'rejeitado':
            $mensagem = '<div class="alert alert-warning d-flex align-items-center" role="alert"><i class="bi bi-exclamation-triangle-fill me-2"></i><div>Restaurante rejeitado com sucesso.</div></div>';
            break;
        case 'erro':
            $mensagem = '<div class="alert alert-danger d-flex align-items-center" role="alert"><i class="bi bi-x-circle-fill me-2"></i><div>Erro na operação. Tente novamente.</div></div>';
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Aprovações Pendentes</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="../css/main.css">
    
    <link rel="stylesheet" href="../css/pages/aprovacoes.css">    
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <?php include '../includes/header.php' ?>
    <div class="container my-5 container-admin-aprovacoes">        
        <div class="title-wrapper"> 
            <h1 class="page-title mb-4">Painel de <span class="highlight-underline">Aprovação</span> de Locais</h1>
        </div>
        
        <?php echo $mensagem; ?>

        <?php if (empty($locais_pendentes)): ?>
            <div class="alert alert-info">
                <h4><i class="bi bi-check-all"></i> Fila Limpa!</h4>
                <p>Não há nenhum novo restaurante aguardando aprovação.</p>
            </div>
        <?php else: ?>
            
            <p class="text-muted">Mostrando <?php echo count($locais_pendentes); ?> solicitações pendentes.</p>

            <?php foreach ($locais_pendentes as $local): ?>
                <div class="card card-local shadow-sm mb-4"> <div class="card-body d-flex flex-wrap">
                        
                        <div class="me-3 mb-3 mb-md-0">
                            <img src="/ratatour/assets/img/<?php echo htmlspecialchars($local['foto_principal']); ?>" 
                                alt="Foto de <?php echo htmlspecialchars($local['nome']); ?>" 
                                class="card-local-img rounded">
                        </div>
                        
                        <div class="card-local-body">
                            <h4 class="card-title mb-1"><?php echo htmlspecialchars($local['nome']); ?></h4>
                            <small class="text-muted">ID: <?php echo $local['id']; ?></small>
                            <hr class="my-2">
                            <p class="mb-1"><strong>Responsável:</strong> <?php echo htmlspecialchars($local['nome_dono']); ?></p>
                            <p class="mb-1"><strong>Email:</strong> <?php echo htmlspecialchars($local['email_dono']); ?></p>
                            <p class="mb-1"><strong>Bairro:</strong> <?php echo htmlspecialchars($local['bairro']); ?> | <strong>Cozinha:</strong> <?php echo htmlspecialchars($local['tipo_cozinha']); ?></p>
                            <p class="card-text small mt-2"><strong>Descrição:</strong> <?php echo htmlspecialchars(substr($local['descricao'], 0, 150)); ?>...</p>

                            <?php
                            $id_atual = $local['id'];
                            $itens_deste_local = $itens_agrupados[$id_atual] ?? [];
                            ?>
                            <?php if (!empty($itens_deste_local)): ?>
                                <div class="itens-destaque-admin mt-3">
                                    <h6 class="text-muted fw-bold mb-2">Pratos em Destaque Submetidos:</h6>
                                    <div class="row g-2">
                                        <?php foreach ($itens_deste_local as $item): ?>
                                            <div class="col-12 col-md-6 col-lg-4">
                                                <div class="item-card-admin">
                                                    <?php if (!empty($item['foto_item'])): ?>
                                                        <img src="/ratatour/assets/img/<?php echo htmlspecialchars($item['foto_item']); ?>" 
                                                            alt="<?php echo htmlspecialchars($item['nome_item']); ?>" 
                                                            class="item-img-admin">
                                                    <?php else: ?>
                                                        <div class="item-img-admin"></div>
                                                    <?php endif; ?>
                                                    <div class="item-info-admin">
                                                        <strong><?php echo htmlspecialchars($item['nome_item']); ?></strong>
                                                        <span><?php echo htmlspecialchars($item['preco_item']); ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="ms-md-auto text-center align-self-center mt-3 mt-md-0">
                            <button type="button" 
                                class="btn btn-success btn-lg mb-2 d-block w-100 btn-aprovar" 
                                data-bs-toggle="modal" 
                                data-bs-target="#confirmActionModal"
                                data-id="<?php echo $local['id']; ?>" 
                                data-acao="aprovar"
                                data-nome-local="<?php echo htmlspecialchars($local['nome']); ?>">
                                <i class="bi bi-check-lg"></i> Aprovar
                            </button>
                            
                            <button type="button" 
                                class="btn btn-danger btn-sm d-block w-100 btn-rejeitar" 
                                data-bs-toggle="modal" 
                                data-bs-target="#confirmActionModal"
                                data-id="<?php echo $local['id']; ?>" 
                                data-acao="rejeitar"
                                data-nome-local="<?php echo htmlspecialchars($local['nome']); ?>">
                                <i class="bi bi-x-lg"></i> Rejeitar
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?> <?php endif; ?>
    </div>

    <div class="modal fade" id="confirmActionModal" tabindex="-1" aria-labelledby="confirmActionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmActionModalLabel">Confirmação de Ação</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <p id="modalMessage"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <a id="confirmActionBtn" href="#" class="btn btn-primary btn-confirm">Confirmar</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var confirmActionModal = document.getElementById('confirmActionModal');
            if (confirmActionModal) {
                confirmActionModal.addEventListener('show.bs.modal', function (event) {
                    // Botão que acionou o modal
                    var button = event.relatedTarget; 

                    // Extrai informações dos atributos data-*
                    var localId = button.getAttribute('data-id');
                    var acao = button.getAttribute('data-acao');
                    var nomeLocal = button.getAttribute('data-nome-local');

                    // Elementos do modal
                    var modalTitle = confirmActionModal.querySelector('.modal-title');
                    var modalMessage = confirmActionModal.querySelector('#modalMessage'); // Use o ID do parágrafo
                    var confirmButton = confirmActionModal.querySelector('#confirmActionBtn');

                    // Lógica para definir o conteúdo do modal
                    var mensagem = '';
                    var urlAcao = `acao_admin.php?id=${localId}&acao=${acao}`;
                    var btnClasses = 'btn-primary'; // Padrão
                    var headerBgColor = ''; // Para o header, se quiser mudar dinamicamente

                    if (acao === 'aprovar') {
                        modalTitle.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i> Aprovar Restaurante';
                        mensagem = `Tem certeza que deseja <strong>APROVAR</strong> o local "<strong>${nomeLocal}</strong>"?`;
                        btnClasses = 'btn-success';
                        // headerBgColor = 'var(--success-color, #28a745)'; // Se quiser mudar a cor do header
                    } else if (acao === 'rejeitar') {
                        modalTitle.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-2"></i> Rejeitar Restaurante';
                        mensagem = `Tem certeza que deseja <strong>REJEITAR</strong> o local "<strong>${nomeLocal}</strong>"? Esta ação é irreversível.`;
                        btnClasses = 'btn-danger';
                        // headerBgColor = 'var(--danger-color, #dc3545)'; // Se quiser mudar a cor do header
                    }

                    modalMessage.innerHTML = mensagem;
                    confirmButton.href = urlAcao;

                    // Remove classes de botão anteriores e adiciona a nova
                    confirmButton.classList.remove('btn-primary', 'btn-success', 'btn-danger');
                    confirmButton.classList.add(btnClasses);

                    // Se você quiser mudar a cor de fundo do header dinamicamente
                    // confirmActionModal.querySelector('.modal-header').style.backgroundColor = headerBgColor;
                });
            }
        });
    </script>
</body>
</html>