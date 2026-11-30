-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 30-Nov-2026 às 03:10
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `governo2`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `municipios`
--

CREATE TABLE `municipios` (
  `id` int(11) NOT NULL,
  `nome` varchar(60) DEFAULT NULL,
  `uf` varchar(5) DEFAULT NULL,
  `populacao` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `municipios`
--

INSERT INTO `municipios` (`id`, `nome`, `uf`, `populacao`) VALUES
(1, 'Curitiba', 'PR', 1963726),
(2, 'Londrina', 'PR', 580870),
(3, 'Maringá', 'PR', 409657),
(4, '  Cascavel ', 'PR', 348051),
(5, 'ponta grossa', 'P', 358371),
(6, NULL, 'PR', 100000),
(7, 'Foz do Iguaçu', 'PR', -250000),
(8, 'CURITIBA', 'PR', 1963726);

-- --------------------------------------------------------

--
-- Estrutura da tabela `secretarias`
--

CREATE TABLE `secretarias` (
  `id` int(11) NOT NULL,
  `nome` varchar(60) DEFAULT NULL,
  `sigla` varchar(20) DEFAULT NULL,
  `municipio_id` int(11) DEFAULT NULL,
  `orcamento` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `secretarias`
--

INSERT INTO `secretarias` (`id`, `nome`, `sigla`, `municipio_id`, `orcamento`) VALUES
(1, 'Saúde', 'SAU', 1, 5000000),
(2, 'Educação', 'EDU', 1, 8000000),
(3, 'Obras  ', 'OBR', 2, 3000000),
(4, 'Meio Ambiente', 'MEIOAMB', 3, 1500000),
(5, 'Cultura', 'CUL', 99, 900000),
(6, 'SAÚDE', 'sau', 2, 4000000),
(7, NULL, 'FAZ', 2, -1000),
(8, 'Esportes', 'E', 4, 200000);

-- --------------------------------------------------------

--
-- Estrutura da tabela `servidores`
--

CREATE TABLE `servidores` (
  `id` int(11) NOT NULL,
  `nome` varchar(80) DEFAULT NULL,
  `cpf` varchar(20) DEFAULT NULL,
  `idade` int(11) DEFAULT NULL,
  `salario` int(11) DEFAULT NULL,
  `cargo` varchar(40) DEFAULT NULL,
  `secretaria_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `servidores`
--

INSERT INTO `servidores` (`id`, `nome`, `cpf`, `idade`, `salario`, `cargo`, `secretaria_id`) VALUES
(1, 'Ana Souza', '12345678901', 34, 4500, 'Analista', 1),
(2, 'Bruno Lima', '98765432100', 45, 6200, 'Gerente', 2),
(3, '  Carla Dias', '11122233344', 29, 3800, 'Assistente', 1),
(4, 'diego alves', '55566677788', 51, 5100, 'Técnico', 3),
(5, 'ELISA MENDES', '12345678901', 38, 4700, 'Analista', 2),
(6, NULL, '22233344455', 40, 4000, 'Auxiliar', 1),
(7, 'Fábio Rocha', '123456', 200, 5000, 'Motorista', 2),
(8, 'Gabriela Nunes', '123.456.789-09', 27, -3000, 'Estagiária', 4),
(9, 'Hugo Pires', '33344455566', 35, 4200, 'Analista', 77),
(10, 'Irene Castro', '44455566677', 12, 300000, 'Diretora', 5),
(11, 'Joana Reis', '66677788899', 30, 3900, NULL, 2);

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `municipios`
--
ALTER TABLE `municipios`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `secretarias`
--
ALTER TABLE `secretarias`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `servidores`
--
ALTER TABLE `servidores`
  ADD PRIMARY KEY (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
