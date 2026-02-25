<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ratatour</title>
    
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/style.css">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
</head>
<body>

    <?php require_once 'includes/header.php'; ?>

    <main id="conteudo-principal">
        <section class="hero">
            <h1>Descubra os sabores de Praia Grande</h1>
            <p>O seu guia completo para os melhores restaurantes, bares e quiosques da cidade.</p>
            
            <form class="search-form" action="pages/restaurante.php" method="GET">
                <input type="text" name="busca" aria-label="Digite o nome do prato ou restaurante" placeholder="O que você quer comer hoje? (Ex: pizza)">
                <button type="submit" aria-label="Pesquisar restaurantes"><i class="bi bi-search"></i> Buscar</button>
            </form>
        </section>

       <section class="gastronomic-route">
            <div class="container">
                
                <div class="route-text">
                    <h2>Crie sua Rota Gastronômica Personalizada!</h2>
                    </div>

                <div class="route-visual">
                    <div class="flow-container">
                        
                        <div class="flow-step">
                            <i class="bi bi-egg-fried"></i>
                            <span>Sua Cozinha</span>
                        </div>
                        
                        <i class="bi bi-plus flow-arrow"></i>
                        
                        <div class="flow-step">
                            <i class="bi bi-geo-alt-fill"></i>
                            <span>Seu Bairro</span>
                        </div>
                        
                        <i class="bi bi-plus flow-arrow"></i>
                        
                        <div class="flow-step">
                            <i class="bi bi-currency-dollar"></i>
                            <span>Seu Preço</span>
                        </div>

                        <i class="bi bi-arrow-right-short flow-arrow d-none d-lg-block"></i>

                        <a href="pages/rota.php" class="flow-step final flow-button-link">
                            <i class="bi bi-magic"></i> <span>Montar Rota!</span>
                        </a>

                    </div>
                </div>
                
                </div>
        </section>

        <section class="categories">
            <h2>Navegue por Categorias</h2>
            <div class="category-list">
                <a href="pages/restaurante.php?busca=Pizzaria" class="category-item">
                    <img src="assets/img/pizzarias1.jpg" alt="Pizzarias">
                    <span>Pizzarias</span>
                </a>
                <a href="pages/restaurante.php?busca=Frutos do Mar" class="category-item">
                    <img src="assets/img/frutos_do_mar1.jpg" alt="Frutos do Mar">
                    <span>Frutos do Mar</span>
                </a>
                <a href="pages/restaurante.php?busca=Bares" class="category-item"> 
                    <img src="assets/img/bar.jpg" alt="Bares">
                    <span>Bares</span>
                </a>
                <a href="pages/restaurante.php?busca=Lanches" class="category-item">
                    <img src="assets/img/lanches2.jpg" alt="Lanches">
                    <span>Lanches</span>
                </a>
            </div>
        </section>
        
        <section class="featured-places">
            <h2>Populares da Semana</h2>
            <div class="places-list">
                
                <a href="#" class="place-card">
                    <img src="assets/img/cafe_do_canal.jpg" alt="Fachada do Café do Canal">
                    <div class="place-card-content">
                        <h3>Café do Canal</h3>
                        <span class="place-card-rating">⭐ 4.6</span>
                        <p>Cafeteria charmosa com vista para o mar. <span>(Praia Grande)</span></p>
                    </div>
                </a>

                <a href="#" class="place-card">
                    <img src="assets/img/sushi_bar.jpg" alt="Sushi Salmão do Chef">
                    <div class="place-card-content">
                        <h3>Sakura Sushi</h3>
                        <span class="place-card-rating">⭐ 4.8</span>
                        <p>Melhor sushi da cidade, com peças frescas e exclusivas. <span>(Centro)</span></p>
                    </div>
                </a>

                <a href="#" class="place-card">
                    <img src="assets/img/lanches1.jpg" alt="Hambúrguer Artesanal">
                    <div class="place-card-content">
                        <h3>Gourmet Burger HQ</h3>
                        <span class="place-card-rating">⭐ 4.3</span>
                        <p>Hambúrgueres artesanais com ingredientes selecionados. <span>(Boqueirão)</span></p>
                    </div>
                </a>
            
                <a href="#" class="place-card">
                    <img src="assets/img/gelateria_premium.jpg" alt="Gelateria Premium">
                    <div class="place-card-content">
                        <h3>Gelato Del Mare</h3>
                        <span class="place-card-rating">⭐ 4.7</span>
                        <p>Sorvetes italianos com sabores inovadores e clássicos. <span>(Ocian)</span></p>
                    </div>
                </a>
            </div>
        </section>
    </main>


    <hr>
    <footer>
        <div class="container-footer">
            <div class="footer-column">
                <h3>Ratatour</h3>
                <p>O seu guia definitivo para a gastronomia de Praia Grande. Encontre, avalie e explore novos sabores.</p>
                <div class="redes-sociais"> 
                    <a href="#" aria-label="Visite nosso Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="https://www.instagram.com/ratatour_/" target="_blank" rel="noopener noreferrer" aria-label="Visite nosso Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="#" aria-label="Visite nosso Twitter"><i class="bi bi-twitter-x"></i></a>
                </div>
            </div>
            
            <div class="footer-column">
                <h3>Links</h3>
                <ul>
                    <li><a href="inicial.php">Início</a></li>
                    <li><a href="pages/restaurante.php">Restaurantes</a></li>
                    <li><a href="pages/rota.php">Monte sua Rota</a></li>
                    <li><a href="pages/sobre.php">Sobre Nós</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h3>Suporte</h3>
                <ul>
                    <li><a href="pages/faq.php">FAQ</a></li>
                    <li><a href="pages/como-funciona.php">Como funciona?</a></li>
                    <li><a href="pages/cadastro_local.php">Anuncie seu restaurante</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h3>Contate-nos</h3>
                <ul>
                    <li>(13) 99777-1881</li>
                    <li>contato@ratatour.com.br</li>
                    <li>Praia Grande - SP</li>
                </ul>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>