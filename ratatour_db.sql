-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 24/11/2025 às 20:46
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `ratatour_db`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_avaliacoes`
--

CREATE TABLE `tb_avaliacoes` (
  `id` int(11) NOT NULL,
  `restaurante_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `nota` int(1) NOT NULL,
  `comentario` text NOT NULL,
  `data_avaliacao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_avaliacoes`
--

INSERT INTO `tb_avaliacoes` (`id`, `restaurante_id`, `usuario_id`, `nota`, `comentario`, `data_avaliacao`) VALUES
(10, 1, 1, 5, 'ótimo local!', '2025-09-30 20:22:02'),
(11, 4, 1, 5, 'Perfeito os lanches e entrega super rápida!', '2025-10-28 22:44:55'),
(12, 2, 3, 4, 'fdafas', '2025-10-29 04:29:00'),
(13, 2, 4, 2, 'Não gostei muito.', '2025-10-29 15:41:50'),
(14, 5, 4, 5, 'Excelente local!', '2025-10-30 03:44:00'),
(15, 1, 6, 2, '00000000', '2025-10-31 03:04:20');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_bairros`
--

CREATE TABLE `tb_bairros` (
  `id_bairro` int(11) NOT NULL,
  `nome_bairro` varchar(100) NOT NULL,
  `e_famoso` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 = Aparece no aside, 0 = Só no modal'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_bairros`
--

INSERT INTO `tb_bairros` (`id_bairro`, `nome_bairro`, `e_famoso`) VALUES
(1, 'Boqueirão', 1),
(2, 'Canto do Forte', 1),
(3, 'Guilhermina', 1),
(4, 'Aviação', 1),
(5, 'Tupi', 1),
(6, 'Ocian', 0),
(7, 'Mirim', 0),
(8, 'Caiçara', 0);

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_faixas_preco`
--

CREATE TABLE `tb_faixas_preco` (
  `id_preco` int(11) NOT NULL,
  `valor_preco` varchar(5) NOT NULL,
  `descricao_preco` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_faixas_preco`
--

INSERT INTO `tb_faixas_preco` (`id_preco`, `valor_preco`, `descricao_preco`) VALUES
(1, '$', 'Barato ($)'),
(2, '$$', 'Médio ($$)'),
(3, '$$$', 'Caro ($$$)');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_favoritos`
--

CREATE TABLE `tb_favoritos` (
  `usuario_id` int(11) NOT NULL,
  `restaurante_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_favoritos`
--

INSERT INTO `tb_favoritos` (`usuario_id`, `restaurante_id`) VALUES
(1, 4),
(2, 2),
(3, 2),
(5, 4),
(6, 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_restaurantes`
--

