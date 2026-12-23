[documenta_o_da_intranet_iecpn.md](https://github.com/user-attachments/files/36766437/documenta_o_da_intranet_iecpn.md)
# 🧠 Intranet Corporativa - IECPN (Instituto Estadual do Cérebro Paulo Niemeyer)

Portal corporativo integrado desenvolvido pela equipe de Tecnologia da Informação do **IECPN**. O sistema centraliza atalhos institucionais (MV, Pixeon Arya, GLPI, NEP, Contracheques), comunicados dinâmicos em tempo real, listagem autônoma de ramais/e-mails, cardápio mensal e integração com o módulo interno de **Chamados / Estoque**.

---

## 📂 Estrutura de Diretórios do Projeto

```text
Intranet/
├── Backups Databases/      # Arquivos .sql base para subir os bancos (Intranet e Chamados/Estoque)
├── backup_rotina/          # Script .bat de backup instantâneo + manual (.txt) de agendamento e restauração
├── chamados/               # Módulo integrado de Chamados e Controle de Estoque
├── css/                    # Folhas de estilo do portal, modais e painel administrativo
├── db/                     # Conexão PDO, autenticação, gestão de usuários e gestão de ramais
├── gerenciadorTutoriais/   # Páginas de manuais e tutoriais internos (Arya, GLPI, etc.)
├── img/                    # Identidade visual, ícones e imagens do carrossel (img/sliders/)
├── js/                     # Scripts de busca instantânea, carrossel, scroll suave e cardápio
├── links/                  # Componentes e páginas internas (notificações, cardápio, ramais, e-mails, ONA)
├── pdf_cardapio/           # Diretório de armazenamento do cardápio vigente (PDF ou Imagem)
├── comunicados.php         # Gerenciador de avisos gerais (expiração automática em 48h)
├── index.php               # Página inicial pública da Intranet
├── painel.php              # Painel Administrativo (Área de DEV / Gestão)
└── sliders.php             # Gerenciador de banners do carrossel principal (redimensionamento automático)
```

---

## ⚙️ Pré-requisitos do Ambiente

Para rodar o sistema localmente ou em um servidor interno Windows, certifique-se de ter instalado:
* **XAMPP** (ou ambiente equivalente com **Apache 2.4+**, **PHP 8.2+** e **MariaDB 10.4+ / MySQL**).
* **Extensão GD do PHP ativada** (necessária para o redimensionamento automático de imagens no `sliders.php`).
  * *Como verificar:* No arquivo `C:\xampp\php\php.ini`, confirme que a linha `extension=gd` está **sem** o ponto e vírgula (`;`) na frente.

---

## 🚀 Tutorial: Como Subir Todo o Sistema do Zero

### Passo 1: Posicionar os arquivos no Servidor Web
1. Baixe ou clone este repositório dentro da pasta pública do Apache no XAMPP:
   ```bash
   cd C:\xampp\htdocs
   git clone <URL_DO_SEU_REPOSITORIO> Intranet
   ```
   *(Caso esteja subindo via arquivo compactado `.zip`, extraia o conteúdo para `C:\xampp\htdocs\Intranet`).*
2. Abra o **XAMPP Control Panel** e inicie os serviços **Apache** e **MySQL**.

---

### Passo 2: Criar e Importar os Bancos de Dados (`Backups Databases`)
O sistema opera com bancos de dados integrados no mesmo servidor MySQL. Todos os arquivos `.sql` necessários para subir o ambiente estão salvos na pasta **`Backups Databases/`**.

1. Acesse o **phpMyAdmin** no navegador: [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
2. **Banco Principal da Intranet (`db_intranet`):**
   * Clique em **Novo** (menu lateral esquerdo), crie o banco com o nome **`db_intranet`** (Agrupamento/Collation: `utf8mb4_general_ci`).
   * Com o banco `db_intranet` selecionado, clique na aba **Importar** no topo.
   * Clique em **Escolher arquivo**, navegue até a pasta `Intranet/Backups Databases/` e selecione o arquivo `.sql` referente à Intranet (ex: `db_intranet.sql`).
   * Role até o final e clique em **Importar / Executar**.
3. **Banco do Módulo de Chamados / Estoque:**
   * Ainda no phpMyAdmin, clique novamente em **Novo** e crie o banco referente ao sistema integrado (verifique o nome exato utilizado no cabeçalho do arquivo `.sql` dentro de `Backups Databases/`, ex: `db_chamados` ou `db_estoque`).
   * Selecione o novo banco criado, vá na aba **Importar**, escolha o arquivo `.sql` correspondente dentro da pasta **`Backups Databases/`** e clique em **Importar / Executar**.

---

### Passo 3: Configurar Credenciais de Conexão
1. Verifique o arquivo **`db/conexao.php`** (e o arquivo de conexão dentro de **`chamados/`**, caso utilize conexão dedicada).
2. Confirme se o host, usuário, senha e nomes dos bancos batem com o seu servidor MySQL:
   ```php
   $host = '127.0.0.1';
   $user = 'root';
   $pass = ''; // Em servidores de produção, defina a senha do MySQL aqui
   ```

---

### Passo 4: Acessar o Sistema
* **Portal Público da Intranet:** `http://localhost/Intranet/`
* **Painel Administrativo (Área de DEV):** Clique no botão **Área de DEV** no canto superior da coluna esquerda (ou acesse `http://localhost/Intranet/db/login.php`).
  * *Importante:* Por segurança, ao retornar para a tela inicial pública da Intranet, a sessão administrativa é encerrada automaticamente, exigindo novo login para futuras edições.

---

## 💾 Rotina de Backup e Restauração (`backup_rotina`)

Para evitar perda de dados operacionais (especialmente movimentações diárias do módulo de **Chamados / Estoque** e cadastros da Intranet), o projeto conta com a pasta **`backup_rotina/`**.

Dentro dela você encontrará dois recursos fundamentais:
1. **Arquivo Executável (`.bat`):** Script pronto que realiza o dump (`mysqldump`) do banco de dados **na hora**, gerando o arquivo `.sql` atualizado com data e hora.
2. **Bloco de Notas (`.txt`):** Manual detalhado contendo as instruções para automatizar esse backup no Windows e o procedimento de restauração em caso de falha.

### 1. Como fazer um Backup Manual (Instantâneo)
Sempre que for realizar uma manutenção no código ou atualizar o servidor:
1. Abra a pasta **`Intranet/backup_rotina/`**.
2. Dê dois cliques no arquivo **`.bat`** de backup.
3. Uma janela do Prompt de Comando será executada rapidamente e salvará a cópia atualizada do banco de dados na pasta de destino configurada no script.

### 2. Como Agendar o Backup Automático no Windows
Para que o servidor faça o backup sozinho todos os dias (conforme detalhado no arquivo `.txt` dentro de `backup_rotina/`):
1. Pressione `Win + R`, digite `taskschd.msc` e pressione **Enter** para abrir o **Agendador de Tarefas do Windows**.
2. No painel direito, clique em **Criar Tarefa Básica...** (ou *Criar Tarefa...*).
3. **Nome:** `Backup Automatico - Intranet e Chamados IECPN`.
4. **Disparador:** Escolha **Diariamente** e defina um horário de baixo fluxo (ex: `23:00` ou `12:00`).
5. **Ação:** Selecione **Iniciar um programa** e clique em *Procurar...* apontando para o arquivo **`.bat`** dentro de `C:\xampp\htdocs\Intranet\backup_rotina\`.
   * *Dica importante:* No campo **"Iniciar em (opcional)"**, cole o caminho da pasta onde o `.bat` está (`C:\xampp\htdocs\Intranet\backup_rotina\`) para garantir que os caminhos relativos funcionem sem erro.
6. Marque a opção para executar mesmo que o usuário não esteja conectado (se for servidor dedicado) e conclua.
   *(Consulte o bloco de notas dentro de `backup_rotina/` para parâmetros específicos ou ajustes de caminho do `mysqldump.exe`).*

### 3. Como Restaurar um Backup
Caso precise recuperar o banco de dados de um dia anterior:
* **Via phpMyAdmin (Interface Gráfica):**
  1. Acesse `http://localhost/phpmyadmin` e selecione o banco que deseja restaurar (`db_intranet` ou o banco de `chamados`/estoque).
  2. Caso queira uma restauração limpa, selecione todas as tabelas existentes e escolha **Eliminar (Drop)**.
  3. Vá na aba **Importar**, selecione o arquivo `.sql` gerado pela rotina de backup e clique em **Executar**.
* **Via Linha de Comando / Terminal (Ideal para bancos grandes):**
  ```bat
  C:\xampp\mysql\bin\mysql.exe -u root -p nome_do_banco < "C:\caminho\do\arquivo_backup.sql"
  ```
  *(Siga sempre as instruções complementares descritas no arquivo `.txt` dentro da pasta `backup_rotina/`).*

---

## 🛠️ Principais Funcionalidades Administrativas

* **Comunicados Inteligentes (`comunicados.php`):** Permite cadastrar múltiplos avisos simultâneos. O último comunicado publicado ganha destaque automático no Pop-up do mascote (*Doutor Cérebro*), enquanto todos os avisos permanecem consultáveis no ícone de **Notificações** (expirando automaticamente após **48 horas**).
* **Gerenciador de Sliders (`sliders.php`):** Faz upload de imagens `JPG/PNG` redimensionando automaticamente para `1080x600px` e gerenciando a exclusão física e lógica dos banners.
* **Gestão Autônoma de Ramais (`db/gerenciar_ramais.php`):** Adição, edição rápida em linha e exclusão de setores/ramais diretamente pelo painel (restrito ao perfil `admin`).
* **Cardápio Mensal (`links/editar.php` e `links/cardapio.php`):** Exibição ampliada em modal para PDFs ou imagens do refeitório, com botão de download direto e avaliação rápida.
* **Chamados & Estoque (`chamados/`):** Sistema integrado utilizando sessão unificada com o painel da Intranet.

---

## 👨‍💻 Equipe Responsável

Desenvolvido e mantido pela **Equipe de Tecnologia da Informação** do **Instituto Estadual do Cérebro Paulo Niemeyer (IECPN)**.
