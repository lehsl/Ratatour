<?php
// 1. Inicia a sessão e inclui a conexão
session_start();
require_once '../db_config.php';

// 2. Proteção: Garante que o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php?erro=login_necessario");
    exit();
}
$usuario_id = $_SESSION['usuario_id'];

// 3. Busca os dados ATUAIS do usuário no banco para preencher o formulário
$usuario_atual = null;
$sql_load = "SELECT nome, email, foto_perfil FROM tb_usuario WHERE id = ?";
$stmt_load = $pdo->prepare($sql_load);
try {
    $stmt_load->execute([$usuario_id]);
    $usuario_atual = $stmt_load->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao carregar dados do perfil.");
}

if (!$usuario_atual) {
    die("Usuário não encontrado.");
}

$mensagem = '';
$erros = []; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $novo_nome = trim($_POST['nome']);
    $novo_email = trim($_POST['email']);
    
    // Pega a foto atual como ponto de partida
    $foto_perfil_atual = $usuario_atual['foto_perfil']; 

    // --- VALIDAÇÃO ---
    if (empty($novo_nome)) {
        $erros[] = "O nome não pode ficar em branco.";
    }
    if (empty($novo_email)) {
        $erros[] = "O e-mail não pode ficar em branco.";
    } elseif (!filter_var($novo_email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = "Formato de e-mail inválido.";
    }

    // --- VERIFICA SE O NOVO E-MAIL JÁ EXISTE (PARA OUTRO USUÁRIO) ---
    if (empty($erros) && $novo_email !== $usuario_atual['email']) {
        $sql_check_email = "SELECT id FROM tb_usuario WHERE email = ? AND id != ?";
        $stmt_check_email = $pdo->prepare($sql_check_email);
        $stmt_check_email->execute([$novo_email, $usuario_id]);
        if ($stmt_check_email->fetch()) {
            $erros[] = "Este e-mail já está sendo usado por outra conta.";
        }
    }

    // --- PROCESSAMENTO DA FOTO DE PERFIL ---
    // (Presume que o nome padrão oficial é 'default_profile.svg')
    $default_photo_names = ['default_profile.svg', 'default_profile.png']; 

    // CASO 1: Um NOVO arquivo foi enviado
    if (empty($erros) && isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] == UPLOAD_ERR_OK) {
        $target_dir = "../uploads/perfil/"; 
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true); 
        }

        $imageFileType = strtolower(pathinfo($_FILES['foto_perfil']['name'], PATHINFO_EXTENSION));
        $new_file_name = uniqid('user_') . '.' . $imageFileType;
        $target_file = $target_dir . $new_file_name;

        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($imageFileType, $allowed_types)) {
            $erros[] = "Apenas arquivos JPG, JPEG, PNG e GIF são permitidos.";
        }
        if ($_FILES['foto_perfil']['size'] > 5000000) {
            $erros[] = "A foto de perfil é muito grande. Máximo de 5MB.";
        }

        if (empty($erros)) {
            if (move_uploaded_file($_FILES['foto_perfil']['tmp_name'], $target_file)) {
                // Se a foto anterior não for a padrão, apaga-a
                if ($foto_perfil_atual && !in_array($foto_perfil_atual, $default_photo_names)) {
                    @unlink($target_dir . $foto_perfil_atual);
                }
                $foto_perfil_atual = $new_file_name; // Define o novo nome de arquivo
            } else {
                $erros[] = "Erro ao fazer upload da foto de perfil.";
            }
        }
    } 
    // ***** INÍCIO DA CORREÇÃO (BACK-END) *****
    // CASO 2: Nenhum arquivo novo, mas o usuário pediu para REMOVER
    elseif (isset($_POST['remove_foto_perfil']) && $_POST['remove_foto_perfil'] == '1') {
        
        // Se a foto atual não for um dos padrões, deleta o arquivo
        if ($foto_perfil_atual && !in_array($foto_perfil_atual, $default_photo_names)) {
            $target_dir = "../uploads/perfil/";
            @unlink($target_dir . $foto_perfil_atual); // Deleta o arquivo físico
        }
        
        // Define o nome da foto no banco de dados de volta para o padrão
        $foto_perfil_atual = 'default_profile.svg'; 
    }
    // CASO 3: Nem upload, nem remoção. $foto_perfil_atual (linha 38) mantém o valor original.
    // ***** FIM DA CORREÇÃO (BACK-END) *****


    // --- SE NÃO HOUVER ERROS, ATUALIZA O BANCO ---
    if (empty($erros)) {
        $sql_update = "UPDATE tb_usuario SET nome = ?, email = ?, foto_perfil = ? WHERE id = ?";
        $stmt_update = $pdo->prepare($sql_update);

        try {
            $stmt_update->execute([$novo_nome, $novo_email, $foto_perfil_atual, $usuario_id]);

            // ATUALIZA O NOME E A FOTO NA SESSÃO
            $_SESSION['usuario_nome'] = $novo_nome;
            $_SESSION['usuario_foto'] = $foto_perfil_atual; // Atualiza a foto na sessão

            header("Location: perfil.php?status=perfil_atualizado");
            exit();

        } catch (PDOException $e) {
            $mensagem = '<div class="alert alert-danger">Erro ao atualizar o perfil. Tente novamente.</div>';
        }
    } else {
        $mensagem = '<div class="alert alert-danger">';
        foreach ($erros as $erro) {
            $mensagem .= "<p>$erro</p>";
        }
        $mensagem .= '</div>';
        $usuario_atual['nome'] = $novo_nome;
        $usuario_atual['email'] = $novo_email;
        $usuario_atual['foto_perfil'] = $foto_perfil_atual; // Mantém a foto (nova ou antiga)
    }
}

