<?php
// logout.php
session_start(); // Inicia a sessão para poder acessá-la

session_unset(); // Remove todas as variáveis da sessão

session_destroy(); // Destrói a sessão em si

// Redireciona o usuário de volta para a página inicial
header("Location: ../../inicial.php");
exit();
?>