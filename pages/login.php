<?php
// /pages/login.php

session_start();
require_once '../db_config.php';

$erro = '';

if (isset($_GET['erro']) && $_GET['erro'] == 'login_necessario') {
    $erro = "Você precisa estar logado para realizar esta ação!";
}
// Pega o novo erro que vamos criar
if (isset($_GET['erro']) && $_GET['erro'] == 'acesso_negado') {
    $erro = "Você não tem permissão para acessar essa página.";
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    if (empty($email) || empty($senha)) {
        $erro = "Por favor, preencha o e-mail e a senha.";
    } else {
        // Busca o usuário no banco de dados
        // (Sua busca já estava correta, mas pegando o email também)
        $sql = "SELECT id, nome, email, senha, foto_perfil FROM tb_usuario WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            // Sucesso no Login!
            
            // Armazena os dados do usuário na SESSÃO
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_foto'] = $usuario['foto_perfil']; 

            $email_do_admin = 'adminratatour@gmail.com'; // Use o seu email de admin

            if ($usuario['email'] === $email_do_admin) {
                // É O ADMIN!
                $_SESSION['usuario_tipo'] = 'admin';
            } else {
                // É um usuário comum
                $_SESSION['usuario_tipo'] = 'user';
            }
            
            header("Location: ../inicial.php");
            exit();
            // ==========================================================

        } else {
            // Falha no Login
            $erro = "E-mail ou senha inválidos.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Ratatour</title>
    <link rel="stylesheet" href="/ratatour/css/main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/pages/login_cadastro.css">
</head>

<body class="login-page">
    <?php require_once '../includes/header.php'; ?>
    <main class="container" id="conteudo-principal">
        <div class="form-container">
            <h1>Acesse sua Conta</h1>
            <?php
            // Exibe a mensagem de erro, se houver alguma
            if (!empty($erro)) {
                echo '<div class="alert alert-danger">' . $erro . '</div>';
            }
            // Mostra mensagem de sucesso se veio do cadastro
            if (isset($_GET['cadastro']) && $_GET['cadastro'] == 'sucesso') {
                echo '<div class="alert alert-success">Cadastro realizado com sucesso! Faça seu login.</div>';
            }
            ?>
            <p>Veja suas avaliações e monte sua rota gastronômica!</p>

            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" required class="form-control">
                </div>
                <div class="form-group">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" required class="form-control">
                </div>
                <button type="submit" class="btn w-100 btn-login-custom">Entrar</button>
            </form>
            <p class="form-link">Ainda não tem uma conta? <a href="cadastro.php">Cadastre-se!</a></p>
        </div>
    </main>
    <?php require_once '../includes/scripts.php'; ?>
</body>
</html>