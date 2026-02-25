<?php
// header.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Garante o carregamento do banco
require_once __DIR__ . '/../db_config.php';

// ==========================================================
// --- DEFINIÇÃO AUTOMÁTICA DA BASE URL ---
// Isso faz o header funcionar tanto no Localhost quanto na Hostinger
// ==========================================================
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];

// Se estiver no localhost, adiciona a pasta do projeto. Se for hospedagem, é só a raiz.
if ($host == 'localhost' || $host == '127.0.0.1') {
    $BASE_URL = $protocol . "://" . $host . "/ratatour";
} else {
    $BASE_URL = $protocol . "://" . $host; // Na Hostinger, o site é a raiz
}
// ==========================================================

$logado = isset($_SESSION['usuario_id']);
$nome_usuario = $logado ? htmlspecialchars($_SESSION['usuario_nome']) : '';

// --- Lógica de foto de perfil ---
// CORRIGIDO: Usando BASE_URL para os caminhos das imagens
$caminho_foto_padrao = $BASE_URL . '/assets/img/default_profile.svg';
$caminho_foto_perfil_header = $caminho_foto_padrao;

if ($logado) {
    $foto_na_sessao = $_SESSION['usuario_foto'] ?? null;
    
    if (!empty($foto_na_sessao) && $foto_na_sessao !== 'default_profile.svg' && $foto_na_sessao !== 'default_profile.png') 
    {
        $caminho_foto_perfil_header = $BASE_URL . '/uploads/perfil/' . htmlspecialchars($foto_na_sessao);
    } 
    else 
    { 
        try {
            $stmt = $pdo->prepare("SELECT foto_perfil FROM tb_usuario WHERE id = ?");
            $stmt->execute([$_SESSION['usuario_id']]);
            $user_data = $stmt->fetch(PDO::FETCH_ASSOC);

            $foto_no_banco = $user_data['foto_perfil'] ?? null;

            if (!empty($foto_no_banco) && $foto_no_banco !== 'default_profile.svg' && $foto_no_banco !== 'default_profile.png') 
            {
                $caminho_foto_perfil_header = $BASE_URL . '/uploads/perfil/' . htmlspecialchars($foto_no_banco);
                $_SESSION['usuario_foto'] = $foto_no_banco; 
            } 
            else 
            {
                $caminho_foto_perfil_header = $caminho_foto_padrao;
                $_SESSION['usuario_foto'] = 'default_profile.svg'; 
            }
        } catch (PDOException $e) {
            error_log("Erro ao carregar foto de perfil no header: " . $e->getMessage());
        }
    }
}
$body_class = $logado ? 'body-logged-in' : 'body-guest'; 
?>

<a href="#conteudo-principal" class="skip-link">Pular para o conteúdo principal</a>

