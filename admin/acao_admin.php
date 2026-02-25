<?php
// /admin/acao_admin.php

// PASSO 1: session_start() DEVE ser a primeira linha
session_start();
require_once '../db_config.php';

// ==================================================================
// ETAPA DE SEGURANÇA (MUITO IMPORTANTE!)
// ==================================================================
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] != 'admin') {
    // Se não for admin, o script simplesmente "morre"
    die('Acesso negado.');
}
// ==================================================================

// 1. Pega os dados da URL
$id = $_GET['id'] ?? 0;
$acao = $_GET['acao'] ?? '';

// 2. Validação
if ($id <= 0 || ($acao != 'aprovar' && $acao != 'rejeitar')) {
    header('Location: aprovacoes.php?status=erro_params');
    exit();
}

try {
    if ($acao == 'aprovar') {
        $novo_status = 'aprovado';
        $sql = "UPDATE tb_restaurantes SET status = ? WHERE id = ? AND status = 'pendente'";
        $params = [$novo_status, $id];
        $redirect_status = 'aprovado';

    } else { // $acao == 'rejeitar'
        $novo_status = 'rejeitado';
        $sql = "UPDATE tb_restaurantes SET status = ? WHERE id = ? AND status = 'pendente'";
        $params = [$novo_status, $id];
        $redirect_status = 'rejeitado';
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    header('Location: aprovacoes.php?status=' . $redirect_status);
    exit();

} catch (PDOException $e) {
    error_log("Erro na acao admin: " . $e->getMessage());
    header('Location: aprovacoes.php?status=erro_sql');
    exit();
}
?>