CREATE TABLE `tb_restaurantes` (
  `id` int(11) NOT NULL COMMENT 'Um número de identificação único para cada restaurante.',
  `usuario_id` int(11) DEFAULT NULL,
  `nome` varchar(255) NOT NULL COMMENT 'O nome do restaurante.',
  `descricao` text DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `tipo_cozinha` varchar(100) DEFAULT NULL,
  `horario` varchar(255) DEFAULT NULL,
  `foto_principal` varchar(255) DEFAULT NULL,
  `nota_avaliacao` decimal(3,1) DEFAULT 0.0,
  `bairro` varchar(255) DEFAULT NULL,
  `link_cardapio` varchar(255) DEFAULT NULL,
  `link_instagram` varchar(255) DEFAULT NULL,
  `link_whatsapp` varchar(255) DEFAULT NULL,
  `nome_responsavel` varchar(255) DEFAULT NULL,
  `email_responsavel` varchar(255) DEFAULT NULL,
  `telefone_responsavel` varchar(20) DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'aguardando_dados',
  `token_cadastro` varchar(64) DEFAULT NULL,
  `faixa_preco` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_restaurantes`
--

INSERT INTO `tb_restaurantes` (`id`, `usuario_id`, `nome`, `descricao`, `endereco`, `telefone`, `tipo_cozinha`, `horario`, `foto_principal`, `nota_avaliacao`, `bairro`, `link_cardapio`, `link_instagram`, `link_whatsapp`, `nome_responsavel`, `email_responsavel`, `telefone_responsavel`, `status`, `token_cadastro`, `faixa_preco`) VALUES
(1, 5, 'Juan\'s Pizzaria', 'A melhor pizza de forno a lenha da cidade, com ingredientes frescos e um ambiente familiar. Desde 1995 servindo qualidade e tradição em Praia Grande.', 'Av. Costa e Silva, 123 - Boqueirão, Praia Grande', '(13) 3456-7890', 'Pizzaria', 'Terça a Domingo, das 18h às 23h', 'pizzarias.jpeg', 4.5, 'Aviação', 'https://site.com/menu.pdf', 'https://www.instagram.com/', '13991280909', NULL, NULL, NULL, 'aprovado', NULL, '$$'),
(2, 5, 'Nagumi Sushi', 'Com espaço amplo e design sofisticado o Nagumi Sushi busca proporcionar aos seus clientes momentos especiais com o melhor que a Gastronomia japonesa tem a oferecer.\r\n\r\nVenha conhecer nosso ambiente e se surpreender com nossos pratos e atendimento especial.', 'Avenida das bolinhas, 123 ', '13 996571590', 'Frutos do mar', 'De Segunda a Sexta das 20:00 às 04:00\r\nNo sábado das 21:00 às 02:00', 'frutos_do_mar.jpeg', 4.9, 'Tupi', 'meucardapio.com', '@nagumi', '13997771881', 'Letícia', 'leh@gmail.com', '13997771881', 'aprovado', NULL, '$$$'),
(4, 5, 'Point mata fome', 'Na nossa lanchonete, oferecemos lanches feitos com ingredientes frescos e de alta qualidade, preparados com carinho para você.', 'Av Osasco', '13991280909', 'Lanchonete', 'das 18:00 às 02:00', 'lanches.jpeg', 3.9, 'Tupi', NULL, NULL, NULL, NULL, NULL, NULL, 'aprovado', NULL, '$'),
(5, 5, 'Guigo\'s bar', 'Melhor bar da baixada!', 'Avenida Osasco, 868', '13 991280101', 'Drinks', NULL, '6902b7d045d751.12392364.jpeg', 0.0, 'Tupi', 'meucardapio.com', '@guioxyc', '13991280909', 'Guigo', 'grbdiscordd@gmail.com', '139991280909', 'aprovado', NULL, '$'),
(6, 5, 'Restaurante sales', 'Restaurante com os melhores pratos e sabores!', 'Rua Mario de Andrade, 89', '13 991280101', 'Brasileira', NULL, 'principal_6902ce78cce5a9.00949329.jpeg', 0.0, 'Ocian', 'meurestaurante.com', 'ratatour', '13991280909', 'Nicole', 'nicole@gmail.com', '13991280707', 'aprovado', NULL, '$$'),
(7, 5, 'Cantina da Nonna', 'A melhor massa italiana da cidade. Ambiente familiar e pratos clássicos.', 'Rua das Pizzas, 100', '1330304040', 'Italiana', '18:00 - 23:00', 'placeholder_cantina.jpeg', 4.5, 'Canto do Forte', NULL, NULL, NULL, 'Giuzeppe', 'email1@teste.com', '13999990001', 'aprovado', NULL, '$$$'),
(8, 5, 'Sushi Zen', 'Sushi tradicional e pratos quentes. Ambiente moderno e peixe sempre fresco.', 'Av. Costa e Silva, 500', '1330304041', 'Comida japonesa', '19:00 - 00:00', 'placeholder_sushi.jpeg', 4.8, 'Boqueirão', NULL, NULL, NULL, 'Kenji', 'email2@teste.com', '13999990002', 'aprovado', NULL, '$$$'),
(9, 5, 'Burguerzão Chapa Quente', 'Hambúrgueres artesanais gigantes, suculentos e com muito bacon.', 'Rua das Lanchas, 30', '1330304042', 'Lanchonete', '17:00 - 02:00', 'placeholder_burguer.jpeg', 4.2, 'Aviação', NULL, NULL, NULL, 'Marcos', 'email3@teste.com', '13999990003', 'aprovado', NULL, '$$'),
(10, 5, 'Quiosque do Coco', 'O melhor peixe na telha da orla. Cerveja sempre gelada e vista para o mar.', 'Av. da Praia, 1500 (Quiosque 30)', '1330304043', 'Frutos do Mar', '09:00 - 20:00', 'placeholder_quiosque.jpeg', 4.0, 'Tupi', NULL, NULL, NULL, 'Sandra', 'email4@teste.com', '13999990004', 'aprovado', NULL, '$$'),
(11, 5, 'Café Grão Dourado', 'Cafés especiais, bolos caseiros e um ótimo lugar para trabalhar.', 'Rua das Compras, 800', '1330304044', 'Cafeteria', '14:00 - 20:00', 'placeholder_cafe.jpeg', 4.6, 'Guilhermina', NULL, NULL, NULL, 'Beatriz', 'email5@teste.com', '13999990005', 'aprovado', NULL, '$'),
(12, 4, 'Miguel Vegan Food', 'Melhor restaurante vegano da cidade!', 'Rua Mario de Andrade, 89', '13 991280101', 'Vegano', 'Segunda a Sexta, das 12:00 às 20:00', 'principal_6903abb283b6c2.60295633.jpg', 0.0, 'Ocian', 'cardapiovegano.com', 'veganfood', '13991280909', NULL, NULL, NULL, 'rejeitado', NULL, '$$'),
(13, 4, 'Miguel Vegan Food', 'Melhor lugar para os veganos aqui na Praia Grande', 'Rua Mario de Andrade, 89', '13 991280101', 'Vegano', 'Segunda a Sexta, das 12:00 às 20:00', 'principal_6903b3fcadbd40.55662197.jpg', 0.0, 'Tupi', 'cardapiovegano.com', 'veganfood', '13991280909', NULL, NULL, NULL, 'rejeitado', NULL, '$$$'),
(14, 4, 'Miguel Vegan Food', 'Melhor lugar para os veganos aqui na pg!', 'Rua Mario de Andrade, 89', '13 991280101', 'Vegano', 'Segunda a sexta, das 12:00 às 20:00', 'principal_6903c204a51218.37844174.jpg', 0.0, 'Tupi', 'cardapiovegano.com', 'veganfood', '13991280909', NULL, NULL, NULL, 'rejeitado', NULL, '$$$'),
(15, 4, 'Miguel Vegan Food', 'Melhor local para veganos aqui na baixada!', 'Rua Mario de Andrade, 89', '13 991280101', 'Vegano', 'Segunda a sexta, das 12:00 às 20:00', 'principal_6903c2fb5afe55.27747954.jpeg', 0.0, 'Tupi', 'cardapiovegano.com', 'veganfood', '13991280909', NULL, NULL, NULL, 'aprovado', NULL, '$$$'),
(18, 4, 'Point da Danny', 'Os melhores lanches disponíveis naquele estilo sabor caiçara!', 'Rua Vitório Morbim', '13 991280101', 'Ao ar livre', 'Segunda à Sábado, das 09:00 às 20:00', 'principal_690520701c1795.49043917.png', 0.0, 'Caiçara', 'cardapiodanny.com', 'dannypoint', '13991280909', NULL, NULL, NULL, 'aprovado', NULL, '$'),
(19, 5, 'lindo lugar', 'wwww', 'Rua Gastão de Souza Oliveira 148', '', 'Vegetariano', 'dfafafaf', 'principal_69227df67014e0.06173593.jpeg', 0.0, 'Tupi', '', '', '', NULL, NULL, NULL, 'rejeitado', NULL, '$');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_restaurante_fotos`
--

CREATE TABLE `tb_restaurante_fotos` (
  `id_foto` int(11) NOT NULL,
  `restaurante_id` int(11) NOT NULL,
  `nome_arquivo` varchar(255) NOT NULL,
  `legenda` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_restaurante_fotos`
--

INSERT INTO `tb_restaurante_fotos` (`id_foto`, `restaurante_id`, `nome_arquivo`, `legenda`) VALUES
(1, 1, 'pizzaria_ambiente', 'Ambiente'),
(2, 1, 'fachada_pizzaria.jpg', 'Fachada'),
(3, 6, 'galeria_6902ce78cce8e2.92454648.jpg', NULL),
(4, 14, 'galeria_6903c204a515e9.98470403.jpg', NULL),
(5, 15, 'galeria_6903c2fb5b00c9.85009063.jpg', NULL),
(12, 18, 'galeria_690520701c1b39.00856518.jpg', NULL),
(13, 19, 'galeria_69227df67016a4.04834000.jpeg', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_restaurante_itens`
--

CREATE TABLE `tb_restaurante_itens` (
  `id_item` int(11) NOT NULL,
  `restaurante_id` int(11) NOT NULL,
  `nome_item` varchar(100) NOT NULL,
  `descricao_item` text DEFAULT NULL,
  `preco_item` varchar(50) DEFAULT NULL,
  `foto_item` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_restaurante_itens`
--

INSERT INTO `tb_restaurante_itens` (`id_item`, `restaurante_id`, `nome_item`, `descricao_item`, `preco_item`, `foto_item`) VALUES
(1, 1, 'Pizza da calabresa', 'A melhor pizza daqui da PG!', 'R$ 35,00', 'pizza_cala.jpg'),
(2, 14, 'Prato vegano 1', 'O melhor prato vegano da cidade!', 'R$ 50,00', 'item_6903c204a51674.80905756.jpg'),
(3, 15, 'Prato vegano 1', 'O melhor prato vegano da cidade!', 'R$ 50,00', 'item_6903c2fb5b0165.36883568.jpg'),
(10, 18, 'Lanche da Danny', 'O melhor lanche estilo caiçara!', 'R$ 35,00', 'item_690520701c1bb7.70071857.jpg');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_tipos_cozinha`
--

CREATE TABLE `tb_tipos_cozinha` (
  `id_cozinha` int(11) NOT NULL,
  `nome_cozinha` varchar(100) NOT NULL,
  `icone_cozinha` varchar(100) DEFAULT NULL,
  `e_famoso` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 = Aparece no aside, 0 = Só no modal'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_tipos_cozinha`
--

INSERT INTO `tb_tipos_cozinha` (`id_cozinha`, `nome_cozinha`, `icone_cozinha`, `e_famoso`) VALUES
(1, 'Pizzaria', 'bi bi-pie-chart-fill', 1),
(2, 'Comida Japonesa', 'bi bi-fan', 1),
(3, 'Lanchonete', 'bi bi-egg-fried', 1),
(4, 'Frutos do Mar', 'bi bi-water', 1),
(5, 'Churrascaria', 'bi bi-fire', 1),
(6, 'Hamburgueria', 'bi bi-record-circle-fill', 1),
(7, 'Italiana', 'bi bi-egg-fill', 0),
(8, 'Vegetariano', 'bi bi-flower1', 0),
(9, 'Vegano', 'bi bi-tree-fill', 0),
(10, 'Ambiente ao Ar Livre', 'bi bi-sun-fill', 0),
(11, 'Ambiente Familiar', 'bi bi-people-fill', 0),
(12, 'Bom para Drinks', 'bi bi-cup-straw', 0),
(13, 'Pet Friendly', 'bi bi-heart-fill', 0),
(14, 'Brasileira', 'bi bi-flag-fill', 0);

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_usuario`
--

CREATE TABLE `tb_usuario` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp(),
  `foto_perfil` varchar(255) DEFAULT 'default_profile.png',
  `tipo_usuario` varchar(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_usuario`
--

INSERT INTO `tb_usuario` (`id`, `nome`, `email`, `senha`, `data_cadastro`, `foto_perfil`, `tipo_usuario`) VALUES
(1, 'Guigo', 'grbtwitter@gmail.com', '$2y$10$OL7iP6VrJp3ozlPfQFe82OU4c.JGD82o35gaNSZH.HnvNHz4.8LSG', '2025-09-23 19:11:39', 'default_profile.svg', 'user'),
(2, 'Leticia Sereia', 'lehsl.012soares.soares@gmail.com', '$2y$10$iykPrTeDJ4e7GOFpGLy81u/c7S9qPz4gfTh0xjYWm2PuYKjcF7VVu', '2025-10-29 04:23:40', 'user_69019b1a8e9ba.jpg', 'user'),
(3, 'Leticia', 'leticia.lopes136@etec.sp.gov.nr', '$2y$10$KPJZvrQLcGs3xR0Yi9vKnutS9YLfExzdG/b3skqVVNG/A5pHDlxU2', '2025-10-29 04:27:49', 'default_profile.svg', 'user'),
(4, 'Guilherme Legal', 'guicamposreis08@gmail.com', '$2y$10$ve0li6hn.5m4qVc6hQIasurq0KpL2dhQDOdaut2LeAnuPDiAE98F6', '2025-10-29 14:12:12', 'default_profile.svg', 'user'),
(5, 'Admin', 'adminratatour@gmail.com', '$2y$10$qxy.NNfA3JeeAIaCpGV2Zecb4jTr/u3HnPnqfkAiuvD/mPInc4x9.', '2025-10-30 03:25:16', 'user_69043856bcf68.jpeg', 'admin'),
(6, 'ProferFernando', 'fernando1@gmail.com', '$2y$10$y9JuV3Du1LXzTsT90ubORuRGejbYdfI7I8ij5BbmjpIUOhkMoeouy', '2025-10-31 03:01:02', 'user_690426a31fcdb.jpg', 'user');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_usuario_preferencias`
--

CREATE TABLE `tb_usuario_preferencias` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `preferencia` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_usuario_preferencias`
--

INSERT INTO `tb_usuario_preferencias` (`id`, `usuario_id`, `tipo`, `preferencia`) VALUES
(59, 1, 'cozinha', 'Pizzaria'),
(60, 1, 'cozinha', 'Lanchonete'),
(61, 1, 'cozinha', 'Frutos do mar'),
(62, 1, 'bairro', 'Aviação'),
(63, 1, 'bairro', 'Tupi'),
(64, 1, 'preco', '$'),
(65, 1, 'preco', '$$'),
(66, 1, 'preco', '$$$'),
(67, 3, 'cozinha', 'Pizzaria'),
(68, 3, 'cozinha', 'Frutos do mar'),
(69, 3, 'cozinha', 'Churrascaria'),
(70, 3, 'cozinha', 'Drinks'),
(71, 3, 'bairro', 'Boqueirão'),
(72, 3, 'bairro', 'Tupi'),
(73, 3, 'bairro', 'Ocian'),
(74, 3, 'bairro', 'Mirim'),
(75, 3, 'preco', '$'),
(76, 3, 'preco', '$$'),
(77, 3, 'preco', '$$$'),
(97, 2, 'cozinha', 'Pizzaria'),
(98, 2, 'cozinha', 'Comida Japonesa'),
(99, 2, 'cozinha', 'Lanchonete'),
(100, 2, 'cozinha', 'Frutos do mar'),
(101, 2, 'cozinha', 'Vegano'),
(102, 2, 'cozinha', 'Churrascaria'),
(103, 2, 'cozinha', 'Ao ar livre'),
(104, 2, 'cozinha', 'Drinks'),
(105, 2, 'cozinha', 'Pet friendly'),
(106, 2, 'preco', '$'),
(114, 4, 'cozinha', 'Pizzaria'),
(115, 4, 'cozinha', 'Frutos do mar'),
(116, 4, 'bairro', 'Tupi'),
(136, 6, 'cozinha', 'Pizzaria'),
(137, 6, 'cozinha', 'Lanchonete'),
(138, 6, 'cozinha', 'Drinks'),
(139, 6, 'bairro', 'Canto do Forte'),
(140, 6, 'bairro', 'Boqueirão'),
(141, 6, 'bairro', 'Guilhermina'),
(142, 6, 'bairro', 'Aviação'),
(143, 6, 'bairro', 'Tupi'),
(144, 6, 'bairro', 'Ocian'),
(145, 6, 'bairro', 'Mirim'),
(146, 6, 'bairro', 'Maracanã'),
(147, 6, 'bairro', 'Caiçara'),
(148, 6, 'preco', '$'),
(149, 6, 'preco', '$$'),
(150, 6, 'preco', '$$$'),
(310, 5, 'cozinha', 'Pizzaria'),
(311, 5, 'cozinha', 'Comida Japonesa'),
(312, 5, 'cozinha', 'Lanchonete'),
(313, 5, 'cozinha', 'Italiana'),
(314, 5, 'cozinha', 'Frutos do mar'),
(315, 5, 'cozinha', 'Vegetariano'),
(316, 5, 'cozinha', 'Vegano'),
(317, 5, 'cozinha', 'Churrascaria'),
(318, 5, 'cozinha', 'Ao ar livre'),
(319, 5, 'cozinha', 'Familiar'),
(320, 5, 'cozinha', 'Drinks'),
(321, 5, 'cozinha', 'Pet friendly'),
(322, 5, 'bairro', 'Canto do Forte'),
(323, 5, 'bairro', 'Boqueirão'),
(324, 5, 'bairro', 'Guilhermina'),
(325, 5, 'bairro', 'Aviação'),
(326, 5, 'bairro', 'Tupi'),
(327, 5, 'bairro', 'Ocian'),
(328, 5, 'bairro', 'Mirim'),
(329, 5, 'bairro', 'Maracanã'),
(330, 5, 'bairro', 'Caiçara'),
(331, 5, 'preco', '$'),
(332, 5, 'preco', '$$'),
(333, 5, 'preco', '$$$');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `tb_avaliacoes`
--
ALTER TABLE `tb_avaliacoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_avaliacoes_restaurante` (`restaurante_id`),
  ADD KEY `fk_avaliacoes_usuario` (`usuario_id`);

--
-- Índices de tabela `tb_bairros`
--
ALTER TABLE `tb_bairros`
  ADD PRIMARY KEY (`id_bairro`),
  ADD UNIQUE KEY `nome_bairro` (`nome_bairro`);

--
-- Índices de tabela `tb_faixas_preco`
--
ALTER TABLE `tb_faixas_preco`
  ADD PRIMARY KEY (`id_preco`),
  ADD UNIQUE KEY `valor_preco` (`valor_preco`);

--
-- Índices de tabela `tb_favoritos`
--
ALTER TABLE `tb_favoritos`
  ADD PRIMARY KEY (`usuario_id`,`restaurante_id`),
  ADD KEY `fk_favoritos_restaurante` (`restaurante_id`);

--
-- Índices de tabela `tb_restaurantes`
--
ALTER TABLE `tb_restaurantes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email_responsavel` (`email_responsavel`);

--
-- Índices de tabela `tb_restaurante_fotos`
--
ALTER TABLE `tb_restaurante_fotos`
  ADD PRIMARY KEY (`id_foto`),
  ADD KEY `restaurante_id` (`restaurante_id`);

--
-- Índices de tabela `tb_restaurante_itens`
--
ALTER TABLE `tb_restaurante_itens`
  ADD PRIMARY KEY (`id_item`),
  ADD KEY `restaurante_id` (`restaurante_id`);

--
-- Índices de tabela `tb_tipos_cozinha`
--
ALTER TABLE `tb_tipos_cozinha`
  ADD PRIMARY KEY (`id_cozinha`),
  ADD UNIQUE KEY `nome_cozinha` (`nome_cozinha`);

--
-- Índices de tabela `tb_usuario`
--
ALTER TABLE `tb_usuario`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `tb_usuario_preferencias`
--
ALTER TABLE `tb_usuario_preferencias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_usuario_preferencias` (`usuario_id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `tb_avaliacoes`
--
ALTER TABLE `tb_avaliacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de tabela `tb_bairros`
--
ALTER TABLE `tb_bairros`
  MODIFY `id_bairro` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `tb_faixas_preco`
--
ALTER TABLE `tb_faixas_preco`
  MODIFY `id_preco` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `tb_restaurantes`
--
ALTER TABLE `tb_restaurantes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Um número de identificação único para cada restaurante.', AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de tabela `tb_restaurante_fotos`
--
ALTER TABLE `tb_restaurante_fotos`
  MODIFY `id_foto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de tabela `tb_restaurante_itens`
--
ALTER TABLE `tb_restaurante_itens`
  MODIFY `id_item` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `tb_tipos_cozinha`
--
ALTER TABLE `tb_tipos_cozinha`
  MODIFY `id_cozinha` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de tabela `tb_usuario`
--
ALTER TABLE `tb_usuario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `tb_usuario_preferencias`
--
ALTER TABLE `tb_usuario_preferencias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=334;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `tb_avaliacoes`
--
ALTER TABLE `tb_avaliacoes`
  ADD CONSTRAINT `fk_avaliacoes_restaurante` FOREIGN KEY (`restaurante_id`) REFERENCES `tb_restaurantes` (`id`),
  ADD CONSTRAINT `fk_avaliacoes_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `tb_usuario` (`id`);

--
-- Restrições para tabelas `tb_favoritos`
--
ALTER TABLE `tb_favoritos`
  ADD CONSTRAINT `fk_favoritos_restaurante` FOREIGN KEY (`restaurante_id`) REFERENCES `tb_restaurantes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_favoritos_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `tb_usuario` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `tb_restaurante_fotos`
--
ALTER TABLE `tb_restaurante_fotos`
  ADD CONSTRAINT `tb_restaurante_fotos_ibfk_1` FOREIGN KEY (`restaurante_id`) REFERENCES `tb_restaurantes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `tb_restaurante_itens`
--
ALTER TABLE `tb_restaurante_itens`
  ADD CONSTRAINT `tb_restaurante_itens_ibfk_1` FOREIGN KEY (`restaurante_id`) REFERENCES `tb_restaurantes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `tb_usuario_preferencias`
--
ALTER TABLE `tb_usuario_preferencias`
  ADD CONSTRAINT `fk_usuario_preferencias` FOREIGN KEY (`usuario_id`) REFERENCES `tb_usuario` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
