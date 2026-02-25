<?php
// /pages/scripts/excluir_restaurante.php
session_start();
require_once '../../db_config.php';

// 1. Segurança Básica
if (!isset($_SESSION['usuario_id']) || !isset($_GET['id'])) {
    header("Location: ../../inicial.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$restaurante_id = intval($_GET['id']);

try {
    // 2. Segurança Avançada: Verificar se o restaurante REALMENTE pertence a este usuário
    $stmt = $pdo->prepare("SELECT id, foto_principal FROM tb_restaurantes WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$restaurante_id, $usuario_id]);
    $restaurante = $stmt->fetch(PDO::FETCH_ASSOC);

    // Se não achou, é porque o usuário não é o dono ou o ID não existe
    if (!$restaurante) {
        die("Acesso negado. Você não é o dono deste local.");
    }

    // 3. Inicia Transação (Para deletar tudo ou nada)
    $pdo->beginTransaction();

    // A. Deletar Fotos da Galeria (Banco)
    // (Idealmente deletaríamos os arquivos físicos aqui também, mas para a feira o banco é prioridade)
    $pdo->prepare("DELETE FROM tb_restaurante_fotos WHERE restaurante_id = ?")->execute([$restaurante_id]);

    // B. Deletar Pratos em Destaque
    $pdo->prepare("DELETE FROM tb_restaurante_itens WHERE restaurante_id = ?")->execute([$restaurante_id]);

    // C. Deletar Avaliações
    $pdo->prepare("DELETE FROM tb_avaliacoes WHERE restaurante_id = ?")->execute([$restaurante_id]);

    // D. Deletar Favoritos
    $pdo->prepare("DELETE FROM tb_favoritos WHERE restaurante_id = ?")->execute([$restaurante_id]);

    // E. Finalmente, Deletar o Restaurante
    $pdo->prepare("DELETE FROM tb_restaurantes WHERE id = ?")->execute([$restaurante_id]);

    // 4. Confirma
    $pdo->commit();

    // (Opcional) Tentar deletar a foto principal da pasta
    $caminho_foto = '../../assets/img/' . $restaurante['foto_principal'];
    if (file_exists($caminho_foto)) { @unlink($caminho_foto); }

    // 5. Redireciona
    header("Location: ../../pages/restaurante.php?msg=excluido");
    exit();

} catch (PDOException $e) {
    $pdo->rollBack();
    die("Erro ao excluir: " . $e->getMessage());
}
?>