<style>
    /* Seus estilos CSS originais (mantidos) */
    .skip-link {
        position: absolute; top: -100px; left: 50%; transform: translateX(-50%);
        background-color: #e0a800; color: #252525; padding: 1rem 2rem;
        font-family: 'Poppins', sans-serif; font-weight: 700; text-decoration: none;
        border-radius: 0 0 12px 12px; z-index: 100000; transition: top 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .skip-link:focus { top: 0; outline: 3px solid #252525; }

    .acessibilidade-float {
        position: fixed; right: 0; top: 20%; transform: translateY(-50%);
        z-index: 99999; display: flex; flex-direction: column; gap: 10px;
        background-color: #fff; padding: 10px;
        border-top-left-radius: 12px; border-bottom-left-radius: 12px;
        box-shadow: -2px 2px 10px rgba(0,0,0,0.15); border: 1px solid #dee2e6; border-right: none;
    }
    .btn-acess-float {
        width: 40px; height: 40px; border-radius: 50%;
        border: 2px solid #e0a800; background-color: #fff; color: #e0a800;
        font-size: 1.2rem; cursor: pointer; display: flex;
        align-items: center; justify-content: center; transition: all 0.3s ease;
    }
    .btn-acess-float:hover { background-color: #e0a800; color: #2C405E; transform: scale(1.1); }

    /* MODO ALTO CONTRASTE */
    body.high-contrast, html.high-contrast { background-color: #000 !important; color: #FFFF00 !important; }
    body.high-contrast h1, body.high-contrast h2, body.high-contrast h3,
    body.high-contrast h4, body.high-contrast h5, body.high-contrast p,
    body.high-contrast li, body.high-contrast span, body.high-contrast label,
    body.high-contrast a, body.high-contrast i { color: #FFFF00 !important; background-color: transparent !important; }
    
    body.high-contrast .navbar, body.high-contrast footer, body.high-contrast .card,
    body.high-contrast .restaurant-card, body.high-contrast .filtros,
    body.high-contrast .modal-content, body.high-contrast .form-container-card,
    body.high-contrast .acessibilidade-float { background-color: #000 !important; border: 1px solid #FFFF00 !important; box-shadow: none !important; }

    body.high-contrast input, body.high-contrast select, body.high-contrast textarea,
    body.high-contrast .btn, body.high-contrast .btn-acess-float { background-color: #000 !important; color: #FFFF00 !important; border: 2px solid #FFFF00 !important; }
    
    body.high-contrast .btn:hover, body.high-contrast .btn-acess-float:hover { background-color: #FFFF00 !important; color: #000 !important; }
    body.high-contrast .navbar-brand img { filter: invert(100%) !important; }
    body.high-contrast .hero { background-color: rgba(0,0,0,0.8) !important; background-blend-mode: overlay; }
    body.high-contrast .restaurant-card img, body.high-contrast .category-item img { filter: grayscale(100%) !important; }
</style>

<header class="main-header">
    <nav class="navbar navbar-expand-lg custom-navbar">
        <div class="container-fluid custom-container">
            <a class="navbar-brand" href="<?php echo $BASE_URL; ?>/inicial.php">
                <img src="<?php echo $BASE_URL; ?>/assets/img/icons/ratatour.png" alt="Logo Ratatour" class="navbar-logo-img">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto"> 
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="<?php echo $BASE_URL; ?>/inicial.php">Início</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $BASE_URL; ?>/pages/restaurante.php">Restaurantes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $BASE_URL; ?>/pages/sobre.php">Sobre</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="nav-link btn-anunciar" href="<?php echo $BASE_URL; ?>/pages/cadastro_local.php">
                            <i class="bi bi-shop"></i> Anuncie seu Local
                        </a>
                    </li>
                    <?php if ($logado): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle user-profile-link d-flex align-items_center" href="#" id="navbarDropdownUser" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="<?php echo $nome_usuario; ?>">
                                <img src="<?php echo $caminho_foto_perfil_header; ?>" alt="Foto de Perfil" class="header-profile-img rounded-circle me-2">
                                <span class="d-lg-none d-xl-inline"><?php echo $nome_usuario; ?></span> 
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownUser">
                                <li><a class="dropdown-item" href="<?php echo $BASE_URL; ?>/pages/perfil.php">Meu Perfil</a></li>
                                
                                <?php if (isset($_SESSION['usuario_tipo']) && $_SESSION['usuario_tipo'] == 'admin'): ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item text-danger" href="<?php echo $BASE_URL; ?>/admin/aprovacoes.php">
                                            <i class="bi bi-shield-check"></i> Painel Admin
                                        </a>
                                    </li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?php echo $BASE_URL; ?>/pages/scripts/logout.php">Sair</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link btn btn-primary-outline" href="<?php echo $BASE_URL; ?>/pages/login.php">Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>

<div class="acessibilidade-float">
    <button onclick="mudarTamanhoFonte('aumentar')" class="btn-acess-float" title="Aumentar Fonte" aria-label="Aumentar o tamanho da fonte do site">
        <i class="bi bi-zoom-in" aria-hidden="true"></i> 
    </button>
    
    <button onclick="mudarTamanhoFonte('diminuir')" class="btn-acess-float" title="Diminuir Fonte" aria-label="Diminuir o tamanho da fonte">
        <i class="bi bi-zoom-out" aria-hidden="true"></i>
    </button>
    
    <button onclick="alternarAltoContraste()" class="btn-acess-float" title="Alto Contraste" aria-label="Ativar modo de alto contraste e cores escuras">
        <i class="bi bi-circle-half" aria-hidden="true"></i>
    </button>
</div>

<script>
    function mudarTamanhoFonte(acao) {
        const html = document.documentElement;
        let atual = parseFloat(window.getComputedStyle(html, null).getPropertyValue('font-size')) || 16;
        if (acao === 'aumentar' && atual < 24) { html.style.fontSize = (atual + 2) + 'px'; } 
        else if (acao === 'diminuir' && atual > 12) { html.style.fontSize = (atual - 2) + 'px'; }
    }
    function alternarAltoContraste() { document.body.classList.toggle('high-contrast'); }
</script>

<div vw class="enabled">
    <div vw-access-button class="active"></div>
    <div vw-plugin-wrapper><div class="vw-plugin-top-wrapper"></div></div>
</div>
<script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
<script> new window.VLibras.Widget('https://vlibras.gov.br/app'); </script>