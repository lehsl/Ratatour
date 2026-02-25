<?php
// Inicia a sessão para podermos usar variáveis de sessão no futuro
session_start();

// Inclui o arquivo de configuração do banco de dados
require_once '../db_config.php';

// Array para armazenar mensagens de erro
$erros = [];

// Verifica se o formulário foi enviado (se a requisição é do tipo POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Pega os dados do formulário de forma segura
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
    $confirma_senha = $_POST['confirma_senha'];

    // 2. Validação dos Dados
    if (empty($nome)) {
        $erros[] = "O campo nome é obrigatório.";
    }
    if (empty($email)) {
        $erros[] = "O campo e-mail é obrigatório.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = "Formato de e-mail inválido.";
    }
    if (empty($senha)) {
        $erros[] = "O campo senha é obrigatório.";
    }
    if ($senha !== $confirma_senha) {
        $erros[] = "As senhas não coincidem.";
    }

    // 3. Verifica se o e-mail já existe no banco (APENAS se não houver outros erros)
    if (empty($erros)) {
        $sql = "SELECT id FROM tb_usuario WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $erros[] = "Este e-mail já está cadastrado.";
        }
    }

    // 4. Se não houver nenhum erro, insere o usuário no banco
    if (empty($erros)) {
        // CRIPTOGRAFA A SENHA (Hashing) - NUNCA SALVE SENHAS EM TEXTO PURO!
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        $sql = "INSERT INTO tb_usuario (nome, email, senha) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        try {
            $stmt->execute([$nome, $email, $senha_hash]);
            
            // Redireciona para a página de login com uma mensagem de sucesso
            header("Location: login.php?cadastro=sucesso");
            exit();

        } catch (PDOException $e) {
            $erros[] = "Erro ao cadastrar usuário: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Ratatour</title>
    <link rel="stylesheet" href="/ratatour/css/main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/pages/logi_cadastro.css"> 
</head>
<body class="login-page">

    <?php include '../includes/header.php'; ?>

    <main class="container">
        <div class="form-container">
            <h1>Crie sua Conta</h1>
            <?php
            // Seu bloco de erros do PHP (está perfeito)
            if (!empty($erros)) {
                echo '<div class="alert alert-danger mb-3">';
                foreach ($erros as $erro) {
                    // Usamos htmlspecialchars para segurança
                    echo "<p class='mb-0'>" . htmlspecialchars($erro) . "</p>";
                }
                echo '</div>';
            }
            ?>
            <p class="text-muted">Junte-se à comunidade gastronômica de Praia Grande!</p>

            <form action="cadastro.php" method="POST">
                <div class="form-group">
                    <label for="nome">Nome Completo</label>
                    <input type="text" id="nome" name="nome" required class="form-control">
                </div>
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" required class="form-control">
                </div>
                <div class="form-group">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" required class="form-control">
                </div>
                <div class="form-group">
                    <label for="confirma_senha">Confirmar Senha</label>
                    <input type="password" id="confirma_senha" name="confirma_senha" required class="form-control">
                </div>
                
                <button type="submit" class="btn w-100 btn-login-custom">Cadastrar</button>
            </form>

            <p class="form-link">Já tem uma conta? <a href="login.php">Faça login!</a></p>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <?php require_once '../includes/scripts.php'; ?>
</body>
</html>