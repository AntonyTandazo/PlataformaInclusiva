@echo off
setlocal
pushd "%~dp0" || exit /b 1
docker info >nul 2>&1
if errorlevel 1 (
    echo Abre Docker Desktop y espera a que el motor este activo.
    goto :failed
)
docker compose version >nul 2>&1
if errorlevel 1 (
    echo Se necesita Docker Compose con soporte para up --wait.
    goto :failed
)

if not exist ".env" (
    echo Preparando contrasenas locales para esta copia...
    powershell.exe -NoProfile -NonInteractive -Command "$ErrorActionPreference='Stop'; $rng=[Security.Cryptography.RandomNumberGenerator]::Create(); $lines=foreach($line in [IO.File]::ReadAllLines('.env.example')){if($line -match '^(DB_PASSWORD|DB_ROOT_PASSWORD)='){$bytes=New-Object byte[] 32; $rng.GetBytes($bytes); $Matches[1]+'='+[BitConverter]::ToString($bytes).Replace('-','')}else{$line}}; $stream=[IO.File]::Open('.env','CreateNew','Write'); try{$writer=[IO.StreamWriter]::new($stream); foreach($line in $lines){$writer.WriteLine($line)}; $writer.Dispose()}finally{$stream.Dispose()}"
    if errorlevel 1 goto :failed
)
docker compose config --quiet
if errorlevel 1 goto :failed
docker image inspect conecta-app:dev >nul 2>&1
if errorlevel 1 (
    echo Construyendo la imagen de Conecta. El primer inicio puede tardar varios minutos.
    docker compose build app
    if errorlevel 1 goto :failed
)
echo Iniciando Conecta y esperando a MySQL y Laravel...
docker compose up --wait --wait-timeout 600
if errorlevel 1 goto :failed
curl.exe --noproxy "*" --fail --silent --show-error --retry 5 --retry-connrefused --max-time 30 --output NUL http://localhost:8080/
if errorlevel 1 goto :failed
curl.exe --noproxy "*" --fail --silent --show-error --retry 5 --retry-connrefused --max-time 10 --output NUL http://localhost:8025/
if errorlevel 1 goto :failed
echo.
echo Conecta esta lista en http://localhost:8080/
echo Para verificar tu cuenta abre Mailpit en http://localhost:8025/
echo Para detener los servicios ejecuta docker compose down
popd
exit /b 0

:failed
echo No se pudo iniciar Conecta. Consulta README.md y docker compose logs --tail 50
popd
exit /b 1
