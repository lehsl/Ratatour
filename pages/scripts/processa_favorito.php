<?php
session_start();
require_once '../../db_config.php';

// 1. Verifica se o usuário está logado e se os dados foram enviados via POST
if (!isset($_SESSION['usuario_id']) || $_SERVER["REQUEST_METHOD"] != "POST") {
    // Se não, redireciona ou mostra erro
    header("Location: login.php?erro=login_necessario"); 
    exit();
}

// 2. Pega os dados enviados pelo formulário
$usuario_id = $_SESSION['usuario_id'];
$restaurante_id = $_POST['restaurante_id'];
$action = $_POST['action']; // 'adicionar' ou 'remover'

// 3. Executa a ação no banco de dados
if ($action == 'adicionar') {
    // Tenta inserir (ignora se já existir por causa da PRIMARY KEY dupla)
    $sql = "INSERT IGNORE INTO tb_favoritos (usuario_id, restaurante_id) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$usuario_id, $restaurante_id]);

} elseif ($action == 'remover') {
    // Deleta da tabela
    $sql = "DELETE FROM tb_favoritos WHERE usuario_id = ? AND restaurante_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$usuario_id, $restaurante_id]);
}

// 4. Redireciona de volta para a página de detalhes (PRG Pattern)
// O header "Referer" pega a URL da página anterior
$pagina_anterior = $_SERVER['HTTP_REFERER'] ?? "../inicial.php"; 
header("Location: " . $pagina_anterior);
exit();

?>