@echo off
setlocal
rem ============================================================
rem  BACKUP DO BANCO "chamados_externos" (XAMPP / Windows)
rem  Guarde este arquivo FORA da pasta htdocs (ex.: C:\backups).
rem  Se o MySQL tiver senha, preencha SENHA abaixo.
rem ============================================================
set "MYSQLDUMP=C:\xampp\mysql\bin\mysqldump.exe"
set "BANCO=chamados_externos"
set "USUARIO=root"
set "SENHA="
set "DESTINO=C:\backups\chamados"
set "MANTER_DIAS=30"
rem ============================================================

if not exist "%MYSQLDUMP%" (
  echo ERRO: mysqldump nao encontrado em %MYSQLDUMP%
  exit /b 1
)
if not exist "%DESTINO%" mkdir "%DESTINO%"

for /f %%i in ('powershell -NoProfile -Command "Get-Date -Format yyyy-MM-dd_HHmm"') do set "CARIMBO=%%i"
set "ARQ=%DESTINO%\%BANCO%_%CARIMBO%.sql"

if "%SENHA%"=="" (
  "%MYSQLDUMP%" -u%USUARIO% --single-transaction --default-character-set=utf8mb4 --result-file="%ARQ%" %BANCO%
) else (
  "%MYSQLDUMP%" -u%USUARIO% -p%SENHA% --single-transaction --default-character-set=utf8mb4 --result-file="%ARQ%" %BANCO%
)
if errorlevel 1 (
  echo ERRO ao gerar o backup.
  if exist "%ARQ%" del "%ARQ%"
  exit /b 1
)

for %%A in ("%ARQ%") do set "TAM=%%~zA"
if %TAM% LSS 500 (
  echo ERRO: o arquivo de backup saiu vazio. Confira usuario e senha.
  del "%ARQ%"
  exit /b 1
)

rem Apaga backups mais antigos que MANTER_DIAS dias
forfiles /p "%DESTINO%" /m "%BANCO%_*.sql" /d -%MANTER_DIAS% /c "cmd /c del @path" 2>nul

echo Backup concluido: %ARQ%
endlocal
