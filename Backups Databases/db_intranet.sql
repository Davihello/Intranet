-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 23-Dez-2026 às 14:49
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
(7, 'Atualizações', 'Agora você pode adicionar quantos aviso quiser, e alem de adicionar e remover ramais!! na aba DEV -> gerenciamento de ramais', 1, '2026-12-21 18:20:26');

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
(1, 'Acesso Pacientes (Portaria)', '9451'),
(2, 'Agendamento', '9432'),
(3, 'Almoxarifado - Estoque', '9363'),
(4, 'Almoxarifado/Farmácia - Coordenação', '9332'),
(5, 'Ambulatório (Consultório 5)', '9476'),
(6, 'Assistente Social', '9439'),
(7, 'Bombeiros', '9335'),
(8, 'CAF - Centro de Abastecimento Farmacêutico', '9463'),
(9, 'CCIH', '9353'),
(10, 'Centro Cirúrgico', '9401'),
(11, 'Centro Cirúrgico (Posto Enfermagem)', '9400'),
(12, 'Centro Cirúrgico (Vestiário)', '9407'),
(13, 'Recepção Fisioterapia', '9480'),
(14, 'Centro de Pesquisa Clínica', '5188'),
(15, 'CME', '9490 / 9491'),
(16, 'Compras - Supervisora', '9472'),
(17, 'CEP - Comitê de Ética em Pesquisa', '9449'),
(18, 'Coordenação Administrativa', '9382'),
(19, 'Coordenação - Ambulatório', '9383'),
(20, 'Coordenação Médica Pediátrica', '9373'),
(21, 'Coordenação - 2 Andar (Enfermagem e Médica)', '9443'),
(22, 'Coordenação - 3 Andar (Enfermagem)', '9474'),
(23, 'Diretoria Epilepsia (Rejane Couto)', '9340'),
(24, 'Diretoria Clínica (Paulo José)', '9455'),
(25, 'Diretoria Executiva - Secretária', '9371'),
(26, 'Direção Terapia Intensiva', '9358'),
(27, 'Diretor Geral', '9371'),
(28, 'Diretoria Médica Neurocirurgia - Secretária (Nonata Brandão)', '9380'),
(29, 'Diretoria Médica - Paulo Niemeyer', '9379'),
(30, 'Diretoria Técnica', '9429'),
(31, 'Diretoria UTI – Secretária', '9352'),
(32, 'Engenharia Clínica', '9392'),
(33, 'Enfermagem - Supervisão', '9373'),
(34, 'Enfermaria Pediátrica', '9482'),
(35, 'Enfermaria Adulto 3 Andar', '9483'),
(36, 'Enfermaria Adulto 4 Andar', '9484'),
(37, 'Enfermaria Adulto 5 Andar', '9485'),
(38, 'Entrega de Exames', '9430'),
(39, 'Epilepsia – Posto de Enfermagem', '9348'),
(40, 'Epilepsia – Recepção', '9346'),
(41, 'Estacionamento - Rua do Resende', '9445'),
(42, 'Farmácia Central', '9356 / 9316'),
(43, 'Farmácia Satélite – C.C', '9361'),
(44, 'Farmácia Satélite UTI Ped - Neo', '9368'),
(45, 'Farmácia Satélite – 1º andar', '9475'),
(46, 'Farmácia Satélite – 2º andar', '9359'),
(47, 'Farmácia Satélite – 3º andar', '9360'),
(48, 'Faturamento - Supervisão', '9387'),
(49, 'Faturamento - SAME', '9394'),
(50, 'Fisioterapia – Plantonista', '9342'),
(51, 'Fisioterapia - Gestão', '9433'),
(52, 'Fonoaudiologia', '9423'),
(53, 'GammaKnife - Sala dos Médicos', '9477'),
(54, 'Gamma Knife - Recepção', '9478'),
(55, 'Gerência Assistencial - Secretária', '9388'),
(56, 'Gerência Administrativa', '9381'),
(57, 'Gerência Assistencial', '9389'),
(58, 'Gestão de Pessoas - RH', '9367'),
(59, 'Hemodinâmica – Laudos', '9347'),
(60, 'Histo Técnica', '9304'),
(61, 'Hemodinâmica – Posto de Enfermagem', '9422'),
(62, 'Hotelaria / SHL – Gestão (Joelma)', '9446'),
(63, 'Hotelaria - Rouparia - Plantonista (3º Andar)', '9450'),
(64, 'Imagem – Gestão (Diego Loureiro)', '9341'),
(65, 'Informações', '9454'),
(66, 'Imagem - Sala de Laudos', '9457'),
(67, 'NIR internação', '9307'),
(68, 'Internação – NIR - Gestão (Alessandra)', '9336'),
(69, 'Internação - NIR - Coordenação', '9342'),
(70, 'Jurídico', '5183'),
(71, 'Laboratório Análise Clínica', '9377'),
(72, 'Logística - OPME (Consignados - Coordenação)', '9365'),
(73, 'Manutenção - Administrativo', '9320'),
(74, 'Manutenção', '9355'),
(75, 'NEP (Roberta Carvalho)', '9431'),
(76, 'Neuropatologia/Genética Molecular - Recepção', '9408 / 9303'),
(77, 'Nutrição', '9464'),
(78, 'Odontologia', '9300'),
(79, 'Ouvidoria', '9338'),
(80, 'Patrimônio', '9364'),
(81, 'Pesquisa - Gestão (Prof. Vivaldo Moura)', '9393'),
(82, 'Pesquisa Clínica', '9456'),
(83, 'Qualidade', '9411'),
(84, 'Qualidade - Gestão (Andréa Rodrigues)', '9354'),
(85, 'Raio X', '9343'),
(86, 'Radiologia - Ramal Móvel', '9349'),
(87, 'Recepção – Washington Luiz', '9442'),
(88, 'Recepção Exames/Ambulatório', '9350'),
(89, 'Recepção de Acesso Ambulatório', '9351'),
(90, 'Recepção Térreo Anexo', '9488 / 9489'),
(91, 'Recepção UTI 3 Andar', '9409'),
(92, 'Ressonância Magnética – Térreo', '9447'),
(93, 'Sala Multi Profissionais', '9468'),
(94, 'SESMT – Medicina do Trabalho', '9417'),
(95, 'SESMT - Segurança do Trabalho - Gestão', '9461'),
(96, 'Supervisão de Enfermagem', '9301'),
(97, 'Telefonista', '9330'),
(98, 'TI - Tecnologia da Informação', '9333'),
(99, 'Terapia Ocupacional', '9337'),
(100, 'Tomografia', '9344'),
(101, 'Tomografia (Posto de Enfermagem)', '9345'),
(102, 'UPO - Posto de Enfermagem', '9395'),
(103, 'UTI Pediátrica - Neonatal', '9481 / 9486'),
(104, 'UTI Adulto – 2º andar', '9413'),
(105, 'UTI Adulto – 3º andar', '9412 / 9331');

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
(10, 'wallace.silva', '$2y$10$.Vt9vUR5VmAmSq1nGo3Pvue4bpqQPN.vLxE0RpLG0J6DwPbE51.ri', 1, 'admin');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `db_ramais`
--
ALTER TABLE `db_ramais`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT de tabela `db_sliders`
--
ALTER TABLE `db_sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `db_usuarios`
--
ALTER TABLE `db_usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
