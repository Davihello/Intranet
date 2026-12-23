## 💾 Backup Automático do Banco de Dados (`backup_banco.bat`)

Script em lote para Windows (XAMPP) responsável por gerar backups completos do banco de dados `chamados_externos` em formato `.sql`, com carimbo de data/hora no nome do arquivo e limpeza automática de backups antigos.

### ⚠️ Recomendação de Segurança
**Guarde este arquivo fora da pasta pública do servidor (`htdocs`)**, por exemplo em `C:\backups\backup_banco.bat`, para evitar qualquer exposição das credenciais do MySQL.

---

### 📋 Pré-requisitos
* **Windows** com **PowerShell** habilitado (usado para gerar o carimbo de data/hora `yyyy-MM-dd_HHmm`)
* **XAMPP / MySQL** instalado (com o executável `mysqldump.exe`)

---

### ⚙️ Configuração
Antes de executar, abra o `backup_banco.bat` em um editor de texto e ajuste as variáveis no topo do arquivo conforme o seu ambiente:

| Variável | Valor Padrão | Descrição |
| :--- | :--- | :--- |
| `MYSQLDUMP` | `C:\xampp\mysql\bin\mysqldump.exe` | Caminho completo do executável `mysqldump`. |
| `BANCO` | `chamados_externos` | Nome do banco de dados que será salvo. |
| `USUARIO` | `root` | Usuário do MySQL com permissão de leitura/dump. |
| `SENHA` | *(vazio)* | Senha do usuário MySQL (deixe em branco se não houver senha). |
| `DESTINO` | `C:\backups\chamados` | Pasta onde os arquivos `.sql` serão salvos (criada automaticamente se não existir). |
| `MANTER_DIAS` | `30` | Quantidade de dias de retenção. Backups mais antigos são apagados automaticamente. |

---

### ▶️ Como Executar

#### Execução Manual
Dê um duplo clique no arquivo `backup_banco.bat` ou execute pelo Prompt de Comando (CMD):
```cmd
C:\backups\backup_banco.bat


Agendamento Automático (Agendador de Tarefas do Windows)
Para rodar o backup automaticamente todos os dias às 23:00, abra o Prompt de Comando como Administrador e execute:

schtasks /Create /SC DAILY /ST 23:00 /TN "Backup Chamados" /TR "C:\backups\backup_banco.bat"



Validações e Funcionamento
Consistência e acentuação: utiliza --single-transaction (evita travar tabelas InnoDB durante o backup) e --default-character-set=utf8mb4 (preserva acentos e caracteres especiais).

Verificação de ambiente: interrompe a execução se o mysqldump.exe não for encontrado no caminho configurado.

Verificação de integridade: se o mysqldump retornar erro ou gerar um arquivo com menos de 500 bytes (arquivo vazio por erro de credenciais), o arquivo corrompido é removido automaticamente e o script encerra com erro (exit /b 1).

Rotação de arquivos: ao final de cada backup bem-sucedido, o comando forfiles exclui arquivos chamados_externos_*.sql mais antigos que o limite definido em MANTER_DIAS.

🔄 Como Restaurar um Backup
Pelo Prompt de Comando (substitua o caminho pelo arquivo desejado):


C:\xampp\mysql\bin\mysql.exe -u root chamados_externos < "C:\backups\chamados\chamados_externos_2026-12-23_2300.sql"

(Se o usuário possuir senha, adicione -p após -u root.)

A documentação acima reflete exatamente os parâmetros, validações e a rotina de retenção implementados no seu `backup_banco.bat`[cite: 49].
