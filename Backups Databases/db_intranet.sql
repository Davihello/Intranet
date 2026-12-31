-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 31-Dez-2026 às 22:38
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
(8, 'Olá..', 'feliiiz ano novo', 1, '2026-12-29 15:05:47'),
(9, 'SEJA BEM VINDO A NOVA INTRANET', 'Feliz Ano Novo!\r\n\r\nCom o ano novo vêm novas conexões, e é com esse propósito que a equipe de T.I. do Instituto Estadual do Cérebro Paulo Niemeyer tem o prazer de inaugurar a nossa nova intranet!\r\n\r\nTotalmente renovada e com a cara do Instituto, ela foi pensada para aproximar ainda mais os setores, agilizar o nosso dia a dia e centralizar informações importantes em um só lugar.\r\n\r\nDesejamos um 2027 de muita saúde, sucesso e excelentes conexões para todos!\r\n\r\nEquipe de T.I. – IECPN', 0, '2026-12-31 18:35:17'),
(10, 'Nova intranet', 'Feliz Ano Novo!\r\n\r\nCom o ano novo vêm novas conexões, e é com esse propósito que a equipe de T.I. do Instituto Estadual do Cérebro Paulo Niemeyer tem o prazer de inaugurar a nossa nova intranet!\r\n\r\nTotalmente renovada e com a cara do Instituto, ela foi pensada para aproximar ainda mais os setores, agilizar o nosso dia a dia e centralizar informações importantes em um só lugar.\r\n\r\nDesejamos um 2027 de muita saúde, sucesso e excelentes conexões para todos!\r\n\r\nEquipe de T.I. – IECPN', 1, '2026-12-31 18:36:39');

-- --------------------------------------------------------

--
-- Estrutura da tabela `db_emails`
--