// ***** INÍCIO DA CORREÇÃO (PRÉ-VISUALIZAÇÃO PHP) *****
// Define o caminho da foto de perfil ou um placeholder
$default_photo_names = ['default_profile.svg', 'default_profile.png']; // Nomes padrão
$caminho_foto_padrao = '../assets/img/default_profile.svg'; // Caminho relativo CORRETO
$caminho_foto_perfil = $caminho_foto_padrao; // Assume o padrão

// Se a foto no banco NÃO for nula E NÃO for um dos nomes padrão...
if (!empty($usuario_atual['foto_perfil']) && !in_array($usuario_atual['foto_perfil'], $default_photo_names)) {
    // ...então é uma foto de upload real. Use a pasta de uploads.
    $caminho_foto_perfil = '../uploads/perfil/' . htmlspecialchars($usuario_atual['foto_perfil']);
}
// ***** FIM DA CORREÇÃO (PRÉ-VISUALIZAÇÃO PHP) *****
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil - Ratatour</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/pages/editar_perfil.css">
</head>
<body>

    <?php require_once '../includes/header.php'; ?>

    <main class="container-editar-perfil" id="conteudo-principal">
        <div class="form-container">
            <h1>Editar Meus Dados</h1>
            
            <?php if ($mensagem) echo $mensagem; ?>

            <form action="editar_perfil.php" method="POST" enctype="multipart/form-data"> 
                <div class="profile-photo-area">
                    <img src="<?php echo $caminho_foto_perfil; ?>" alt="Foto de Perfil" class="profile-preview" id="profile-image-preview">
                    <input type="file" id="foto_perfil" name="foto_perfil" accept="image/*" class="file-input">
                    <label for="foto_perfil" class="btn-upload">
                        <i class="bi bi-camera-fill"></i> Alterar Foto
                    </label>
                    
                    <button type="button" class="btn-remover-foto" id="remove-photo-btn" 
                        <?php 
                        // Se a foto for nula OU tiver um dos nomes padrão, esconde o botão
                        if (empty($usuario_atual['foto_perfil']) || in_array($usuario_atual['foto_perfil'], $default_photo_names)) {
                            echo 'style="display:none;"';
                        }
                        ?>>
                        <i class="bi bi-trash"></i> Remover
                    </button>
                    </div>


                <div class="form-group">
                    <label for="nome">Nome Completo</label>
                    <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($usuario_atual['nome']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($usuario_atual['email']); ?>" required>
                </div>
                
                <button type="submit" class="btn-salvar">Salvar Alterações</button>
            </form>
            <p style="margin-top: 1rem;"><a href="perfil.php">Voltar para o Perfil</a></p>
        </div>
    </main>

    <?php require_once '../includes/scripts.php'; ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('foto_perfil');
            const previewImage = document.getElementById('profile-image-preview');
            const removeBtn = document.getElementById('remove-photo-btn');
            
            // ***** CORREÇÃO (JAVASCRIPT) *****
            // Caminho relativo correto para a foto padrão (a partir de /pages/)
            const defaultProfileImage = '../assets/img/default_profile.svg'; 
            // ***** FIM DA CORREÇÃO (JAVASCRIPT) *****

            // Pré-visualização da imagem
            fileInput.addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImage.src = e.target.result;
                        removeBtn.style.display = 'block'; 
                        
                        // Garante que se houver um input 'remove_foto' ele seja removido
                        let hiddenRemoveInput = document.querySelector('input[name="remove_foto_perfil"]');
                        if (hiddenRemoveInput) {
                            hiddenRemoveInput.remove();
                        }
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Remover foto (volta para a padrão e limpa o input)
            removeBtn.addEventListener('click', function() {
                previewImage.src = defaultProfileImage; // Mostra a padrão
                fileInput.value = ''; // Limpa o input file
                removeBtn.style.display = 'none'; // Esconde o botão remover
                
                // Adiciona o campo hidden para o backend saber da remoção
                let hiddenRemoveInput = document.querySelector('input[name="remove_foto_perfil"]');
                if (!hiddenRemoveInput) { // Só adiciona se não existir
                    hiddenRemoveInput = document.createElement('input');
                    hiddenRemoveInput.type = 'hidden';
                    hiddenRemoveInput.name = 'remove_foto_perfil';
                    hiddenRemoveInput.value = '1';
                    fileInput.form.appendChild(hiddenRemoveInput);
                }
            });
        });
    </script>
</body>
</html>