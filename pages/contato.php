<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contato - PG Smart</title>
  <link rel="stylesheet" href="../css/pages/contato.css" />
  <link rel="stylesheet" href="../css/main.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <?php require_once '../includes/header.php'; ?>

  <div class="contact-container">
  
    <div class="contact-info">
      <h2>Contate-Nos</h2>
      <p>Nosso endereço de correspondência é:</p>
      <p>Av. Central, 123<br>Praia Grande - SP</p>
      <p>Telefone: (13) 99999-9999</p>
      <div class="social-icons">
        <a target=_blank href="https://www.facebook.com/"><img src="/assets/img/icons/facebook.svg" alt="Facebook"></a>
        <a target=_blank href="https://www.instagram.com/"><img src="/assets/img/icons/instagram.svg" alt="Instagram"></a>
        <a target=_blank href="https://x.com/X."><img src="/assets/img/icons/twitter.svg" alt="Twitter"></a>
      </div>
    </div>

    
  <form id="form" class="contact-form" action="https://formsubmit.co/gjnlemail@gmail.com" method="POST">
    <p>Fortalecer o comércio local é fortalecer nossa cidade.<br>Fale com a gente e faça parte dessa transformação.</p>

    <input type="text" name="Nome" placeholder="Seu nome" required />
    <input type="email" name="Email" placeholder="Seu email" required />

    <select name="Categoria" required>
    <option value="">Selecione a categoria</option>
    <option value="Problemas com o site">Problemas com o site</option>
    <option value="Dúvidas sobre comércios">Dúvidas sobre comércios</option>
    <option value="Sugestão de melhorias">Sugestão de melhorias</option>
    <option value="Quero cadastrar meu negócio">Quero cadastrar meu negócio</option>
    <option value="Outro">Outro</option>
    </select>

    <textarea name="Mensagem" placeholder="Digite sua mensagem..." required></textarea>

    <input type="hidden" name="_captcha" value="false">

    <input type="submit" value="Enviar" />
  </form>
  </div>

  <script src="contato.js"></script>
  <script src="/js/script.js"> </script>
</body>
</html>

