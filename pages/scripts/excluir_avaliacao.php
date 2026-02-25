<?php
session_start();
require_once '../../db_config.php';

// 1. Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    die("Acesso negado.");
}

// 2. Pega os IDs
$avaliacao_id = $_GET['id'];
$usuario_logado_id = $_SESSION['usuario_id'];

// 3. VERIFICAÇÃO DE SEGURANÇA CRÍTICA:
// Pega o ID do dono da avaliação no banco de dados
$sql_check = "SELECT usuario_id, restaurante_id FROM tb_avaliacoes WHERE id = ?";
$stmt_check = $pdo->prepare($sql_check);
$stmt_check->execute([$avaliacao_id]);
$avaliacao = $stmt_check->fetch();

// Compara o dono da avaliação com o usuário logado
if ($avaliacao && $avaliacao['usuario_id'] == $usuario_logado_id) {
    // 4. Se for o dono, executa o DELETE
    $sql_delete = "DELETE FROM tb_avaliacoes WHERE id = ?";
    $stmt_delete = $pdo->prepare($sql_delete);
    $stmt_delete->execute([$avaliacao_id]);

    // 5. Redireciona de volta para a página do restaurante
    header("Location: /ratatour/pages/detalhes-restaurante.php?id=" . $avaliacao['restaurante_id']);
    exit();
} else {
    // Se não for o dono, mostra erro.
    die("Você não tem permissão para excluir esta avaliação.");
}
?>