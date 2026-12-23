-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 23-Dez-2026 às 14:45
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
-- Banco de dados: `chamados_externos`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `avisos`
--

CREATE TABLE `avisos` (
  `id` int(11) NOT NULL,
  `nivel` enum('aviso','importante') NOT NULL DEFAULT 'aviso',
  `mensagem` text NOT NULL,
  `inicio` date NOT NULL,
  `fim` date DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `criado_por` varchar(50) DEFAULT NULL,
  `criado_em` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `avisos`
--

INSERT INTO `avisos` (`id`, `nivel`, `mensagem`, `inicio`, `fim`, `ativo`, `criado_por`, `criado_em`) VALUES
(2, 'aviso', 'Agradecimento a toda a equipe de TI pela dedicação e contribuição no desenvolvimento deste sistema. Estamos de parabéns!', '2026-12-21', NULL, 1, 'adm.sistema', '2026-12-21 08:19:09'),
(3, 'aviso', 'A equipe de TI do IECPN é nota 10, parabéns!', '2026-12-22', NULL, 1, 'bruna.sabrina', '2026-12-22 06:56:21');

-- --------------------------------------------------------

--
-- Estrutura da tabela `avisos_lidos`
--

CREATE TABLE `avisos_lidos` (
  `aviso_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `lido_em` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `chamados`
--

CREATE TABLE `chamados` (
  `id` int(11) NOT NULL,
  `fornecedor_id` int(11) NOT NULL,
  `protocolo` varchar(60) DEFAULT NULL,
  `solicitacao` text NOT NULL,
  `status` enum('aberto','andamento','resolvido','cancelado') NOT NULL DEFAULT 'aberto',
  `data_abertura` date NOT NULL,
  `data_resolucao` date DEFAULT NULL,
  `observacao` text DEFAULT NULL,
  `resolucao` text DEFAULT NULL,
  `criado_por` varchar(50) DEFAULT NULL,
  `criado_em` datetime DEFAULT current_timestamp(),
  `atualizado_em` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `chamados`
--

INSERT INTO `chamados` (`id`, `fornecedor_id`, `protocolo`, `solicitacao`, `status`, `data_abertura`, `data_resolucao`, `observacao`, `resolucao`, `criado_por`, `criado_em`, `atualizado_em`) VALUES
(1, 9, NULL, 'Solicito conserto para uma impressora HP 408:\r\n\r\nPatrimônio: 4050\r\nProblema: Erro no difusor.', 'resolvido', '2026-11-27', '2026-12-09', NULL, NULL, 'bruna.sabrina', '2026-11-30 10:01:24', '2026-12-09 13:08:28'),
(2, 9, NULL, 'Solicito conserto para uma impressora HP 432:\r\n\r\nPatrimônio: 1686\r\nProblema: Impressora com obstrução e papel.', 'resolvido', '2026-11-27', '2026-12-09', NULL, NULL, 'bruna.sabrina', '2026-11-30 10:01:50', '2026-12-09 13:08:37'),
(3, 9, NULL, 'Solicito conserto para a impressora WordkForce WF-C5810 da Qualidade:\r\n\r\nPatrimônio: 3922\r\nProblema: Impressões saindo manchadas e com listras na página.', 'resolvido', '2026-11-27', '2026-12-10', NULL, NULL, 'bruna.sabrina', '2026-11-30 10:02:05', '2026-12-10 15:33:31'),
(4, 7, 'OS-2026-001880', 'Sistema MV bloqueando o agendamento de exame de Imagem em dias específicos, para o ano de 2027. \r\nJá verificado com o setor NIR e não houve nenhum bloqueio ou fechamento da agenda. \r\n\r\n589 - RM coluna lombo-sacra: Agenda bloqueada para marcações domingos e terças. \r\n590 - RM coluna torácica:  Agenda bloqueada para marcações segundas, quartas, e sábados.', 'resolvido', '2026-10-13', '2026-12-04', NULL, NULL, 'bruna.sabrina', '2026-11-30 10:05:27', '2026-12-04 10:46:01'),
(5, 7, 'OS-2026-001973', 'Cadastro de Setores', 'resolvido', '2026-11-13', '2026-12-04', NULL, NULL, 'bruna.sabrina', '2026-11-30 10:06:41', '2026-12-04 10:04:47'),
(6, 9, NULL, 'Solicito conserto para uma impressora ZEBRA:\r\n\r\nPatrimônio: 1644\r\nProblema: Impressora imprimindo sem parar.', 'resolvido', '2026-11-30', '2026-12-10', NULL, NULL, 'bruna.sabrina', '2026-12-01 10:36:31', '2026-12-10 15:33:33'),
(7, 9, NULL, 'Solicito conserto para uma impressora HP 408:\r\n\r\nPatrimônio: 1535\r\nProblema: Impressora fazendo barulho ao imprimir.', 'resolvido', '2026-12-02', '2026-12-09', NULL, NULL, 'bruna.sabrina', '2026-12-02 14:25:41', '2026-12-09 13:08:03'),
(8, 9, NULL, 'Solicito conserto para a impressora EPSON L5590 da sede:\r\n\r\nPatrimônio: 1675\r\nProblema: O vidro da sala quebrou com a chuva e acabou molhando a impressora.', 'resolvido', '2026-12-04', '2026-12-10', NULL, NULL, 'bruna.sabrina', '2026-12-04 09:54:58', '2026-12-10 07:53:57'),
(9, 9, NULL, 'Solicito conserto para uma impressora HP 408:\r\n\r\nPatrimônio: 1698\r\nProblema: Não imprime. Mensagem dizendo que não tem papel na bandeja.', 'resolvido', '2026-12-04', '2026-12-10', NULL, NULL, 'bruna.sabrina', '2026-12-04 10:02:54', '2026-12-10 07:53:58'),
(10, 7, 'OS-2026-002067', 'Solicito a alteração no cabeçalho do documento RECEITUÁRIO D CONTROLE ESPECIAL à pedido do Dr Paulo Niemeyer.\r\n\r\nTítulo:  Instituto do Cerebro Paulo Niemeyer\r\nEndereço (apenas): Rua do Resende, 156 - Centro/Rio de Janeiro\r\n                                    CEP: 20231-092\r\nTel: (21) 3812-4105', 'resolvido', '2026-12-07', '2026-12-09', NULL, NULL, 'bruna.sabrina', '2026-12-07 11:11:27', '2026-12-09 06:57:43'),
(11, 10, 'SSD-447669', 'Boa tarde,\r\n\r\nSolicito a verificação da máscara de laudos para o exame de Tomografia de Tórax, pois ela não consta mais no sistema.', 'resolvido', '2026-12-07', '2026-12-08', NULL, NULL, 'bruna.sabrina', '2026-12-07 15:02:25', '2026-12-08 09:50:56'),
(12, 7, 'OS-2026-002241', 'Solicito a inclusão do texto abaixo para orientações que são impressas junto com os agendamentos de exames de Ressonância Magnética SEM SEDAÇÃO.', 'resolvido', '2026-12-09', '2026-12-15', NULL, 'Concluído.', 'bruna.sabrina', '2026-12-09 13:00:12', '2026-12-15 11:29:29'),
(13, 7, 'OS-2026-002240', 'Solicito a inclusão do texto abaixo para orientações que são impressas junto com os agendamentos de exames de Ressonância Magnética COM SEDAÇÃO.', 'resolvido', '2026-12-09', '2026-12-15', NULL, 'Concluído.', 'bruna.sabrina', '2026-12-09 13:00:25', '2026-12-15 11:29:16'),
(14, 9, NULL, 'Solicito conserto para a impressora ZEBRA ZD220 da Recepção Anexo:\r\n\r\nPatrimônio: 1647\r\nProblema: A impressora está manchando as etiquetas.', 'resolvido', '2026-12-09', '2026-12-10', NULL, NULL, 'bruna.sabrina', '2026-12-09 14:09:07', '2026-12-10 15:35:14'),
(15, 7, 'OS-2026-002363', 'Solicito, por gentileza, a verificação das configurações do Sistema MV referentes ao cadastro e à utilização do Nome Social dos pacientes.', 'andamento', '2026-12-11', NULL, NULL, NULL, 'bruna.sabrina', '2026-12-11 14:25:18', '2026-12-15 15:31:00'),
(16, 7, 'OS-2026-002395', 'Solicito à equipe de Sistemas/TI a criação de uma aba (ou pasta) específica na seção de Acesso a Documentos do Sistema MV, destinada ao registro, anexação e visualização da Descrição do Risco Cirúrgico, assim como temos a pasta de laudos, pareceres e receitas médicas', 'andamento', '2026-12-15', NULL, NULL, NULL, 'bruna.sabrina', '2026-12-15 14:30:45', '2026-12-18 12:51:07'),
(17, 10, 'SSD-448635', 'O exame abaixo não está aparecendo do KORUS:\r\n\r\nPaciente:  ANA CLARA MARROCOS CANDIDO BRITO\r\nData: 14/12/2026\r\nExame: RESSONÂNCIA MAGNÉTICA', 'resolvido', '2026-12-15', '2026-12-16', NULL, 'Concluído.', 'bruna.sabrina', '2026-12-15 14:34:57', '2026-12-16 06:44:41'),
(18, 7, 'OS-2026-002398', 'Este nome não consta mais na agenda, sendo um paciente com potencial para ouvidoria. Segue a agenda onde não consta a marcação.\r\nGostaria de validar quem excluiu ele da fila ou até aprender o caminho de fazer essa rastreabilidade, assim, não vamos precisar mais abrir chamado nesses casos. \r\nO advogado do paciente enviou pelo WhatsApp.', 'resolvido', '2026-12-16', '2026-12-21', NULL, 'Concluído.', 'bruna.sabrina', '2026-12-16 15:09:53', '2026-12-21 12:24:15'),
(19, 9, NULL, 'Solicito conserto para a impressora ZEBRA ZD220 da Recepção Anexo:\r\n\r\nPatrimônio: 1644\r\nProblema Impressões saindo com falha bem em cima da data de nascimento dos pacientes.', 'aberto', '2026-12-17', NULL, NULL, NULL, 'bruna.sabrina', '2026-12-17 10:20:17', '2026-12-17 10:20:17'),
(20, 9, NULL, 'Solicito conserto para uma impressora ZEBRA ZD220:\r\n\r\nPatrimônio: 1635\r\nProblema: Imprime uma pulseira, pula uma em branco e imprime a próxima.', 'aberto', '2026-12-18', NULL, NULL, NULL, 'bruna.sabrina', '2026-12-18 12:36:46', '2026-12-18 12:36:46'),
(21, 10, 'SSD-449036', 'Solicito verificação no exame realizado no dia 06/12/26. Exame de coluna cervical/dorsal/lombar, porém, no Arya só aparece o laudo da coluna cervical, mesmo que ambas já estejam laudadas.\r\n\r\nPaciente: Aguida Rosane Lima\r\nPront: 1265578', 'resolvido', '2026-12-18', '2026-12-21', NULL, 'Identificamos que as imagens dos exames haviam sido enviadas utilizando um único registro de Accession Number, o que impedia a integração dos laudos digitados na Central de Laudos.', 'bruna.sabrina', '2026-12-18 12:48:43', '2026-12-21 07:03:28'),
(22, 10, 'SSD-449009', 'Exame do paciente VALMIR CORREA COSTA, realizado no dia 13/11/2026 de tomografia de crânio e pescoço, já esta com laudo no Korus (corretamente), porém, ao imprimir o mesmo da tela de pesquisa o laudo esta vazio, sem nada escrito.\r\nProntuário: 969669', 'aberto', '2026-12-18', NULL, NULL, NULL, 'bruna.sabrina', '2026-12-18 12:49:50', '2026-12-18 12:49:50'),
(23, 7, 'OS-2026-002415', 'Erro ao solicitar compra desses itens:  \r\n245890\r\n24583\r\n24582\r\n24584\r\n24591', 'aberto', '2026-12-21', NULL, NULL, NULL, 'bruna.sabrina', '2026-12-21 12:23:39', '2026-12-21 12:23:39');

-- --------------------------------------------------------

--
-- Estrutura da tabela `equipamentos`
--

CREATE TABLE `equipamentos` (
  `id` int(11) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `quantidade` int(11) NOT NULL DEFAULT 0,
  `preco` decimal(10,2) NOT NULL DEFAULT 0.00,
  `atualizado_em` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `estoque_equipamentos`
--

CREATE TABLE `estoque_equipamentos` (
  `id` int(11) NOT NULL,
  `nome` varchar(120) NOT NULL,
  `codigo_fornecedor` varchar(60) DEFAULT NULL,
  `quantidade` int(11) NOT NULL DEFAULT 0,
  `estoque_minimo` int(11) NOT NULL DEFAULT 0,
  `preco` decimal(10,2) NOT NULL DEFAULT 0.00,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `criado_em` datetime DEFAULT current_timestamp(),
  `atualizado_em` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `estoque_equipamentos`
--

INSERT INTO `estoque_equipamentos` (`id`, `nome`, `codigo_fornecedor`, `quantidade`, `estoque_minimo`, `preco`, `ativo`, `criado_em`, `atualizado_em`) VALUES
(1, 'ADAPTADOR BLUETOOH 5.0 PARA PC', '16653', 13, 0, 0.00, 1, '2026-12-14 12:31:55', '2026-12-16 06:45:17'),
(2, 'Adaptador Bluetooth', NULL, 10, 6, 12.40, 0, '2026-12-10 06:33:31', '2026-12-14 14:19:18'),
(3, 'Adaptador de Áudio', NULL, 0, 0, 7.90, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(4, 'ADAPTADOR DE REDE ETHERNET GIGABI USB 3.0 BRANC0 - UE300', '16559', 15, 0, 27.90, 1, '2026-12-11 15:18:18', '2026-12-18 14:55:12'),
(5, 'Adaptador de Video', NULL, 13, 0, 14.77, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(6, 'Adaptador HDMI - Displayport', NULL, 15, 0, 22.00, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(7, 'Adaptador Vga - Displayport', NULL, 9, 0, 21.00, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(8, 'Adaptador Wi-fi', NULL, 5, 10, 64.90, 0, '2026-12-10 06:37:17', '2026-12-14 14:19:18'),
(9, 'ADAPTADOR WIRELESS ANTENA WIFI 1200MBPS', '19241', 7, 0, 17.60, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(10, 'ADAPTADOR WIRELESS USB 3.0 AC1300 ARCHER T3U', '16560', 7, 0, 0.00, 1, '2026-12-14 12:31:01', '2026-12-14 14:19:18'),
(11, 'Adaptadores diversos', NULL, 8, 0, 21.00, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(12, 'Bateria 9V', NULL, 10, 10, 9.03, 0, '2026-12-10 06:34:46', '2026-12-14 14:19:18'),
(13, 'Bateria lítio 3V', NULL, 11, 0, 12.40, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(14, 'CABO DE DADOS SATA PARA HD', '22406', 26, 0, 11.90, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(15, 'Cabo de Força Bipolar', NULL, 7, 0, 16.90, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(16, 'Cabo de Força Padrão Novo 10A', NULL, 98, 0, 9.90, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(17, 'Cabo de Força Tripolar', NULL, 0, 10, 7.90, 0, '2026-12-10 06:36:20', '2026-12-14 14:19:18'),
(18, 'Cabo DisplayPort', NULL, 17, 0, 34.90, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(19, 'Cabo DVI', NULL, 5, 0, 14.99, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(20, 'Cabo HDMI', NULL, 95, 0, 10.50, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(21, 'Cabo HDMI para DVI', NULL, 0, 0, 23.90, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(22, 'Cabo VGA', NULL, 12, 0, 9.90, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(23, 'CAIXA - ESPIRADUTO ORGANIZADOR CABOS FLEXIVEIS 3/4\'\' PRETO', '17546', 105, 0, 8.70, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(24, 'CAIXA - ORGANIZADOR DE CABOS ESPIRAL 1/2 - PRETO', '19148', 0, 0, 0.00, 1, '2026-12-14 12:55:10', '2026-12-14 14:19:18'),
(25, 'CAIXA DE CABO DE REDE RJ 45 CAT FURUKAWA 305M', '4983', 6, 0, 957.60, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(26, 'Caixa de Resíduos de Toner Kyocera', NULL, 10, 0, 17.79, 0, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(27, 'CAIXA DE SOM PARA PC MINI SUBWOOFER 2.1 USB 0590 PRETO', '16710', 6, 0, 24.99, 1, '2026-12-11 15:18:18', '2026-12-16 06:45:03'),
(28, 'CAPACITOR 22 UF 450V', '24054', 4, 0, 0.00, 1, '2026-12-14 12:39:32', '2026-12-14 14:19:18'),
(29, 'CAPACITOR 25 UF', '23527', 11, 0, 0.00, 1, '2026-12-14 12:39:06', '2026-12-14 14:19:18'),
(30, 'CAPACITOR EETROLÍTICO 22 UF 450V', '23530', 10, 0, 0.00, 1, '2026-12-14 12:40:14', '2026-12-14 14:19:18'),
(31, 'Cartucho De Cilindro DL425', NULL, 2, 0, 152.34, 0, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(32, 'CD- R', NULL, 62, 0, 1.20, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(33, 'CHAVEIRO IDENT DE VOLT 110V/220V', '24554', 5, 0, 19.90, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(34, 'CONECTOR EXTENSOR DUPLICADOR RJ45 SPLITTER PLUG T', '15261', 15, 0, 0.00, 1, '2026-12-14 12:12:38', '2026-12-14 14:19:18'),
(35, 'Controle de TV', NULL, 14, 0, 13.84, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(36, 'COOLE FAN DXC1', '24557', 3, 0, 18.90, 0, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(37, 'COOLER FAN DXC1', '24044', 3, 0, 0.00, 1, '2026-12-14 13:40:50', '2026-12-14 14:19:18'),
(38, 'Duplicador de Rede', NULL, 20, 0, 18.00, 0, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(39, 'Extensão', NULL, 3, 0, 8.90, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(40, 'Extensor usb', NULL, 15, 0, 9.99, 1, '2026-12-11 15:18:18', '2026-12-18 14:55:43'),
(41, 'FILTRO DE LINHA DPS ENERGIA 5 TOMADAS PROTEÇÃO SURTO ELETRIC', '24556', 17, 0, 25.08, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(42, 'Fita Dupla Face', NULL, 6, 0, 24.90, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(43, 'FONTE DE ALIMENTACAO 500W', '15753', 3, 0, 93.90, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(44, 'Gravador externo de CD/DVD', NULL, 0, 0, 117.92, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(45, 'HDS SSD 256GB', '6545', 26, 0, 153.99, 1, '2026-12-11 15:18:18', '2026-12-18 14:49:25'),
(46, 'Headset Cabo P2', NULL, 0, 0, 22.90, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(47, 'HEADSET MULTILASER COM CONECTOR RJ09 PH251', '10449', 10, 0, 88.90, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(48, 'Headset USB', NULL, 0, 0, 51.90, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(49, 'KEYSTONE RJ45 CAT6 FURUKAWA', '4984', 85, 0, 14.90, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(50, 'KIT TECLADO E MOUSE SEM FIO KM3322W', '24553', 8, 0, 283.80, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(51, 'LEITOR DE CODIGO DE BARRAS LASER MANUAL USB SYMBOL C/SUPORTE', '8764', 4, 0, 189.75, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(52, 'Leitor Óptico', NULL, 2, 0, 46.93, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(53, 'LIMPA CONTATO ELETRÔNICO EM SPRAY 300ML', '1019', 0, 0, 13.90, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(54, 'Memória Ram DDR3 4G', NULL, 5, 0, 69.99, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(55, 'Mouse (Sem caixa)', NULL, 14, 0, 22.60, 0, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(56, 'MOUSE PAD COM APOIO ERGONOMICO', '5622', 13, 0, 5.00, 1, '2026-12-11 15:18:18', '2026-12-15 15:33:42'),
(57, 'MOUSE U.S.B', '6546', 52, 0, 8.90, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(58, 'Nobreak (110)', NULL, 0, 0, 552.00, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(59, 'Nobreak (220)', NULL, 0, 0, 552.00, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(60, 'Nobreak Bivolt', NULL, 0, 0, 325.95, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(61, 'PASTA TÉRMICA GD900 7G 4.8W/MK S', '24552', 9, 0, 14.00, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(62, 'PATCH CORD CAT 6E FURUKAWA 1,5M VERMELHO', '1608', 52, 0, 8.90, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(63, 'PATCH CORD CAT6 FURUKAWA 2.0M', '19302', 0, 0, 13.52, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(64, 'PatchCord 2,5M', NULL, 21, 0, 8.94, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(65, 'PEN DRIVE CRUZER BLADE 32GB', '12814', 5, 0, 17.50, 1, '2026-12-11 15:18:18', '2026-12-16 06:45:36'),
(66, 'Pilha (AA)', NULL, 24, 0, 26.60, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(67, 'Pilha (Palito)', NULL, 4, 0, 5.79, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(68, 'PLACA DE MEMORIA RAM DDR3 8GB', '8870', 60, 0, 379.00, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(69, 'PLACA DE MEMORIA RAM DDR4 8GB', '19063', 19, 0, 112.99, 1, '2026-12-11 15:18:18', '2026-12-18 14:49:36'),
(70, 'Pulseira hospitalar Automatech', NULL, 0, 0, 75.00, 0, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(71, 'Ramal', NULL, 7, 0, 351.00, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(72, 'Rolo de Carga', NULL, 8, 0, 59.00, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(73, 'ROTEADOR ACCESS POINT COORPORATIV 100 USUÁRIOS 400M 2.4 GHZ', '10913', 1, 0, 460.00, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(74, 'ssd (fora da caixa)', NULL, 7, 0, 153.99, 0, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(75, 'SUPORTE PARA GABINETE C/ RODINHAS', '19594', 2, 0, 27.92, 1, '2026-12-11 15:18:18', '2026-12-18 14:56:44'),
(76, 'SWITCH 24 PORTAS GIGABIT ETHERNET TL-SG1024D', '23853', 2, 0, 599.00, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(77, 'SWITCH GIGABIT DE MESA 8 PORTAS - LS10086', NULL, 40, 0, 263.10, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(78, 'Teclado (fora da caixa)', NULL, 9, 0, 20.00, 0, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(79, 'TECLADO USB', '5625', 47, 0, 17.00, 1, '2026-12-11 15:18:18', '2026-12-18 14:56:00'),
(80, 'Telefone analógico Intelbras', NULL, 6, 0, 32.60, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(81, 'Toner Black Konica', NULL, 3, 0, 60.00, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(82, 'Toner Cian Konica', NULL, 2, 0, 60.00, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(83, 'Toner HP408 mfp 432', NULL, 4, 0, 399.00, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(84, 'Toner HP432', NULL, 14, 0, 255.00, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(85, 'Toner Magenta Konica', NULL, 6, 0, 60.00, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(86, 'Toner Pantum TL425U', NULL, 3, 0, 58.24, 0, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(87, 'Toner Yellow Konica', NULL, 2, 0, 60.00, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(88, 'Transformador UPSAI', NULL, 0, 0, 124.00, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18'),
(89, 'Unidade de Imagem 408', NULL, 9, 0, 187.00, 1, '2026-12-11 15:18:18', '2026-12-17 15:04:49'),
(90, 'USB de impressora', NULL, 123, 0, 16.00, 1, '2026-12-11 15:18:18', '2026-12-14 14:19:18');

-- --------------------------------------------------------

--
-- Estrutura da tabela `estoque_movimentacoes`
--

CREATE TABLE `estoque_movimentacoes` (
  `id` int(11) NOT NULL,
  `equipamento_id` int(11) NOT NULL,
  `tipo` enum('cadastro','entrada','saida','ajuste','edicao') NOT NULL,
  `quantidade` int(11) NOT NULL DEFAULT 0,
  `saldo_anterior` int(11) NOT NULL DEFAULT 0,
  `saldo_novo` int(11) NOT NULL DEFAULT 0,
  `motivo` varchar(255) DEFAULT NULL,
  `setor` varchar(80) DEFAULT NULL,
  `usuario` varchar(50) NOT NULL,
  `criado_em` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `estoque_movimentacoes`
--

INSERT INTO `estoque_movimentacoes` (`id`, `equipamento_id`, `tipo`, `quantidade`, `saldo_anterior`, `saldo_novo`, `motivo`, `setor`, `usuario`, `criado_em`) VALUES
(1, 2, 'cadastro', 10, 0, 10, 'Cadastro do equipamento', NULL, 'bruna.sabrina', '2026-12-10 06:33:31'),
(2, 12, 'cadastro', 10, 0, 10, 'Cadastro do equipamento', NULL, 'bruna.sabrina', '2026-12-10 06:34:46'),
(3, 17, 'cadastro', 0, 0, 0, 'Cadastro do equipamento', NULL, 'bruna.sabrina', '2026-12-10 06:36:20'),
(4, 8, 'cadastro', 5, 0, 5, 'Cadastro do equipamento', NULL, 'bruna.sabrina', '2026-12-10 06:37:17'),
(5, 39, 'cadastro', 3, 0, 3, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(6, 73, 'cadastro', 1, 0, 1, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(7, 43, 'cadastro', 3, 0, 3, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(8, 55, 'cadastro', 14, 0, 14, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(9, 64, 'cadastro', 21, 0, 21, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(10, 62, 'cadastro', 52, 0, 52, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(11, 22, 'cadastro', 12, 0, 12, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(12, 20, 'cadastro', 95, 0, 95, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(13, 47, 'cadastro', 0, 0, 0, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(14, 16, 'cadastro', 98, 0, 98, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(15, 13, 'cadastro', 11, 0, 11, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(16, 68, 'cadastro', 50, 0, 50, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(17, 79, 'cadastro', 6, 0, 6, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(18, 71, 'cadastro', 7, 0, 7, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(19, 23, 'cadastro', 105, 0, 105, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(20, 19, 'cadastro', 5, 0, 5, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(21, 63, 'cadastro', 0, 0, 0, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(22, 15, 'cadastro', 7, 0, 7, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(23, 76, 'cadastro', 2, 0, 2, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(24, 70, 'cadastro', 0, 0, 0, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(25, 57, 'cadastro', 61, 0, 61, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(26, 66, 'cadastro', 24, 0, 24, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(27, 41, 'cadastro', 18, 0, 18, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(28, 60, 'cadastro', 0, 0, 0, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(29, 88, 'cadastro', 0, 0, 0, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(30, 82, 'cadastro', 2, 0, 2, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(31, 40, 'cadastro', 16, 0, 16, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(32, 27, 'cadastro', 1, 0, 1, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(33, 5, 'cadastro', 13, 0, 13, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(34, 48, 'cadastro', 0, 0, 0, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(35, 67, 'cadastro', 4, 0, 4, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(36, 33, 'cadastro', 6, 0, 6, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(37, 18, 'cadastro', 17, 0, 17, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(38, 53, 'cadastro', 0, 0, 0, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(39, 51, 'cadastro', 4, 0, 4, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(40, 52, 'cadastro', 2, 0, 2, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(41, 21, 'cadastro', 0, 0, 0, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(42, 90, 'cadastro', 123, 0, 123, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(43, 35, 'cadastro', 14, 0, 14, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(44, 80, 'cadastro', 6, 0, 6, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(45, 78, 'cadastro', 9, 0, 9, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(46, 36, 'cadastro', 3, 0, 3, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(47, 56, 'cadastro', 13, 0, 13, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(48, 69, 'cadastro', 10, 0, 10, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(49, 45, 'cadastro', 4, 0, 4, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(50, 6, 'cadastro', 15, 0, 15, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(51, 46, 'cadastro', 0, 0, 0, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(52, 49, 'cadastro', 96, 0, 96, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(53, 3, 'cadastro', 0, 0, 0, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(54, 74, 'cadastro', 7, 0, 7, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(55, 44, 'cadastro', 0, 0, 0, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(56, 77, 'cadastro', 36, 0, 36, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(57, 87, 'cadastro', 2, 0, 2, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(58, 81, 'cadastro', 3, 0, 3, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(59, 85, 'cadastro', 6, 0, 6, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(60, 65, 'cadastro', 0, 0, 0, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(61, 89, 'cadastro', 10, 0, 10, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(62, 38, 'cadastro', 20, 0, 20, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(63, 7, 'cadastro', 9, 0, 9, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(64, 32, 'cadastro', 62, 0, 62, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(65, 59, 'cadastro', 18, 0, 18, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(66, 58, 'cadastro', 4, 0, 4, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(67, 9, 'cadastro', 6, 0, 6, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(68, 26, 'cadastro', 10, 0, 10, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(69, 84, 'cadastro', 14, 0, 14, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(70, 50, 'cadastro', 8, 0, 8, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(71, 11, 'cadastro', 8, 0, 8, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(72, 72, 'cadastro', 8, 0, 8, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(73, 83, 'cadastro', 4, 0, 4, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(74, 75, 'cadastro', 6, 0, 6, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(75, 25, 'cadastro', 7, 0, 7, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(76, 4, 'cadastro', 12, 0, 12, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(77, 14, 'cadastro', 7, 0, 7, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(78, 61, 'cadastro', 9, 0, 9, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(79, 42, 'cadastro', 6, 0, 6, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(80, 54, 'cadastro', 5, 0, 5, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(81, 86, 'cadastro', 3, 0, 3, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(82, 31, 'cadastro', 2, 0, 2, 'Importação de planilha', NULL, 'bruna.sabrina', '2026-12-11 15:18:18'),
(83, 25, 'saida', -6, 7, 1, NULL, NULL, 'bruna.sabrina', '2026-12-14 11:57:05'),
(84, 25, 'entrada', 5, 1, 6, NULL, NULL, 'bruna.sabrina', '2026-12-14 11:57:22'),
(85, 25, 'edicao', 0, 6, 6, 'código do fornecedor: (vazio) → 4983', NULL, 'bruna.sabrina', '2026-12-14 11:57:40'),
(86, 49, 'saida', -9, 96, 87, NULL, NULL, 'bruna.sabrina', '2026-12-14 11:58:03'),
(87, 49, 'saida', -2, 87, 85, NULL, NULL, 'bruna.sabrina', '2026-12-14 11:58:16'),
(88, 49, 'edicao', 0, 85, 85, 'código do fornecedor: (vazio) → 4984', NULL, 'bruna.sabrina', '2026-12-14 11:58:32'),
(89, 56, 'edicao', 0, 13, 13, 'nome: Mousepad → MOUSE PAD COM APOIO ERGONOMICO; código do fornecedor: (vazio) → 5622', NULL, 'bruna.sabrina', '2026-12-14 12:00:21'),
(90, 56, 'entrada', 1, 13, 14, NULL, NULL, 'bruna.sabrina', '2026-12-14 12:00:54'),
(91, 79, 'edicao', 0, 6, 6, 'nome: Teclado (na caixa) → TECLADO USB; código do fornecedor: (vazio) → 5625', NULL, 'bruna.sabrina', '2026-12-14 12:01:45'),
(92, 79, 'entrada', 22, 6, 28, NULL, NULL, 'bruna.sabrina', '2026-12-14 12:02:02'),
(93, 45, 'edicao', 0, 4, 4, 'nome: ssd (Dentro da caixa) → HDS SSD 256GB; código do fornecedor: (vazio) → 6545', NULL, 'bruna.sabrina', '2026-12-14 12:02:56'),
(94, 45, 'entrada', 12, 4, 16, NULL, NULL, 'bruna.sabrina', '2026-12-14 12:03:10'),
(95, 57, 'edicao', 0, 61, 61, 'nome: Mouse (Com caixa) → MOUSE U.S.B; código do fornecedor: (vazio) → 6546', NULL, 'bruna.sabrina', '2026-12-14 12:03:46'),
(96, 57, 'saida', -9, 61, 52, NULL, NULL, 'bruna.sabrina', '2026-12-14 12:03:59'),
(97, 51, 'edicao', 0, 4, 4, 'nome: Leitor de Código de Barras → LEITOR DE CODIGO DE BARRAS LASER MANUAL USB SYMBOL C/SUPORTE; código do fornecedor: (vazio) → 8764', NULL, 'bruna.sabrina', '2026-12-14 12:06:31'),
(98, 68, 'edicao', 0, 50, 50, 'nome: Memória Ram DDR3 8GB → PLACA DE MEMORIA RAM DDR3 8GB; código do fornecedor: (vazio) → 8870', NULL, 'bruna.sabrina', '2026-12-14 12:07:16'),
(99, 68, 'entrada', 10, 50, 60, NULL, NULL, 'bruna.sabrina', '2026-12-14 12:07:27'),
(100, 47, 'edicao', 0, 0, 0, 'nome: Headset RJ09 → HEADSET MULTILASER COM CONECTOR RJ09 PH251; código do fornecedor: (vazio) → 10449', NULL, 'bruna.sabrina', '2026-12-14 12:08:12'),
(101, 47, 'entrada', 10, 0, 10, NULL, NULL, 'bruna.sabrina', '2026-12-14 12:08:27'),
(102, 34, 'cadastro', 15, 0, 15, 'Cadastro do equipamento', NULL, 'bruna.sabrina', '2026-12-14 12:12:38'),
(103, 43, 'edicao', 0, 3, 3, 'nome: Fontes 450W → FOTE DE ALIMENTACAO 500W; código do fornecedor: (vazio) → 15753', NULL, 'bruna.sabrina', '2026-12-14 12:13:17'),
(104, 43, 'edicao', 0, 3, 3, 'nome: FOTE DE ALIMENTACAO 500W → FONTE DE ALIMENTACAO 500W', NULL, 'bruna.sabrina', '2026-12-14 12:13:34'),
(105, 4, 'edicao', 0, 12, 12, 'nome: Adaptador USB Para Ethernet → ADAPTADOR DE REDE ETHERNET GIGABI USB 3.0 BRANC0 - UE300; código do fornecedor: (vazio) → 16559', NULL, 'bruna.sabrina', '2026-12-14 12:14:51'),
(106, 4, 'saida', -1, 12, 11, NULL, NULL, 'bruna.sabrina', '2026-12-14 12:15:06'),
(107, 10, 'cadastro', 7, 0, 7, 'Cadastro do equipamento', NULL, 'bruna.sabrina', '2026-12-14 12:31:01'),
(108, 1, 'cadastro', 8, 0, 8, 'Cadastro do equipamento', NULL, 'bruna.sabrina', '2026-12-14 12:31:55'),
(109, 69, 'edicao', 0, 10, 10, 'nome: Memoria Ram DDR4 8G → PLACA DE MEMORIA RAM DDR4 8GB; código do fornecedor: (vazio) → 19063', NULL, 'bruna.sabrina', '2026-12-14 12:32:29'),
(110, 69, 'saida', -1, 10, 9, NULL, NULL, 'bruna.sabrina', '2026-12-14 12:32:39'),
(111, 9, 'edicao', 0, 6, 6, 'nome: Adaptador WI-FI de Antena → ADAPTADOR WIRELESS ANTENA WIFI 1200MBPS; código do fornecedor: (vazio) → 19241', NULL, 'bruna.sabrina', '2026-12-14 12:33:25'),
(112, 9, 'entrada', 1, 6, 7, NULL, NULL, 'bruna.sabrina', '2026-12-14 12:33:34'),
(113, 63, 'edicao', 0, 0, 0, 'nome: PatchCord 2,0M → PATCH CORD CAT6 FURUKAWA 2.0M; código do fornecedor: (vazio) → 19302', NULL, 'bruna.sabrina', '2026-12-14 12:34:18'),
(114, 75, 'edicao', 0, 6, 6, 'nome: Carrinho CPU → SUPORTE PARA GABINETE C/ RODINHAS; código do fornecedor: (vazio) → 19594', NULL, 'bruna.sabrina', '2026-12-14 12:37:25'),
(115, 75, 'saida', -3, 6, 3, NULL, NULL, 'bruna.sabrina', '2026-12-14 12:37:37'),
(116, 14, 'edicao', 0, 7, 7, 'nome: Cabo Sata → CABO DE DADOS SATA PARA HD; código do fornecedor: (vazio) → 22406', NULL, 'bruna.sabrina', '2026-12-14 12:38:23'),
(117, 14, 'entrada', 19, 7, 26, NULL, NULL, 'bruna.sabrina', '2026-12-14 12:38:33'),
(118, 29, 'cadastro', 11, 0, 11, 'Cadastro do equipamento', NULL, 'bruna.sabrina', '2026-12-14 12:39:06'),
(119, 28, 'cadastro', 4, 0, 4, 'Cadastro do equipamento', NULL, 'bruna.sabrina', '2026-12-14 12:39:32'),
(120, 30, 'cadastro', 10, 0, 10, 'Cadastro do equipamento', NULL, 'bruna.sabrina', '2026-12-14 12:40:14'),
(121, 61, 'edicao', 0, 9, 9, 'nome: Pasta Térmica → PASTA TÉRMICA GD900 7G 4.8W/MK S; código do fornecedor: (vazio) → 24552', NULL, 'bruna.sabrina', '2026-12-14 12:40:57'),
(122, 50, 'edicao', 0, 8, 8, 'nome: Teclado e Mouse Sem Fio → KIT TECLADO E MOUSE SEM FIO KM3322W; código do fornecedor: (vazio) → 24553', NULL, 'bruna.sabrina', '2026-12-14 12:41:45'),
(123, 33, 'edicao', 0, 6, 6, 'nome: Testador de Tomadas → CHAVEIRO IDENT DE VOLT 110V/220V; código do fornecedor: (vazio) → 24554', NULL, 'bruna.sabrina', '2026-12-14 12:42:22'),
(124, 33, 'saida', -1, 6, 5, NULL, NULL, 'bruna.sabrina', '2026-12-14 12:42:31'),
(125, 77, 'edicao', 0, 36, 36, 'nome: Switch → SWITCH GIGABIT DE MESA 8 PORTAS - LS10086', NULL, 'bruna.sabrina', '2026-12-14 12:43:20'),
(126, 77, 'entrada', 4, 36, 40, NULL, NULL, 'bruna.sabrina', '2026-12-14 12:43:31'),
(127, 41, 'edicao', 0, 18, 18, 'nome: Filtro de linha → FILTRO DE LINHA DPS ENERGIA 5 TOMADAS PROTEÇÃO SURTO ELETRIC; código do fornecedor: (vazio) → 24556', NULL, 'bruna.sabrina', '2026-12-14 12:44:06'),
(128, 41, 'saida', -1, 18, 17, NULL, NULL, 'bruna.sabrina', '2026-12-14 12:44:15'),
(129, 36, 'edicao', 0, 3, 3, 'nome: Cooler → COOLE FAN DXC1; código do fornecedor: (vazio) → 24557', NULL, 'bruna.sabrina', '2026-12-14 12:44:33'),
(130, 27, 'edicao', 0, 1, 1, 'nome: Caixa de som → CAIXA DE SOM PARA PC MINI SUBWOOFER 2.1 USB 0590 PRETO; código do fornecedor: (vazio) → 16710', NULL, 'bruna.sabrina', '2026-12-14 12:50:16'),
(131, 25, 'edicao', 0, 6, 6, 'nome: Caixa de cabo de rede 305m → CAIXA DE CABO DE REDE RJ 45 CAT FURUKAWA 305M', NULL, 'bruna.sabrina', '2026-12-14 12:50:53'),
(132, 49, 'edicao', 0, 85, 85, 'nome: Keystone → KEYSTONE RJ45 CAT6 FURUKAWA', NULL, 'bruna.sabrina', '2026-12-14 12:51:15'),
(133, 53, 'edicao', 0, 0, 0, 'nome: Limpa contato em spray → LIMPA CONTATO ELETRÔNICO EM SPRAY 300ML; código do fornecedor: (vazio) → 1019', NULL, 'bruna.sabrina', '2026-12-14 12:52:29'),
(134, 23, 'edicao', 0, 105, 105, 'nome: Organizador de cabos → CAIXA - ESPIRADUTO ORGANIZADOR CABOS FLEXIVEIS 3/4\'\' PRETO; código do fornecedor: (vazio) → 17546', NULL, 'bruna.sabrina', '2026-12-14 12:53:54'),
(135, 24, 'cadastro', 0, 0, 0, 'Cadastro do equipamento', NULL, 'bruna.sabrina', '2026-12-14 12:55:10'),
(136, 62, 'edicao', 0, 52, 52, 'nome: PatchCord 1,5M → PATCH CORD CAT 6E FURUKAWA 1,5M VERMELHO; código do fornecedor: (vazio) → 1608', NULL, 'bruna.sabrina', '2026-12-14 12:56:21'),
(137, 65, 'edicao', 0, 0, 0, 'nome: Pendrive → PEN DRIVE CRUZER BLADE 32GB; código do fornecedor: (vazio) → 12814', NULL, 'bruna.sabrina', '2026-12-14 13:22:20'),
(138, 59, 'saida', -18, 18, 0, NULL, NULL, 'bruna.sabrina', '2026-12-14 13:25:09'),
(139, 58, 'saida', -4, 4, 0, NULL, NULL, 'bruna.sabrina', '2026-12-14 13:25:19'),
(140, 73, 'edicao', 0, 1, 1, 'nome: Roteador → ROTEADOR ACCESS POINT COORPORATIV 100 USUÁRIOS 400M 2.4 GHZ; código do fornecedor: (vazio) → 10913', NULL, 'bruna.sabrina', '2026-12-14 13:26:34'),
(141, 76, 'edicao', 0, 2, 2, 'nome: Swith 24 portas → SWITCH 24 PORTAS GIGABIT ETHERNET TL-SG1024D; código do fornecedor: (vazio) → 23853', NULL, 'bruna.sabrina', '2026-12-14 13:37:26'),
(142, 37, 'cadastro', 3, 0, 3, 'Cadastro do equipamento', NULL, 'bruna.sabrina', '2026-12-14 13:40:50'),
(143, 1, 'entrada', 1, 8, 9, NULL, NULL, 'bruna.sabrina', '2026-12-15 06:53:37'),
(144, 1, 'saida', -1, 9, 8, NULL, NULL, 'bruna.sabrina', '2026-12-15 06:53:41'),
(145, 56, 'saida', -1, 14, 13, NULL, NULL, 'wallace.silva', '2026-12-15 15:31:49'),
(146, 56, 'entrada', 1, 13, 14, 'Desfazer a movimentação nº 145', NULL, 'wallace.silva', '2026-12-15 15:32:52'),
(147, 56, 'saida', -1, 14, 13, 'Uti 3 andar', NULL, 'wallace.silva', '2026-12-15 15:33:42'),
(148, 27, 'entrada', 5, 1, 6, NULL, NULL, 'bruna.sabrina', '2026-12-16 06:45:03'),
(149, 1, 'entrada', 5, 8, 13, NULL, NULL, 'bruna.sabrina', '2026-12-16 06:45:17'),
(150, 4, 'entrada', 5, 11, 16, NULL, NULL, 'bruna.sabrina', '2026-12-16 06:45:29'),
(151, 65, 'entrada', 5, 0, 5, NULL, NULL, 'bruna.sabrina', '2026-12-16 06:45:36'),
(152, 79, 'entrada', 20, 28, 48, NULL, NULL, 'bruna.sabrina', '2026-12-16 06:45:45'),
(153, 89, 'saida', -1, 10, 9, NULL, 'OPME', 'david.sousa', '2026-12-17 15:04:49'),
(154, 45, 'entrada', 10, 16, 26, NULL, 'Tecnologia da Informação (TI)', 'bruna.sabrina', '2026-12-18 14:49:25'),
(155, 69, 'entrada', 10, 9, 19, NULL, 'Tecnologia da Informação (TI)', 'bruna.sabrina', '2026-12-18 14:49:36'),
(156, 4, 'saida', -1, 16, 15, NULL, 'SESMT – Medicina do Trabalho', 'bruna.sabrina', '2026-12-18 14:55:12'),
(157, 40, 'saida', -1, 16, 15, NULL, 'Radiologia e Imagem', 'bruna.sabrina', '2026-12-18 14:55:43'),
(158, 79, 'saida', -1, 48, 47, NULL, 'Almoxarifado', 'bruna.sabrina', '2026-12-18 14:56:00'),
(159, 75, 'saida', -1, 3, 2, NULL, 'Tecnologia da Informação (TI)', 'bruna.sabrina', '2026-12-18 14:56:44');

-- --------------------------------------------------------

--
-- Estrutura da tabela `fornecedores`
--

CREATE TABLE `fornecedores` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `categoria` varchar(60) DEFAULT NULL,
  `contato` varchar(150) DEFAULT NULL,
  `site` varchar(255) DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `criado_em` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `fornecedores`
--

INSERT INTO `fornecedores` (`id`, `nome`, `categoria`, `contato`, `site`, `ativo`, `criado_em`) VALUES
(1, 'MV', 'Sistema hospitalar', NULL, 'https://mv.cervelloesm.com.br/Portal/', 1, '2026-11-30 09:50:07'),
(2, '3CX', 'Telefonia / ramais', NULL, NULL, 1, '2026-11-30 09:50:07'),
(3, 'NeoLoc', 'Locação de equipamentos', NULL, NULL, 1, '2026-11-30 09:50:07'),
(4, 'IDEAS', 'Relógio de ponto', NULL, NULL, 0, '2026-11-30 09:50:07'),
(5, 'Manutenção', 'Predial', NULL, NULL, 1, '2026-11-30 09:50:07'),
(6, 'Impressoras', 'Impressão', NULL, NULL, 1, '2026-11-30 09:50:07'),
(7, 'Altsetup', 'Informática', NULL, 'https://altsetup.atomiccodes.com.br/', 1, '2026-11-30 09:50:07'),
(8, 'Abilio', 'Informática', NULL, NULL, 1, '2026-11-30 09:50:07'),
(9, 'DDR9', 'Informática', NULL, 'https://helpdesk1.fieldcontrol.app/#/entrar', 1, '2026-11-30 09:50:07'),
(10, 'PIXEON', 'Sistema de Imagens', NULL, 'https://portalcliente.pixeon.com/plugins/servlet/desk/portal/32', 1, '2026-12-07 15:02:06');

-- --------------------------------------------------------

--
-- Estrutura da tabela `historico`
--

CREATE TABLE `historico` (
  `id` int(11) NOT NULL,
  `equipamento_id` int(11) DEFAULT NULL,
  `equipamento_nome` varchar(150) NOT NULL,
  `usuario` varchar(60) NOT NULL,
  `acao` varchar(20) NOT NULL,
  `detalhes` varchar(255) DEFAULT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `setores`
--

CREATE TABLE `setores` (
  `id` int(11) NOT NULL,
  `nome` varchar(80) NOT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `criado_em` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `setores`
--

INSERT INTO `setores` (`id`, `nome`, `ativo`, `criado_em`) VALUES
(1, 'Administração', 1, '2026-12-17 09:31:44'),
(2, 'Almoxarifado', 1, '2026-12-17 09:31:44'),
(3, 'Ambulatório', 1, '2026-12-17 09:31:44'),
(4, 'Centro Cirúrgico', 1, '2026-12-17 09:31:44'),
(5, 'CME (Esterilização)', 1, '2026-12-17 09:31:44'),
(6, 'Direção', 1, '2026-12-17 09:31:44'),
(7, 'Emergência', 1, '2026-12-17 09:31:44'),
(8, 'Ensino e Pesquisa', 1, '2026-12-17 09:31:44'),
(9, 'Enfermaria / Internação', 1, '2026-12-17 09:31:44'),
(10, 'Faturamento', 1, '2026-12-17 09:31:44'),
(11, 'Farmácia', 1, '2026-12-17 09:31:44'),
(12, 'Higienização', 1, '2026-12-17 09:31:44'),
(13, 'Laboratório', 1, '2026-12-17 09:31:44'),
(14, 'Manutenção', 1, '2026-12-17 09:31:44'),
(15, 'Nutrição', 1, '2026-12-17 09:31:44'),
(16, 'Radiologia e Imagem', 1, '2026-12-17 09:31:44'),
(17, 'Recepção / Registro', 1, '2026-12-17 09:31:44'),
(18, 'Recursos Humanos', 1, '2026-12-17 09:31:44'),
(20, 'Tecnologia da Informação (TI)', 1, '2026-12-17 09:31:44'),
(22, 'OPME', 1, '2026-12-17 15:04:28'),
(23, 'Ouvidoria', 1, '2026-12-18 06:22:08'),
(24, 'Patrimônio', 1, '2026-12-18 06:22:21'),
(25, 'Pesquisa - Gestão (Prof. Vivaldo Moura)', 1, '2026-12-18 06:22:30'),
(26, 'Pesquisa Clínica ', 1, '2026-12-18 06:22:37'),
(27, 'Qualidade', 1, '2026-12-18 06:22:44'),
(28, 'Raio X', 1, '2026-12-18 06:22:50'),
(29, 'Radiologia', 1, '2026-12-18 06:22:56'),
(30, 'Recepção – Washington Luiz', 1, '2026-12-18 06:23:02'),
(31, 'Recepção Exames/Ambulatório', 1, '2026-12-18 06:23:08'),
(32, 'Recepção de Acesso Ambulatório', 1, '2026-12-18 06:23:14'),
(33, 'Recepção Térreo Anexo', 1, '2026-12-18 06:23:20'),
(34, 'Recepção UTI 3 Andar', 1, '2026-12-18 06:23:27'),
(35, 'Ressonância Magnética – Térreo', 1, '2026-12-18 06:23:33'),
(36, 'Sala Multi Profissionais', 1, '2026-12-18 06:23:38'),
(37, 'SESMT – Medicina do Trabalho', 1, '2026-12-18 06:23:46'),
(38, 'SESMT - Segurança do trabalho - Gestão', 1, '2026-12-18 06:23:52'),
(39, 'Supervisão de Enfermagem', 1, '2026-12-18 06:23:57'),
(40, 'Telefonista', 1, '2026-12-18 06:24:04'),
(41, 'Terapia Ocupacional', 1, '2026-12-18 06:24:22'),
(42, 'Tomografia', 1, '2026-12-18 06:24:28'),
(43, 'Tomografia (Posto de Enfermagem)', 1, '2026-12-18 06:24:34'),
(44, 'UPO - Posto de Enfermagem', 1, '2026-12-18 06:24:39'),
(45, 'UTI Pediátrica - Neonatal', 1, '2026-12-18 06:24:47'),
(46, 'UTI Adulto – 3º andar', 1, '2026-12-18 06:24:53'),
(47, 'UTI Adulto – 2º andar', 1, '2026-12-18 06:25:05');

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `senha_hash` varchar(255) NOT NULL,
  `perfil` enum('admin','usuario') NOT NULL DEFAULT 'usuario',
  `aniversario` char(5) DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `trocar_senha` tinyint(1) NOT NULL DEFAULT 0,
  `criado_em` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `nome`, `senha_hash`, `perfil`, `aniversario`, `ativo`, `trocar_senha`, `criado_em`) VALUES
(1, 'bruna.sabrina', 'Bruna Sabrina Nunes da Silva', '$2y$10$xr6HkyzN1b3GKDwkZ2Q6meCWaED1MlyfJqkwEtV9iZxwaHaZ2iXD.', 'admin', NULL, 1, 0, '2026-11-30 09:52:23'),
(2, 'ti.iecpn', 'Técnico', '$2y$10$VNrHQDSiDHaEkiReRSqYMOvRg55UeKyTSy..19qBfd3rUbzTd4vCS', 'usuario', NULL, 1, 0, '2026-11-30 10:12:51'),
(3, 'dandara.soares', 'Dandara Ferreira Soares', '$2y$10$jE1xz9t1ekOSLpe92ETyN.LvDgmmgadxmXU6WfOSMTkqjtZ07gPeS', 'admin', NULL, 1, 0, '2026-12-02 14:26:33'),
(5, 'adm.sistema', 'Administrador_ST', '$2y$10$OapFdIIC0B5GuEeBCKmJxuOz7AyniUwq3ZPFmdK3ARPvQPwUnrZ4S', 'admin', NULL, 1, 0, '2026-12-14 06:22:40'),
(6, 'wallace.silva', 'Wallace da Silva e Silva', '$2y$10$w.Tn0euDXqP/FD6fi2E7a.a55nQhSLCEHaM5UgVLD2hxJ0VnS2FuW', 'usuario', '06-18', 1, 0, '2026-12-15 15:27:00'),
(7, 'david.sousa', 'David de Oliveira Sousa', '$2y$10$XgBCOjOiDTN9Su7UrpkJGexfBWA6jbxAqrTC/qtN74rqab1zqdfD2', 'usuario', NULL, 1, 0, '2026-12-17 14:53:41'),
(8, 'eduardo.almeida', 'Eduardo de Almeida Pinto', '$2y$10$sjjJLnhk6eDD9jMk1rBSEO7xBgS4sPLdXTucb1PvDWWXpKppMcl0i', 'usuario', NULL, 1, 1, '2026-12-17 14:55:57');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `avisos`
--
ALTER TABLE `avisos`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `avisos_lidos`
--
ALTER TABLE `avisos_lidos`
  ADD PRIMARY KEY (`aviso_id`,`usuario_id`),
  ADD KEY `fk_lido_usuario` (`usuario_id`);

--
-- Índices para tabela `chamados`
--
ALTER TABLE `chamados`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_abertura` (`data_abertura`),
  ADD KEY `idx_fornecedor` (`fornecedor_id`);

--
-- Índices para tabela `equipamentos`
--
ALTER TABLE `equipamentos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nome` (`nome`);

--
-- Índices para tabela `estoque_equipamentos`
--
ALTER TABLE `estoque_equipamentos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices para tabela `estoque_movimentacoes`
--
ALTER TABLE `estoque_movimentacoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_mov_equipamento` (`equipamento_id`),
  ADD KEY `idx_mov_data` (`criado_em`),
  ADD KEY `idx_mov_setor` (`setor`);

--
-- Índices para tabela `fornecedores`
--
ALTER TABLE `fornecedores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices para tabela `historico`
--
ALTER TABLE `historico`
  ADD PRIMARY KEY (`id`),
  ADD KEY `criado_em` (`criado_em`);

--
-- Índices para tabela `setores`
--
ALTER TABLE `setores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices para tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `avisos`
--
ALTER TABLE `avisos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `chamados`
--
ALTER TABLE `chamados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de tabela `equipamentos`
--
ALTER TABLE `equipamentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `estoque_equipamentos`
--
ALTER TABLE `estoque_equipamentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT de tabela `estoque_movimentacoes`
--
ALTER TABLE `estoque_movimentacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=160;

--
-- AUTO_INCREMENT de tabela `fornecedores`
--
ALTER TABLE `fornecedores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `historico`
--
ALTER TABLE `historico`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `setores`
--
ALTER TABLE `setores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `avisos_lidos`
--
ALTER TABLE `avisos_lidos`
  ADD CONSTRAINT `fk_lido_aviso` FOREIGN KEY (`aviso_id`) REFERENCES `avisos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_lido_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Limitadores para a tabela `chamados`
--
ALTER TABLE `chamados`
  ADD CONSTRAINT `fk_chamado_fornecedor` FOREIGN KEY (`fornecedor_id`) REFERENCES `fornecedores` (`id`);

--
-- Limitadores para a tabela `estoque_movimentacoes`
--
ALTER TABLE `estoque_movimentacoes`
  ADD CONSTRAINT `fk_mov_equipamento` FOREIGN KEY (`equipamento_id`) REFERENCES `estoque_equipamentos` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
