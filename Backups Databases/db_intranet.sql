-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 29-Dez-2026 às 21:43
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
-- Banco de dados: `db_intranet`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `db_comunicados`
--

CREATE TABLE `db_comunicados` (
  `id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `mensagem` text NOT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `data_criacao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `db_comunicados`
--

INSERT INTO `db_comunicados` (`id`, `titulo`, `mensagem`, `ativo`, `data_criacao`) VALUES
(1, 'Olá..', 'Bem vindo a nova Intranet', 0, '2026-12-21 12:38:58'),
(2, 'Olá. teste 1', 'Testando primeiro comunicado', 0, '2026-12-21 12:49:10'),
(3, 'NOVOOO TESTEEEEEE', 'TUDO BEMMM', 0, '2026-12-21 13:03:37'),
(4, 'Olá. teste 1', 'VAMOO PRA CIMA', 0, '2026-12-21 13:03:46'),
(5, 'arleeey', 'gostosoooooo', 0, '2026-12-21 13:09:21'),
(6, 'Olá. Mestre wallace', 'Se você está lendo isso, quer dizer que o centro de notificação deu certo hih', 1, '2026-12-21 18:19:31'),
(7, 'Atualizações', 'Agora você pode adicionar quantos aviso quiser, e alem de adicionar e remover ramais!! na aba DEV -> gerenciamento de ramais', 1, '2026-12-21 18:20:26'),
(8, 'Olá..', 'feliiiz ano novo', 1, '2026-12-29 15:05:47');

-- --------------------------------------------------------

--
-- Estrutura da tabela `db_ramais`
--

CREATE TABLE `db_ramais` (
  `id` int(11) NOT NULL,
  `setor` varchar(150) NOT NULL,
  `ramal` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `db_ramais`
--

INSERT INTO `db_ramais` (`id`, `setor`, `ramal`) VALUES
(107, 'Agendamento', '79303'),
(108, 'Almoxarifado - Coordenação', '79332'),
(109, 'Almoxarifado - Estoque', '79363'),
(110, 'Ambulatório - Consultório 6', '79305'),
(111, 'Bombeiros', '79335'),
(112, 'Brinquedoteca', '71605'),
(113, 'CAF - Centro de Abastecimento Farmacêutico', '79308'),
(114, 'CCIH - Comissão de Controle de Infecção Hospitalar', '79310'),
(115, 'Centro Cirúrgico', '79313'),
(116, 'CEP - Comitê de Ética em Pesquisa', '79311'),
(117, 'CME - Centro de Materiais Esterelizados', '79312'),
(118, 'Compras', '79316'),
(119, 'Contabilidade / Contratos', '91584'),
(120, 'Coordenação Administrativa', '79382'),
(121, 'Coordenação de Enfermagem Adulto  - 3º andar', '79318'),
(122, 'Coordenação Médica Pediátrica', '79373'),
(123, 'Cordenação de Enfermagem Ambulatório', '79383'),
(124, 'Cozinha', '71585'),
(125, 'CPC - Centro de Pesquisa Clínica', '71588'),
(126, 'Direção Administrativa - Cristina Mansur', '79381'),
(127, 'Direção Clínica - Paulo José', '79321'),
(128, 'Direção Epilepsia', '79340'),
(129, 'Direção Geral - André Gil', '71609'),
(130, 'Direção Geral - Recepção', '79371'),
(131, 'Direção Médica - Paulo Niemeyer', '71608'),
(132, 'Direção Médica Neurocirurgia - Carinna', '79380'),
(133, 'Direção Técnica', '79323'),
(134, 'Direção Terapia Intensiva', '79325'),
(135, 'Direção UTI', '79314'),
(136, 'Enfermaria Adulto 3º andar', '79327'),
(137, 'Enfermaria Adulto 4º andar', '79328'),
(138, 'Enfermaria Adulto 5º andar', '79329'),
(139, 'Enfermaria Pediátrica 2º andar', '79334'),
(140, 'Engenharia Clínica', '79392'),
(141, 'Entrega de Exames', '79339'),
(142, 'Epilepsia - Posto de Enfermagem', '79348'),
(143, 'Epilepsia - Recepção', '79346'),
(144, 'Estacionamento', '79362'),
(145, 'Farmácia Central', '79366'),
(146, 'Farmácia Central 2', '71600'),
(147, 'Farmácia Central UTI PED', '79368'),
(148, 'Farmácia Satélite 2ª andar', '79359'),
(149, 'Farmácia Satélite 3ª andar', '79360'),
(150, 'Farmácia Satélite - Centro Cirúrgico', '79361'),
(151, 'Faturamento', '79387'),
(152, 'Financeiro', '71596'),
(153, 'Fisioterapia', '79326'),
(154, 'Fisioterapia Recepção', '79342'),
(155, 'Gamma Knife - Recepção', '79376'),
(156, 'Gamma Knife - Sala Técnica', '79378'),
(157, 'Genética Molecular', '79324'),
(158, 'Gerência Assistencial - Administrativo', '79388'),
(159, 'Gerência Assistencial - Ana Guimarães', '79389'),
(160, 'Gerente de Suprimentos - Maiara', '79309'),
(161, 'Hemodinâmica - Posto de enfermagem', '79384'),
(162, 'Hemodinâmica - Sala de laudos', '79347'),
(163, 'Histo-Técnica', '79304'),
(164, 'Hotelaria', '79386'),
(165, 'Humanização', '71604'),
(166, 'Imagem', '79341'),
(167, 'Imagem - Posto de Enfermagem', '79345'),
(168, 'Imagem - Sala de Laudos', '71611'),
(169, 'Imagem - Sala de Laudos 2', '79390'),
(170, 'Informações', '79391'),
(171, 'Jurídico', '71583'),
(172, 'Laboratório de Análises Clínicas', '79377'),
(173, 'Manutenção - Administrativo', '79320'),
(174, 'Manutenção - Engenheiros', '79398'),
(175, 'NEP - Núcleo de Educação Permanente', '79399'),
(176, 'Neuropatologia', '79315'),
(177, 'Neuropatologia - Dra Leila', '71606'),
(178, 'NIR', '79396'),
(179, 'NIR - Gestão', '79336'),
(180, 'NIR Internação', '79322'),
(181, 'Nutrição', '79317'),
(182, 'Odontologia', '71607'),
(183, 'OPME', '79365'),
(184, 'Ouvidoria', '79338'),
(185, 'Patrimônio', '79364'),
(186, 'Pesquisa - Professor Vivaldo', '79393'),
(187, 'Pesquisa - Secretária Vivaldo', '71593'),
(188, 'Pesquisa Clínica', '79379'),
(189, 'Qualidade', '79306'),
(190, 'Qualidade Gestão - Andrea Rodrigues', '79397'),
(191, 'Raio X', '79343'),
(192, 'Recepção Acesso Pacientes', '79302'),
(193, 'Recepção Central - Rua do Resende', '79350'),
(194, 'Recepção Entrada de Funcionários - Washington Luís', '79319'),
(195, 'Recepção Prédio Anexo', '79400'),
(196, 'Recepção UTI 3º andar', '71610'),
(197, 'Recursos Humanos', '79367'),
(198, 'Ressonância Magnética Térreo', '71587'),
(199, 'Rouparia Plantonista - 3º andar', '79385'),
(200, 'RPA', '79349'),
(201, 'Sala Multi Profissionais', '79375'),
(202, 'SAME', '79394'),
(203, 'SESMT', '79374'),
(204, 'Supervisão de Enfermagem', '79301'),
(205, 'Tecnologia da Informação', '79333'),
(206, 'Telefonia', '79300'),
(207, 'Telefonia 2', '79330'),
(208, 'Terapia Ocupacional', '79337'),
(209, 'Tomografia', '79344'),
(210, 'UPO - Posto de Enfermagem', '79395'),
(211, 'UTI Adulto 2º andar', '79372'),
(212, 'UTI Adulto 3º andar', '79331'),
(213, 'UTI Pediátrica', '91591'),
(214, 'UTI Pediátrica Recepção', '79307');

-- --------------------------------------------------------

--
-- Estrutura da tabela `db_sliders`
--

CREATE TABLE `db_sliders` (
  `id` int(11) NOT NULL,
  `imagem` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `db_sliders`
--

INSERT INTO `db_sliders` (`id`, `imagem`) VALUES
(3, '6ef34c65bc532a57b55e502be1cefb69.jpg'),
(4, '7071c6be6a155f5552bff3066923310f.jpeg'),
(5, '7b0e8c5fb7f908ff4a9d2fd3d95c1de6.jpeg'),
(6, 'a4f60608f6aa6fc73081dd06abd7fd9c.jpeg'),
(7, 'e3216d2ef89e26073b770ccb58666609.jpeg'),
(8, 'e393ca15021911f8d6c264bea0099461.jpg'),
(9, 'e98f54fa332cfd1421bf7a3e64737d56.jpg');

-- --------------------------------------------------------

--
-- Estrutura da tabela `db_usuarios`
--

CREATE TABLE `db_usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(20) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `esta_logado` tinyint(1) NOT NULL,
  `perfil` enum('admin','usuario') NOT NULL DEFAULT 'usuario'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `db_usuarios`
--

INSERT INTO `db_usuarios` (`id`, `usuario`, `senha`, `esta_logado`, `perfil`) VALUES
(1, 'david.sousa', 'iec@123', 1, 'admin'),
(10, 'wallace.silva', '$2y$10$.Vt9vUR5VmAmSq1nGo3Pvue4bpqQPN.vLxE0RpLG0J6DwPbE51.ri', 1, 'admin'),
(11, 'bruna.sabrina', '$2y$10$9v0uoN78Sf.cfDn5KXBpNOCLEZfkcbzuD2gRWRa70czJQG/hvlVyC', 1, 'admin'),
(12, 'arley.viana', '$2y$10$ZtotGc.1wkbedNzn767Zze3PHXuyrkfITp6y2ONdxMNP86f4yHU8q', 0, 'admin');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `db_comunicados`
--
ALTER TABLE `db_comunicados`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `db_ramais`
--
ALTER TABLE `db_ramais`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `db_sliders`
--
ALTER TABLE `db_sliders`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `db_usuarios`
--
ALTER TABLE `db_usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `db_comunicados`
--
ALTER TABLE `db_comunicados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `db_ramais`
--
ALTER TABLE `db_ramais`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=215;

--
-- AUTO_INCREMENT de tabela `db_sliders`
--
ALTER TABLE `db_sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `db_usuarios`
--
ALTER TABLE `db_usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
