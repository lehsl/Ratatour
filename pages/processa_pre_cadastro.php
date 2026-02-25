<?php
session_start(); // Iniciamos a sessão para poder passar mensagens de erro/sucesso
require_once '../db_config.php'; // Carrega a conexão com o banco (PDO)

// 1. Verifica se o método é POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 2. Coleta e sanitiza (limpeza básica) os dados do formulário
    // Usamos trim() para remover espaços em branco no início e fim
    $nome_local = trim($_POST['nome']);
    $nome_resp = trim($_POST['nome_responsavel']);
    $email_resp = trim($_POST['email_responsavel']);
    $tel_resp = trim($_POST['telefone_responsavel']);

    // 3. Validação dos dados
    // (Esta é uma validação simples. Num projeto real, seria mais robusta)
    if (empty($nome_local) || empty($nome_resp) || !filter_var($email_resp, FILTER_VALIDATE_EMAIL) || empty($tel_resp)) {
        // Se algo estiver errado, redireciona de volta com erro
        $_SESSION['erro_cadastro'] = "Por favor, preencha todos os campos corretamente.";
        header("Location: cadastre-seu-local.php");
        exit();
    }

    try {
        // 4. VERIFICA SE O EMAIL JÁ ESTÁ EM USO (Importante!)
        // Não queremos cadastros duplicados
        $sql_check = "SELECT id FROM tb_restaurantes WHERE email_responsavel = ?";
        $stmt_check = $pdo->prepare($sql_check);
        $stmt_check->execute([$email_resp]);
        
        if ($stmt_check->fetch()) {
            // Email já existe!
            $_SESSION['erro_cadastro'] = "Este email já está sendo usado em um cadastro. Tente outro.";
            header("Location: cadastre-seu-local.php");
            exit();
        }

        // 5. Gera um Token de Cadastro Seguro
        // bin2hex(random_bytes(32)) cria uma string segura de 64 caracteres
        $token = bin2hex(random_bytes(32));

        // 6. Prepara o INSERT no Banco de Dados
        // Note que o status 'aguardando_dados' é o default que definimos no SQL,
        // mas é uma boa prática ser explícito aqui.
        $sql_insert = "INSERT INTO tb_restaurantes 
                        (nome, nome_responsavel, email_responsavel, telefone_responsavel, token_cadastro, status) 
                       VALUES 
                        (?, ?, ?, ?, ?, 'aguardando_dados')";
        
        $stmt_insert = $pdo->prepare($sql_insert);
        
        // 7. Executa o INSERT
        $stmt_insert->execute([
            $nome_local,
            $nome_resp,
            $email_resp,
            $tel_resp,
            $token
        ]);

        // 8. (FUTURO) Enviar o email para o usuário
        // =============================================================
        // TODO: Aqui é onde vamos adicionar a lógica de envio de email
        // $link = "https://seusite.com/completar-cadastro.php?token=" . $token;
        // mail($email_resp, "Complete seu cadastro", "Clique aqui: " . $link);
        // Por enquanto, vamos apenas redirecionar para uma página de sucesso.
        // =============================================================

        // 9. Redireciona para uma página de sucesso
        // (Crie esta página 'cadastro_aguardando.php' ou mude o redirecionamento)
        header("Location: cadastro_aguardando.php");
        exit();

    } catch (PDOException $e) {
        // Em caso de erro no banco de dados
        error_log("Erro no pré-cadastro: " . $e->getMessage());
        $_SESSION['erro_cadastro'] = "Ocorreu um erro inesperado no servidor. Tente novamente.";
        header("Location: cadastre-seu-local.php");
        exit();
    }

} else {
    // Se alguém tentar acessar o script diretamente via GET
    header("Location: cadastre-seu-local.php");
    exit();
}
?>