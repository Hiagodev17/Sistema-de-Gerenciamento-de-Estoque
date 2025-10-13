-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 13/10/2025 às 14:01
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
-- Banco de dados: `escola_db`
--
CREATE DATABASE IF NOT EXISTS `escola_db` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `escola_db`;
-- --------------------------------------------------------

--
-- Estrutura para tabela `movimentacao`
--

CREATE TABLE `movimentacao` (
  `movimentacaoID` int(11) NOT NULL,
  `tipo` int(11) NOT NULL,
  `data` date NOT NULL,
  `usuario_usuarioID` int(11) NOT NULL,
  `produtos_produtosID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Despejando dados para a tabela `movimentacao`
--

INSERT INTO `movimentacao` (`movimentacaoID`, `tipo`, `data`, `usuario_usuarioID`, `produtos_produtosID`) VALUES
(6, 0, '2025-10-10', 1, 10),
(7, 1, '2025-10-10', 1, 10),
(8, 0, '2025-10-10', 1, 10),
(11, 1, '2020-05-06', 1, 10),
(12, 0, '2020-05-06', 1, 10),
(13, 1, '2020-05-06', 1, 10),
(14, 0, '2020-05-06', 1, 10),
(19, 1, '2025-09-05', 1, 10),
(20, 0, '2025-09-05', 1, 10),
(21, 1, '2025-09-05', 1, 10),
(22, 0, '2025-09-05', 1, 10),
(23, 0, '2025-09-05', 1, 10),
(24, 1, '2025-10-12', 1, 13),
(25, 0, '2025-10-12', 1, 13),
(26, 0, '2025-10-12', 1, 13),
(27, 0, '2025-10-12', 1, 13),
(28, 1, '2025-10-13', 2, 16),
(29, 1, '2025-10-13', 2, 13),
(30, 0, '2025-10-13', 2, 13);

-- --------------------------------------------------------

--
-- Estrutura para tabela `produtos`
--

CREATE TABLE `produtos` (
  `produtosID` int(11) NOT NULL,
  `nome` varchar(60) NOT NULL,
  `quantidade` int(11) DEFAULT NULL,
  `estoqueMin` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Despejando dados para a tabela `produtos`
--

INSERT INTO `produtos` (`produtosID`, `nome`, `quantidade`, `estoqueMin`) VALUES
(10, 'Lapis de cor', 10, 13),
(11, 'Tesoura', 35, 2),
(13, 'Caneta preta', 8, 9),
(14, 'Caneta azul', 50, 10),
(16, 'Calculadora', 170, 3);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuario`
--

CREATE TABLE `usuario` (
  `usuarioID` int(11) NOT NULL,
  `nome` varchar(60) NOT NULL,
  `email` varchar(255) NOT NULL,
  `senha` varchar(45) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Despejando dados para a tabela `usuario`
--

INSERT INTO `usuario` (`usuarioID`, `nome`, `email`, `senha`) VALUES
(1, 'Hiago', 'hiago@hiago', 'hiago'),
(2, 'João', 'joao@joao', 'joao'),
(3, 'Fernando', 'fernando@fernando', 'fernando');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `movimentacao`
--
ALTER TABLE `movimentacao`
  ADD PRIMARY KEY (`movimentacaoID`,`usuario_usuarioID`,`produtos_produtosID`),
  ADD KEY `fk_movimentacao_usuario1_idx` (`usuario_usuarioID`),
  ADD KEY `fk_movimentacao_produtos1_idx` (`produtos_produtosID`);

--
-- Índices de tabela `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`produtosID`);

--
-- Índices de tabela `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`usuarioID`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `movimentacao`
--
ALTER TABLE `movimentacao`
  MODIFY `movimentacaoID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de tabela `produtos`
--
ALTER TABLE `produtos`
  MODIFY `produtosID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de tabela `usuario`
--
ALTER TABLE `usuario`
  MODIFY `usuarioID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `movimentacao`
--
ALTER TABLE `movimentacao`
  ADD CONSTRAINT `fk_movimentacao_produtos1` FOREIGN KEY (`produtos_produtosID`) REFERENCES `produtos` (`produtosID`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_movimentacao_usuario1` FOREIGN KEY (`usuario_usuarioID`) REFERENCES `usuario` (`usuarioID`) ON DELETE NO ACTION ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