CREATE TABLE `db_emails` (
  `id` int(11) NOT NULL,
  `setor` varchar(150) NOT NULL,
  `responsavel` varchar(150) NOT NULL DEFAULT '',
  `email` varchar(180) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `db_emails`
--

INSERT INTO `db_emails` (`id`, `setor`, `responsavel`, `email`, `criado_em`) VALUES
(1, 'Tecnologia da Informação', 'David de Oliveira Sousa', 'ti.operacional04@fcpn.med.br', '2026-12-31 19:05:58');

-- --------------------------------------------------------

--
-- Estrutura da tabela `db_logs`
--

CREATE TABLE `db_logs` (
  `id` int(11) NOT NULL,
  `usuario` varchar(100) NOT NULL,
  `modulo` varchar(60) NOT NULL,
  `acao` varchar(30) NOT NULL,
  `descricao` varchar(255) NOT NULL,
  `data_hora` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `db_logs`
--

INSERT INTO `db_logs` (`id`, `usuario`, `modulo`, `acao`, `descricao`, `data_hora`) VALUES
(1, 'david.sousa', 'Slider', 'adicionou', 'adicionou um slide', '2026-12-31 18:12:25'),
(2, 'david.sousa', 'Ramais', 'adicionou', 'cadastrou o ramal 123 (dvd)', '2026-12-31 18:14:07'),
(3, 'david.sousa', 'Ramais', 'excluiu', 'excluiu o ramal ID #215', '2026-12-31 18:14:24'),
(4, 'david.sousa', 'Slider', 'excluiu', 'removeu um slide', '2026-12-31 18:28:02'),
(5, 'david.sousa', 'Comunicado', 'desativou', 'desativou o comunicado ID: 9', '2026-12-31 18:36:21'),
(6, 'david.sousa', 'Comunicado', 'adicionou', 'publicou o comunicado: Nova intranet', '2026-12-31 18:36:39');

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
-- Estrutura da tabela `db_tutoriais`
--

CREATE TABLE `db_tutoriais` (
  `id` int(11) NOT NULL,
  `categoria_id` int(11) NOT NULL,
  `titulo` varchar(180) NOT NULL,
  `subtitulo` varchar(255) DEFAULT '',
  `url_acao` varchar(255) DEFAULT '',
  `texto_acao` varchar(80) DEFAULT 'Abrir em Nova Guia',
  `info_video` varchar(120) DEFAULT '',
  `suporte_texto` varchar(180) DEFAULT 'Suporte de TI - Ramal: 79333',
  `ordem` int(11) NOT NULL DEFAULT 0,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `db_tutoriais`
--

INSERT INTO `db_tutoriais` (`id`, `categoria_id`, `titulo`, `subtitulo`, `url_acao`, `texto_acao`, `info_video`, `suporte_texto`, `ordem`, `criado_em`) VALUES
(1, 1, 'Tutorial de cadastro no GLPI', 'Passo a passo para se cadastrar', 'https://glpi.fcpn.med.br/index.php?redirect=%2Ffront%2Fcentral.php%3F&noAUTO=1', 'Abrir em Nova Guia', '', 'Suporte de TI - Ramal: 97333', 0, '2026-12-31 17:53:11'),
(2, 5, 'Como instalar a impressora', 'Passo a Passo para instalar a impressora', '\\\\172.16.3.24', 'Acesse no explorador de arquivo', '', 'Suporte de TI - Ramal: 79333', 0, '2026-12-31 17:57:14'),
(3, 2, 'Korus', 'Como acessar os exames', '', 'Abrir em Nova Guia', '', 'Suporte de TI - Ramal: 7933', 0, '2026-12-31 21:31:13');

-- --------------------------------------------------------

--
-- Estrutura da tabela `db_tutoriais_categorias`
--

CREATE TABLE `db_tutoriais_categorias` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `ordem` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `db_tutoriais_categorias`
--

INSERT INTO `db_tutoriais_categorias` (`id`, `nome`, `slug`, `ordem`) VALUES
(1, 'GLPI & Chamados', 'glpi-chamados', 1),
(2, 'Sistemas Clínicos', 'sistemas-clinicos', 2),
(3, 'Redes & Wi-Fi', 'redes-wifi', 3),
(4, 'E-mail & Acessos', 'email-acessos', 4),
(5, 'Impressoras & Equipamentos', 'impressoras-equipamentos', 5);

-- --------------------------------------------------------

--
-- Estrutura da tabela `db_tutoriais_passos`
--

CREATE TABLE `db_tutoriais_passos` (
  `id` int(11) NOT NULL,
  `tutorial_id` int(11) NOT NULL,
  `numero_passo` int(11) NOT NULL DEFAULT 1,
  `titulo` varchar(180) NOT NULL,
  `descricao` text NOT NULL,
  `topicos` text DEFAULT NULL,
  `alerta` varchar(255) DEFAULT '',
  `imagem` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `db_tutoriais_passos`
--

INSERT INTO `db_tutoriais_passos` (`id`, `tutorial_id`, `numero_passo`, `titulo`, `descricao`, `topicos`, `alerta`, `imagem`) VALUES
(1, 1, 1, 'Criar um novo login', 'Será aberta esta página: Clique em solicitar Cadastro', 'Use seu CPF', 'Use seu e-mail institucional', 'passo_340f698bcc6a3c65.png'),
(2, 2, 1, 'Acessando o servidor', 'Selecione sua impressora', 'Acesso restrito a T.I', 'peça ajuda a TI', 'passo_9f5d0d9564eb26b5.png'),
(4, 3, 1, 'Olá. teste 1', 'teste 1111111', 'use seu login', 'VERIFIQUE O LOGIN', 'passo_d11d5561b2e29339.png');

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
(12, 'arley.viana', '$2y$10$ZtotGc.1wkbedNzn767Zze3PHXuyrkfITp6y2ONdxMNP86f4yHU8q', 0, 'admin'),
(13, 'joao.carlos', '$2y$10$vw0YNF4NBCxXRk8kjaus.u3f6zyRueOjInKv13vSv/Fih/zapuwM.', 0, 'admin'),
(14, 'wesley.boaes', '$2y$10$SUHAfW3bw58WkF3IFV4fUuIJrN4ZInIa6VcpO9SLXzcl5FMurz6ke', 0, 'admin');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `db_comunicados`
--
ALTER TABLE `db_comunicados`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `db_emails`
--
ALTER TABLE `db_emails`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `db_logs`
--
ALTER TABLE `db_logs`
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
-- Índices para tabela `db_tutoriais`
--
ALTER TABLE `db_tutoriais`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tut_cat` (`categoria_id`);

--
-- Índices para tabela `db_tutoriais_categorias`
--
ALTER TABLE `db_tutoriais_categorias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Índices para tabela `db_tutoriais_passos`
--
ALTER TABLE `db_tutoriais_passos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_passo_tut` (`tutorial_id`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `db_emails`
--
ALTER TABLE `db_emails`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `db_logs`
--
ALTER TABLE `db_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `db_ramais`
--
ALTER TABLE `db_ramais`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=216;

--
-- AUTO_INCREMENT de tabela `db_sliders`
--
ALTER TABLE `db_sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `db_tutoriais`
--
ALTER TABLE `db_tutoriais`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `db_tutoriais_categorias`
--
ALTER TABLE `db_tutoriais_categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `db_tutoriais_passos`
--
ALTER TABLE `db_tutoriais_passos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `db_usuarios`
--
ALTER TABLE `db_usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `db_tutoriais`
--
ALTER TABLE `db_tutoriais`
  ADD CONSTRAINT `fk_tut_cat` FOREIGN KEY (`categoria_id`) REFERENCES `db_tutoriais_categorias` (`id`) ON DELETE CASCADE;

--
-- Limitadores para a tabela `db_tutoriais_passos`
--
ALTER TABLE `db_tutoriais_passos`
  ADD CONSTRAINT `fk_passo_tut` FOREIGN KEY (`tutorial_id`) REFERENCES `db_tutoriais` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
